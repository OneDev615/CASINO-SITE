<?php 
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json');

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
}

register_shutdown_function(function () {
    $error = error_get_last();
    if (!$error) return;
    $fatalTypes = array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR);
    if (!in_array($error['type'], $fatalTypes, true)) return;

    if (ob_get_length()) { @ob_clean(); }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json');
    }
    echo json_encode(array("status" => "error", "message" => "Server fatal error"), JSON_PRETTY_PRINT);
});

require_once __DIR__.'/core/config.php';

$api = $_GET["action"] ?? null;

function h_now() {
    return time();
}

function h_get_auth_user() {
    $cookie = $_COOKIE["session"] ?? null;
    if(!$cookie) return false;

    $User = new User();
    return $User->FindUserByCookie($cookie);
}

function h_is_admin($u) {
    if(!$u || !isset($u["rank"])) return false;
    $r = intval($u["rank"]);
    return ($r === 1 || $r === 100 || (isset($u["account_type"]) && $u["account_type"] === "admin"));
}

function h_effective_account_type_from_user($u) {
    $raw = strtolower(trim(strval($u["account_type"] ?? "")));
    $rank = intval($u["rank"] ?? 0);

    // Legacy safety: if account_type stayed "player" after migration, trust rank.
    if($rank === 1 || $rank === 100) return "admin";
    if($rank === 2) return "agent";

    if($raw === "admin" || $raw === "agent" || $raw === "player") return $raw;
    return "player";
}

function h_is_agent_or_admin($u) {
    if(!$u) return false;
    $type = h_effective_account_type_from_user($u);
    return ($type === "admin" || $type === "agent");
}

function h_json($payload) {
    echo json_encode($payload, JSON_PRETTY_PRINT);
    die();
}

function h_can_create_type($creator, $newType) {
    if(h_is_admin($creator)) return in_array($newType, array("admin", "agent", "player"));

    if(isset($creator["account_type"]) && $creator["account_type"] === "agent") {
        return in_array($newType, array("agent", "player"));
    }

    return false;
}

function h_rebuild_paths_for_user($newUserId, $parentUserId = null) {
    $DataBase = new DataBase();

    // self path
    $DataBase->Query("INSERT INTO `users_tree_paths` (`ancestor_userid`, `descendant_userid`, `depth`) VALUES (:a, :d, 0)");
    $DataBase->Bind(":a", intval($newUserId));
    $DataBase->Bind(":d", intval($newUserId));
    $DataBase->Execute();

    if(!$parentUserId) return;

    // inherit all parent ancestors + direct parent relation
    $DataBase->Query("SELECT `ancestor_userid`, `depth` FROM `users_tree_paths` WHERE `descendant_userid` = :p");
    $DataBase->Bind(":p", intval($parentUserId));
    $DataBase->Execute();
    $rows = $DataBase->ResultSet();

    foreach($rows as $row) {
        $DataBase->Query("
            INSERT INTO `users_tree_paths` (`ancestor_userid`, `descendant_userid`, `depth`)
            VALUES (:a, :d, :depth)
            ON DUPLICATE KEY UPDATE `depth` = LEAST(`depth`, VALUES(`depth`))
        ");
        $DataBase->Bind(":a", intval($row["ancestor_userid"]));
        $DataBase->Bind(":d", intval($newUserId));
        $DataBase->Bind(":depth", intval($row["depth"]) + 1);
        $DataBase->Execute();
    }
}

function h_is_descendant($ancestorId, $descendantId) {
    $DataBase = new DataBase();
    $DataBase->Query("SELECT 1 FROM `users_tree_paths` WHERE `ancestor_userid` = :a AND `descendant_userid` = :d LIMIT 1");
    $DataBase->Bind(":a", intval($ancestorId));
    $DataBase->Bind(":d", intval($descendantId));
    $DataBase->Execute();
    return $DataBase->RowCount() > 0;
}

function h_is_direct_parent($parentId, $childId) {
    $DataBase = new DataBase();
    $DataBase->Query("SELECT 1 FROM `users` WHERE `userid` = :c AND `parent_userid` = :p LIMIT 1");
    $DataBase->Bind(":c", intval($childId));
    $DataBase->Bind(":p", intval($parentId));
    $DataBase->Execute();
    return $DataBase->RowCount() > 0;
}

function h_get_daily_sent_amount($userid) {
    $DataBase = new DataBase();
    $startOfDay = strtotime(date("Y-m-d 00:00:00"));
    $DataBase->Query("
      SELECT COALESCE(SUM(`amount`), 0) AS `total`
      FROM `credits_ledger`
      WHERE `from_userid` = :u
        AND `tx_type` IN ('transfer','reclaim')
        AND `status` = 'done'
        AND `created_at` >= :t
    ");
    $DataBase->Bind(":u", intval($userid));
    $DataBase->Bind(":t", intval($startOfDay));
    $DataBase->Execute();
    $row = $DataBase->Single();
    return floatval($row["total"] ?? 0);
}

function h_require_admin_or_fail() {
    $auth = h_get_auth_user();
    if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));
    $User = new User();
    if(!$User->isAdmin($auth["rank"] ?? 0)) h_json(array("status" => "error", "message" => "Unauthorized"));
    return $auth;
}

function h_ensure_white_label_tables() {
    $DataBase = new DataBase();

    $DataBase->Query("
        CREATE TABLE IF NOT EXISTS `white_label_settings` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `setting_key` VARCHAR(100) NOT NULL UNIQUE,
            `setting_value` TEXT NULL,
            `updated_at` BIGINT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $DataBase->Execute();
}

function h_white_label_defaults() {
    $defaultHomeSlider = array(
        array("image" => "/template/img/home/bigbanner.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => ""),
        array("image" => "/template/img/home/bigbanner2.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => ""),
        array("image" => "/template/img/home/bigbanner3.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => "")
    );

    return array(
        "brand_logo" => "/template/img/logogg.png",
        "brand_logo_min" => "/template/img/logo.png",
        "brand_name" => "Casino",
        "theme_main" => "#3BC117",
        "theme_bg_body" => "#17181a",
        "theme_bg_dark" => "#1c1e22",
        "theme_bg_light" => "#24262b",
        "theme_text" => "#ffffff",
        "deposits_enabled" => "1",
        "withdraws_enabled" => "1",
        "slots_enabled" => "1",
        "sportsbook_enabled" => "1",
        "top_games_ids" => "[]",
        "home_slider_items" => json_encode($defaultHomeSlider, JSON_UNESCAPED_SLASHES),
        "home_section_slots_image" => "/template/img/home/Slots.png",
        "home_section_sportsbook_image" => "/template/img/home/Live.png",
        "home_section_casino_crash_image" => "/template/img/home/Crash.png",
        "home_section_casino_dice_image" => "/template/img/home/Dice.png",
        "home_section_casino_plinko_image" => "/template/img/home/Plinko.png",
        "home_section_casino_tower_image" => "/template/img/home/Towers.png",
        "home_section_casino_mines_image" => "/template/img/home/Mines.png",
        "home_section_casino_roulette_image" => "/template/img/home/Roulette.png"
    );
}

function h_get_white_label_settings() {
    h_ensure_white_label_tables();

    $settings = h_white_label_defaults();
    $DataBase = new DataBase();
    $DataBase->Query("SELECT `setting_key`, `setting_value` FROM `white_label_settings`");
    $DataBase->Execute();
    $rows = $DataBase->ResultSet();
    foreach($rows as $row) {
        $k = strval($row["setting_key"] ?? "");
        if($k === "") continue;
        $settings[$k] = strval($row["setting_value"] ?? "");
    }

    return $settings;
}

function h_save_white_label_setting($key, $value) {
    $DataBase = new DataBase();
    $DataBase->Query("
        INSERT INTO `white_label_settings` (`setting_key`,`setting_value`,`updated_at`)
        VALUES (:k,:v,:u)
        ON DUPLICATE KEY UPDATE
            `setting_value` = VALUES(`setting_value`),
            `updated_at` = VALUES(`updated_at`)
    ");
    $DataBase->Bind(":k", $key);
    $DataBase->Bind(":v", $value);
    $DataBase->Bind(":u", time());
    $DataBase->Execute();
}

function h_white_label_runtime_path() {
    return __DIR__ . "/server/white_label_runtime.json";
}

function h_load_white_label_runtime() {
    $path = h_white_label_runtime_path();
    if(!file_exists($path)) {
        return array("disabled_game_ids" => array(), "disabled_providers" => array());
    }
    $raw = @file_get_contents($path);
    $json = json_decode($raw, true);
    if(!is_array($json)) return array("disabled_game_ids" => array(), "disabled_providers" => array());
    if(!isset($json["disabled_game_ids"]) || !is_array($json["disabled_game_ids"])) $json["disabled_game_ids"] = array();
    if(!isset($json["disabled_providers"]) || !is_array($json["disabled_providers"])) $json["disabled_providers"] = array();
    return $json;
}

function h_save_white_label_runtime($runtime) {
    $path = h_white_label_runtime_path();
    if(!isset($runtime["disabled_game_ids"]) || !is_array($runtime["disabled_game_ids"])) $runtime["disabled_game_ids"] = array();
    if(!isset($runtime["disabled_providers"]) || !is_array($runtime["disabled_providers"])) $runtime["disabled_providers"] = array();

    $encoded = json_encode($runtime, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if($encoded === false) throw new Exception("Unable to encode runtime config");
    if(@file_put_contents($path, $encoded) === false) throw new Exception("Unable to write runtime config file");
}

function h_get_disabled_providers_effective() {
    $runtime = h_load_white_label_runtime();
    $disabled = array_map('strtolower', array_map('strval', $runtime["disabled_providers"] ?? array()));

    try {
        $DataBase = new DataBase();
        $DataBase->Query("SELECT `name` FROM `apis` WHERE `status` = 0");
        $DataBase->Execute();
        $rows = $DataBase->ResultSet();
        if(is_array($rows)) {
            foreach($rows as $r) {
                $n = strtolower(trim(strval($r["name"] ?? "")));
                if($n !== "") $disabled[] = $n;
            }
        }
    } catch(Exception $e) {}

    $disabled = array_values(array_unique(array_filter($disabled, function($x){ return $x !== ''; })));
    return array_fill_keys($disabled, true);
}

function h_settings_value($arr, $k, $default = "") {
    return (is_array($arr) && array_key_exists($k, $arr)) ? $arr[$k] : $default;
}

switch($api) {
    case "homeTopGames":
        $wl = h_get_white_label_settings();
        $runtime = h_load_white_label_runtime();
        $catalogPath = __DIR__."/server/b_games_all.json";
        if(!file_exists($catalogPath)) h_json(array("status" => "ok", "games" => array()));

        $raw = file_get_contents($catalogPath);
        $games = json_decode($raw, true);
        if(!is_array($games)) $games = array();

        $disabledGameIds = array_map('strtolower', array_map('strval', $runtime["disabled_game_ids"] ?? array()));
        $disabledGameMap = array_fill_keys($disabledGameIds, true);
        $disabledProviderMap = h_get_disabled_providers_effective();

        $selectedIds = array();
        if(isset($wl["top_games_ids"])) {
            $parsed = json_decode(strval($wl["top_games_ids"]), true);
            if(is_array($parsed)) {
                foreach($parsed as $v) {
                    $id = trim(strval($v));
                    if($id !== "") $selectedIds[] = $id;
                }
            } else {
                $parts = explode(",", strval($wl["top_games_ids"]));
                foreach($parts as $p) {
                    $id = trim(strval($p));
                    if($id !== "") $selectedIds[] = $id;
                }
            }
        }
        $selectedIds = array_values(array_unique($selectedIds));

        $catalogById = array();
        $enabledCatalog = array();
        foreach($games as $g) {
            $id2 = trim(strval($g["identifier2"] ?? ""));
            if($id2 === "") continue;
            $provider = trim(strval($g["provider"] ?? ($g["producer"] ?? "")));
            if(isset($disabledGameMap[strtolower($id2)])) continue;
            if($provider !== "" && isset($disabledProviderMap[strtolower($provider)])) continue;

            $title = trim(strval($g["title"] ?? $id2));
            $image = trim(strval($g["image"] ?? ""));
            if($image === "" && is_numeric($id2)) {
                $image = "https://api-prod.mortalsoft.net/i/".$id2.".jpg";
            }
            if($image === "") $image = "/template/img/home/Slots.png";

            $row = array(
                "identifier2" => $id2,
                "title" => $title,
                "provider" => $provider,
                "image" => $image
            );

            $catalogById[strtolower($id2)] = $row;
            $enabledCatalog[] = $row;
        }

        $out = array();
        $seen = array();
        foreach($selectedIds as $sid) {
            $key = strtolower($sid);
            if(isset($seen[$key])) continue;
            if(isset($catalogById[$key])) {
                $out[] = $catalogById[$key];
                $seen[$key] = true;
            }
            if(count($out) >= 12) break;
        }

        if(count($out) < 12) {
            foreach($enabledCatalog as $row) {
                $key = strtolower($row["identifier2"]);
                if(isset($seen[$key])) continue;
                $out[] = $row;
                $seen[$key] = true;
                if(count($out) >= 12) break;
            }
        }

        h_json(array("status" => "ok", "games" => $out));
    break;

    case "wallet_summary":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));

        $uid = intval($auth["userid"]);
        $DataBase = new DataBase();

        $totalDeposit = 0.0;
        $totalWithdraw = 0.0;
        $recent = array();

        try {
            $DataBase->Query("
                SELECT
                    COALESCE(SUM(CASE WHEN `service` LIKE '%_deposit' THEN ABS(`amount`) ELSE 0 END), 0) AS total_deposit,
                    COALESCE(SUM(CASE WHEN `service` LIKE '%_withdraw' THEN ABS(`amount`) ELSE 0 END), 0) AS total_withdraw
                FROM `users_transactions`
                WHERE `userid` = :uid
            ");
            $DataBase->Bind(":uid", $uid);
            $DataBase->Execute();
            $row = $DataBase->Single();
            $totalDeposit = floatval($row["total_deposit"] ?? 0);
            $totalWithdraw = floatval($row["total_withdraw"] ?? 0);
        } catch(Exception $e) {}

        try {
            $DataBase->Query("
                SELECT `service`, `amount`, `time`
                FROM `users_transactions`
                WHERE `userid` = :uid
                ORDER BY `time` DESC
                LIMIT 12
            ");
            $DataBase->Bind(":uid", $uid);
            $DataBase->Execute();
            $rows = $DataBase->ResultSet();
            if(is_array($rows)) {
                foreach($rows as $t) {
                    $recent[] = array(
                        "service" => strval($t["service"] ?? "transaction"),
                        "amount" => floatval($t["amount"] ?? 0),
                        "time" => intval($t["time"] ?? 0)
                    );
                }
            }
        } catch(Exception $e) {}

        h_json(array(
            "status" => "ok",
            "data" => array(
                "balance" => floatval($auth["balance"] ?? 0),
                "total_deposit" => $totalDeposit,
                "total_withdraw" => $totalWithdraw,
                "recent" => $recent
            )
        ));
    break;

    case "hierarchyMe":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));
        $effectiveType = h_effective_account_type_from_user($auth);

        h_json(array(
            "status" => "ok",
            "user" => array(
                "userid" => intval($auth["userid"]),
                "username" => $auth["username"],
                "name" => $auth["name"],
                "account_type" => $effectiveType,
                "rank" => intval($auth["rank"] ?? 0),
                "parent_userid" => isset($auth["parent_userid"]) ? intval($auth["parent_userid"]) : null,
                "balance" => floatval($auth["balance"] ?? 0),
                "transfer_daily_limit" => floatval($auth["transfer_daily_limit"] ?? 0),
                "transfer_single_limit" => floatval($auth["transfer_single_limit"] ?? 0),
                "commission_bps" => intval($auth["commission_bps"] ?? 0)
            )
        ));
    break;

    case "hierarchyTree":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));

        $rootId = isset($_GET["root_userid"]) ? intval($_GET["root_userid"]) : intval($auth["userid"]);
        if(!h_is_admin($auth) && $rootId !== intval($auth["userid"])) {
            h_json(array("status" => "error", "message" => "Forbidden"));
        }

        $DataBase = new DataBase();
        if(h_is_admin($auth)) {
            $DataBase->Query("
              SELECT
                u.userid,
                u.username,
                u.name,
                CASE
                  WHEN u.rank IN (1, 100) THEN 'admin'
                  WHEN u.rank = 2 THEN 'agent'
                  WHEN u.account_type IN ('admin','agent','player') THEN u.account_type
                  ELSE 'player'
                END AS account_type,
                u.parent_userid,
                u.balance,
                u.is_active
              FROM `users` u
              ORDER BY u.userid ASC
            ");
            $DataBase->Execute();
            h_json(array("status" => "ok", "nodes" => $DataBase->ResultSet()));
        }

        $DataBase->Query("
          SELECT
            u.userid,
            u.username,
            u.name,
            CASE
              WHEN u.rank IN (1, 100) THEN 'admin'
              WHEN u.rank = 2 THEN 'agent'
              WHEN u.account_type IN ('admin','agent','player') THEN u.account_type
              ELSE 'player'
            END AS account_type,
            u.parent_userid,
            u.balance,
            u.is_active,
            p.depth
          FROM `users_tree_paths` p
          INNER JOIN `users` u ON u.userid = p.descendant_userid
          WHERE p.ancestor_userid = :root
          ORDER BY p.depth ASC, u.userid ASC
        ");
        $DataBase->Bind(":root", $rootId);
        $DataBase->Execute();

        h_json(array("status" => "ok", "nodes" => $DataBase->ResultSet()));
    break;

    case "hierarchyCreateAccount":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));
        if(!h_is_agent_or_admin($auth)) h_json(array("status" => "error", "message" => "Only admin/agents can create accounts"));

        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $name = trim($_POST["name"] ?? $username);
        $newType = strtolower(trim($_POST["account_type"] ?? "player"));

        if(!in_array($newType, array("agent", "player", "admin"))) h_json(array("status" => "error", "message" => "Invalid account_type"));
        if(!h_can_create_type($auth, $newType)) h_json(array("status" => "error", "message" => "Forbidden account_type for your role"));
        if($username === "" || $email === "" || $password === "") h_json(array("status" => "error", "message" => "Missing required fields"));

        $pattern_password = '/^((?=.*\d)(?=.*[A-Z])(?=.*[a-z])(?=.*\W).{8,})$/';
        if(!preg_match($pattern_password, $password)) {
            h_json(array("status" => "error", "message" => "Invalid password format"));
        }

        $DataBase = new DataBase();
        $DataBase->Query("SELECT 1 FROM `users` WHERE `username` = :u OR `email` = :e LIMIT 1");
        $DataBase->Bind(":u", $username);
        $DataBase->Bind(":e", $email);
        $DataBase->Execute();
        if($DataBase->RowCount() > 0) h_json(array("status" => "error", "message" => "Username or email already exists"));

        $rank = 0;
        if($newType === "admin") $rank = 1;
        if($newType === "agent") $rank = 2;

        $avatar = "http://casino-site.test:8080/template/img/avatar1.png";
        $hash = hash("sha256", $password);
        $now = h_now();

        $parentId = intval($auth["userid"]);
        $creatorId = intval($auth["userid"]);

        $DataBase->Query("
          INSERT INTO `users`
          SET `verified` = 1,
              `initialized` = 1,
              `username` = :username,
              `email` = :email,
              `password` = :password,
              `name` = :name,
              `avatar` = :avatar,
              `time_create` = :time_create,
              `rank` = :rank,
              `account_type` = :account_type,
              `parent_userid` = :parent_userid,
              `created_by_userid` = :created_by_userid,
              `is_active` = 1
        ");
        $DataBase->Bind(":username", $username);
        $DataBase->Bind(":email", $email);
        $DataBase->Bind(":password", $hash);
        $DataBase->Bind(":name", $name);
        $DataBase->Bind(":avatar", $avatar);
        $DataBase->Bind(":time_create", $now);
        $DataBase->Bind(":rank", $rank);
        $DataBase->Bind(":account_type", $newType);
        $DataBase->Bind(":parent_userid", $parentId);
        $DataBase->Bind(":created_by_userid", $creatorId);
        $DataBase->Execute();

        $newUserId = intval($DataBase->LastID());
        h_rebuild_paths_for_user($newUserId, $parentId);

        h_json(array(
            "status" => "ok",
            "message" => "Account created",
            "user" => array(
                "userid" => $newUserId,
                "username" => $username,
                "account_type" => $newType,
                "parent_userid" => $parentId
            )
        ));
    break;

    case "hierarchyMintCredits":
        $auth = h_get_auth_user();
        if(!$auth || !h_is_admin($auth)) h_json(array("status" => "error", "message" => "Admin only"));

        $toUserId = intval($_POST["to_userid"] ?? 0);
        $amount = floatval($_POST["amount"] ?? 0);
        if($toUserId <= 0 || $amount <= 0) h_json(array("status" => "error", "message" => "Invalid amount or target"));

        $DataBase = new DataBase();
        $DataBase->StartTransaction();
        try {
            $DataBase->Query("SELECT `userid`, `balance`, `is_active` FROM `users` WHERE `userid` = :u FOR UPDATE");
            $DataBase->Bind(":u", $toUserId);
            $DataBase->Execute();
            if($DataBase->RowCount() <= 0) throw new Exception("Target user not found");
            $target = $DataBase->Single();
            if(intval($target["is_active"]) !== 1) throw new Exception("Target user inactive");

            $DataBase->Query("UPDATE `users` SET `balance` = `balance` + :a WHERE `userid` = :u");
            $DataBase->Bind(":a", $amount);
            $DataBase->Bind(":u", $toUserId);
            $DataBase->Execute();

            $meta = json_encode(array("by" => intval($auth["userid"]), "note" => trim($_POST["note"] ?? "")));
            $DataBase->Query("INSERT INTO `credits_ledger` (`tx_type`,`from_userid`,`to_userid`,`amount`,`status`,`meta`,`created_at`) VALUES ('mint', NULL, :to_u, :a, 'done', :m, :t)");
            $DataBase->Bind(":to_u", $toUserId);
            $DataBase->Bind(":a", $amount);
            $DataBase->Bind(":m", $meta);
            $DataBase->Bind(":t", h_now());
            $DataBase->Execute();

            $DataBase->EndTransaction();
            h_json(array("status" => "ok", "message" => "Credits minted"));
        } catch(Exception $e) {
            $DataBase->CancelTransaction();
            h_json(array("status" => "error", "message" => $e->getMessage()));
        }
    break;

    case "hierarchyTransferCredits":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));

        $fromUserId = intval($auth["userid"]);
        $toUserId = intval($_POST["to_userid"] ?? 0);
        $amount = floatval($_POST["amount"] ?? 0);
        if($toUserId <= 0 || $amount <= 0) h_json(array("status" => "error", "message" => "Invalid amount or target"));
        if($fromUserId === $toUserId) h_json(array("status" => "error", "message" => "Cannot transfer to self"));

        $DataBase = new DataBase();
        $DataBase->StartTransaction();
        try {
            $DataBase->Query("SELECT `userid`,`balance`,`is_active`,`transfer_daily_limit`,`transfer_single_limit` FROM `users` WHERE `userid` = :u FOR UPDATE");
            $DataBase->Bind(":u", $fromUserId);
            $DataBase->Execute();
            if($DataBase->RowCount() <= 0) throw new Exception("Sender not found");
            $sender = $DataBase->Single();

            $DataBase->Query("SELECT `userid`,`is_active`,`parent_userid` FROM `users` WHERE `userid` = :u FOR UPDATE");
            $DataBase->Bind(":u", $toUserId);
            $DataBase->Execute();
            if($DataBase->RowCount() <= 0) throw new Exception("Receiver not found");
            $receiver = $DataBase->Single();

            if(intval($sender["is_active"]) !== 1 || intval($receiver["is_active"]) !== 1) {
                throw new Exception("Account inactive");
            }

            $singleLimit = floatval($sender["transfer_single_limit"] ?? 0);
            if($singleLimit > 0 && $amount > $singleLimit) throw new Exception("Single transfer limit exceeded");

            $dailyLimit = floatval($sender["transfer_daily_limit"] ?? 0);
            if($dailyLimit > 0) {
                $alreadySent = h_get_daily_sent_amount($fromUserId);
                if(($alreadySent + $amount) > $dailyLimit) throw new Exception("Daily transfer quota exceeded");
            }

            // Hierarchy rule:
            // - downward allowed to descendants
            // - upward allowed only to direct parent
            $down = h_is_descendant($fromUserId, $toUserId);
            $upDirect = h_is_direct_parent($toUserId, $fromUserId);
            if(!$down && !$upDirect && !h_is_admin($auth)) {
                throw new Exception("Transfer forbidden by hierarchy rules");
            }

            if(floatval($sender["balance"]) < $amount) throw new Exception("Insufficient balance");

            $DataBase->Query("UPDATE `users` SET `balance` = `balance` - :a WHERE `userid` = :u");
            $DataBase->Bind(":a", $amount);
            $DataBase->Bind(":u", $fromUserId);
            $DataBase->Execute();

            $DataBase->Query("UPDATE `users` SET `balance` = `balance` + :a WHERE `userid` = :u");
            $DataBase->Bind(":a", $amount);
            $DataBase->Bind(":u", $toUserId);
            $DataBase->Execute();

            $txType = $upDirect ? "reclaim" : "transfer";
            $meta = json_encode(array(
                "note" => trim($_POST["note"] ?? ""),
                "direction" => $upDirect ? "up_direct_parent" : "down_descendant"
            ));
            $DataBase->Query("INSERT INTO `credits_ledger` (`tx_type`,`from_userid`,`to_userid`,`amount`,`status`,`meta`,`created_at`) VALUES (:tx, :f, :t, :a, 'done', :m, :tm)");
            $DataBase->Bind(":tx", $txType);
            $DataBase->Bind(":f", $fromUserId);
            $DataBase->Bind(":t", $toUserId);
            $DataBase->Bind(":a", $amount);
            $DataBase->Bind(":m", $meta);
            $DataBase->Bind(":tm", h_now());
            $DataBase->Execute();

            $DataBase->EndTransaction();
            h_json(array("status" => "ok", "message" => "Transfer completed", "tx_type" => $txType));
        } catch(Exception $e) {
            $DataBase->CancelTransaction();
            h_json(array("status" => "error", "message" => $e->getMessage()));
        }
    break;

    case "hierarchyTransactions":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));

        $limit = intval($_GET["limit"] ?? 100);
        if($limit <= 0) $limit = 100;
        if($limit > 500) $limit = 500;

        $DataBase = new DataBase();
        if(h_is_admin($auth)) {
            $DataBase->Query("
              SELECT l.*, fu.username AS from_username, tu.username AS to_username
              FROM `credits_ledger` l
              LEFT JOIN `users` fu ON fu.userid = l.from_userid
              LEFT JOIN `users` tu ON tu.userid = l.to_userid
              ORDER BY l.id DESC
              LIMIT ".$limit
            );
            $DataBase->Execute();
            h_json(array("status" => "ok", "rows" => $DataBase->ResultSet()));
        }

        $uid = intval($auth["userid"]);
        $DataBase->Query("
          SELECT l.*, fu.username AS from_username, tu.username AS to_username
          FROM `credits_ledger` l
          LEFT JOIN `users` fu ON fu.userid = l.from_userid
          LEFT JOIN `users` tu ON tu.userid = l.to_userid
          WHERE l.from_userid = :u OR l.to_userid = :u
          ORDER BY l.id DESC
          LIMIT ".$limit
        );
        $DataBase->Bind(":u", $uid);
        $DataBase->Execute();

        h_json(array("status" => "ok", "rows" => $DataBase->ResultSet()));
    break;

    case "hierarchyStats":
        $auth = h_get_auth_user();
        if(!$auth) h_json(array("status" => "error", "message" => "Unauthorized"));

        $DataBase = new DataBase();
        $today = strtotime(date("Y-m-d 00:00:00"));

        if(h_is_admin($auth)) {
            $DataBase->Query("SELECT COALESCE(SUM(`amount`),0) AS total FROM `credits_ledger` WHERE `created_at` >= :t");
            $DataBase->Bind(":t", $today);
            $DataBase->Execute();
            $volume = floatval(($DataBase->Single()["total"] ?? 0));

            $DataBase->Query("SELECT COUNT(*) AS c FROM `users` WHERE `account_type` = 'agent'");
            $DataBase->Execute();
            $agents = intval(($DataBase->Single()["c"] ?? 0));

            $DataBase->Query("SELECT COUNT(*) AS c FROM `users` WHERE `account_type` = 'player'");
            $DataBase->Execute();
            $players = intval(($DataBase->Single()["c"] ?? 0));

            h_json(array("status" => "ok", "volume_today" => $volume, "agents" => $agents, "players" => $players));
        }

        $uid = intval($auth["userid"]);
        $DataBase->Query("
          SELECT COALESCE(SUM(`amount`),0) AS total
          FROM `credits_ledger`
          WHERE (`from_userid` = :u OR `to_userid` = :u)
            AND `created_at` >= :t
        ");
        $DataBase->Bind(":u", $uid);
        $DataBase->Bind(":t", $today);
        $DataBase->Execute();
        $volume = floatval(($DataBase->Single()["total"] ?? 0));

        $DataBase->Query("SELECT COUNT(*) AS c FROM `users` WHERE `parent_userid` = :u");
        $DataBase->Bind(":u", $uid);
        $DataBase->Execute();
        $directChildren = intval(($DataBase->Single()["c"] ?? 0));

        h_json(array("status" => "ok", "volume_today" => $volume, "direct_children" => $directChildren));
    break;

    case "hierarchyRebuildPaths":
        $auth = h_get_auth_user();
        if(!$auth || !h_is_admin($auth)) h_json(array("status" => "error", "message" => "Admin only"));

        $DataBase = new DataBase();
        $DataBase->StartTransaction();
        try {
            $DataBase->Query("DELETE FROM `users_tree_paths`");
            $DataBase->Execute();

            $DataBase->Query("SELECT `userid`,`parent_userid` FROM `users` ORDER BY `userid` ASC");
            $DataBase->Execute();
            $rows = $DataBase->ResultSet();

            foreach($rows as $u) {
                $uid = intval($u["userid"]);
                $parent = isset($u["parent_userid"]) ? intval($u["parent_userid"]) : 0;

                $DataBase->Query("INSERT INTO `users_tree_paths` (`ancestor_userid`,`descendant_userid`,`depth`) VALUES (:a,:d,0)");
                $DataBase->Bind(":a", $uid);
                $DataBase->Bind(":d", $uid);
                $DataBase->Execute();

                if($parent > 0) {
                    $DataBase->Query("SELECT `ancestor_userid`,`depth` FROM `users_tree_paths` WHERE `descendant_userid` = :p");
                    $DataBase->Bind(":p", $parent);
                    $DataBase->Execute();
                    $ancs = $DataBase->ResultSet();

                    foreach($ancs as $a) {
                        $DataBase->Query("
                          INSERT INTO `users_tree_paths` (`ancestor_userid`,`descendant_userid`,`depth`)
                          VALUES (:aa,:dd,:depth)
                          ON DUPLICATE KEY UPDATE `depth` = LEAST(`depth`, VALUES(`depth`))
                        ");
                        $DataBase->Bind(":aa", intval($a["ancestor_userid"]));
                        $DataBase->Bind(":dd", $uid);
                        $DataBase->Bind(":depth", intval($a["depth"]) + 1);
                        $DataBase->Execute();
                    }
                }
            }

            $DataBase->EndTransaction();
            h_json(array("status" => "ok", "message" => "Hierarchy paths rebuilt", "users" => count($rows)));
        } catch(Exception $e) {
            $DataBase->CancelTransaction();
            h_json(array("status" => "error", "message" => $e->getMessage()));
        }
    break;

    case "currentPrice":
        $Metamask = new Metamask();
        $Other = new Other();
        $Config = new Config();
        $Settings = $Config->settings();


        if(isset($_GET["contractaddr"]) && isset($_GET["amount"])) {
            $contractaddr = $_GET["contractaddr"];
            $amount = $_GET["amount"];            
            $currency = $Settings["currency"];

            $rows = array();
            $rows["price"] = $Other->convertCurrency(floatval($Metamask->getPrice($contractaddr, $amount, "usd")), $currency);
            $rows["amount"] = $amount;
            $rows["vault"] = $currency;
            $rows["status"] = "ok";

            echo json_encode($rows, JSON_PRETTY_PRINT);
            die();
        } else {
            $rows = array();
            $rows["status"] = "error";
            $rows["messages"] = "Invalid parameters!";
            echo json_encode($rows, JSON_PRETTY_PRINT);
            die();
        }
    break;
    case "getTokenContract": 
        $Metamask = new Metamask();

        if(isset($_GET["short"])) {
            $short = $_GET["short"];           

            $rows = array();
            $rows["contract"] = $Metamask->getContract($short);

            echo json_encode($rows, JSON_PRETTY_PRINT);
            die();
        } else {
            $rows = array();
            $rows["status"] = "error";
            $rows["messages"] = "Invalid parameters!";
            echo json_encode($rows, JSON_PRETTY_PRINT);
            die();
        }
    break;
    case "pix":
            $Other = new Other();
            $DataBase = new DataBase();
            $Config = new Config();
            $Settings = $Config->settings();
            $MainCurrency = $Settings["currency"];

            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            $payment = $data['payment'];

            if(isset($payment['status']) && $payment['status'] == "CONFIRMED") {
                if(isset($payment['correlationID'])) {
                    $DataBase->Query("UPDATE `transaction` SET status = :status WHERE id = :id");
                    $DataBase->Bind(":status", 1);
                    $DataBase->Bind(":id", $payment['correlationID']);

                    if($DataBase->Execute()) {
                        $DataBase->Query("SELECT * FROM `transaction` WHERE id = :id");
                        $DataBase->Bind(":id", $payment['correlationID']);
                        $DataBase->Execute();
                        $transaction = $DataBase->Single();
                        $userid = $transaction["userid"];

                        $amount = $Other->convertCurrency(floatval($transaction["amount"]), $transaction["amount"], true);

                        $DataBase->Query("UPDATE users SET balance = balance + :amount WHERE userid = :userid");
                        $DataBase->Bind(":userid", $userid);
                        $DataBase->Bind(":amount", $amount);
                        $DataBase->Execute();
                    }
                }
            }
        break;
    case "paymentwall":
            require_once __DIR__.'/core/libs/paymentwall/paymentwall-php/lib/paymentwall.php';
        $Config = new Config();
        $Other = new Other();
        $paymentwallconfig = $Config->api("paymentwall");

        Paymentwall_Base::setApiType(Paymentwall_Base::API_GOODS);
        Paymentwall_Base::setAppKey($paymentwallconfig["key"]); 
        Paymentwall_Base::setSecretKey($paymentwallconfig["secret"]);

        $pingback = new Paymentwall_Pingback($_GET, $_SERVER['REMOTE_ADDR']);
        if ($pingback->validate()) {
            $productId = $pingback->getProduct()->getId();
            if ($pingback->isDeliverable()) {
                $paymentid = $pingback->getParameter('transaction_id');
                $DataBase->Query("UPDATE `transaction` SET status = :status WHERE id = :id");
                $DataBase->Bind(":status", 1);
                $DataBase->Bind(":title", $paymentid);

                if($DataBase->Execute()) {
                    $DataBase->Query("SELECT * FROM `transaction` WHERE id = :id");
                    $DataBase->Bind(":id", $paymentid);
                    $DataBase->Execute();
                    $transaction = $DataBase->Single();

                    $userid = $transaction["userid"];
                    $amount = floatval($transaction["amount"]);

                    $DataBase->Query("UPDATE users SET balance = balance + :amount WHERE userid = :userid");
                    $DataBase->Bind(":userid", $userid);
                    $DataBase->Bind(":amount", $amount);
                    $DataBase->Execute();
                }
            } else if ($pingback->isCancelable()) {
            } else if ($pingback->isUnderReview()) {
            }
            echo 'OK';
            } else {
                echo $pingback->getErrorSummary();
            }
        break;
    case "stripe":
        $Config = new Config();
        $StripeConfig = $Config->api("stripe");
        $Stripe = new StripePay($StripeConfig["secret"], $StripeConfig["key"]);
        $DataBase = new DataBase();
        
        if(isset($_POST["id"]))
        {
            $paymentid = $_POST["id"];
            $payment = $Stripe->handlePaymentCallback($paymentid);
            if(payment!=false) {
                    $DataBase->Query("UPDATE `transaction` SET status = :status WHERE title = :title");
                    $DataBase->Bind(":status", 1);
                    $DataBase->Bind(":title", $paymentid);

                    if($DataBase->Execute()) {
                        $DataBase->Query("SELECT * FROM `transaction` WHERE title = :title");
                        $DataBase->Bind(":title", $paymentid);
                        $DataBase->Execute();
                        $transaction = $DataBase->Single();

                        $userid = $transaction["userid"];
                        $amount = floatval($transaction["amount"]);

                        $DataBase->Query("UPDATE users SET balance = balance + :amount WHERE userid = :userid");
                        $DataBase->Bind(":userid", $userid);
                        $DataBase->Bind(":amount", $amount);
                        $DataBase->Execute();
                    }
            }
        }
        break;
    case "metamask": 
        $Other = new Other();
        $Config = new Config();
        $DataBase = new DataBase();
        $Metamask = new Metamask();
        $Settings = $Config->settings();
        $MainCurrency = $Settings["currency"];

        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);
        if ($data === null) {
            $rows = array();
            $rows["status"] = "error";
            $rows["messages"] = "Something went wrong!";
        } else {
            $amount = $data['amount'];
            $userid = $data['userid'];
            $txid = $data['txid'];
            $currency = $data['token'];
            $contractaddr = $Metamask->getContract($currency);
            $value = $Metamask->getPrice($contractaddr);

            $DataBase->Query("INSERT INTO `crypto_transactions` (inspected, status, type, userid, name, avatar, xp, txnid, address,currency, amount, value, exchange, fee, time) VALUES (:inspected, :status, :type, :userid, :name, :avatar, :xp, :txnid, :address,:currency, :amount, :value, :exchange, :fee, :time)");

            $DataBase->Bind(':inspected', "");
            $DataBase->Bind(':status', 0);
            $DataBase->Bind(':type', "metamask");
            $DataBase->Bind(':userid', $userid);
            $DataBase->Bind(':name', "");
            $DataBase->Bind(':avatar', "");
            $DataBase->Bind(':xp', "");
            $DataBase->Bind(':txnid', $txid);
            $DataBase->Bind(':address', "");
            $DataBase->Bind(':currency', $currency);
            $DataBase->Bind(':amount', $amount);
            $DataBase->Bind(':value', $value);
            $DataBase->Bind(':exchange', "");
            $DataBase->Bind(':fee', "");
            $DataBase->Bind(':time', time());
        }
        echo json_encode($rows, JSON_PRETTY_PRINT);
        die();
    break;
case "nowpayments":
    $DataBase = new DataBase();
    $Config = new Config();
    $Secret = $Config->api("nowpayments")["secret"];
    
    $error_msg = "Unknown error";
    $auth_ok = false;
    $request_data = null;

    $recived_hmac = null;
    if (isset($_SERVER['HTTP_X_NOWPAYMENTS_SIG']) && !empty($_SERVER['HTTP_X_NOWPAYMENTS_SIG'])) {
        $recived_hmac = $_SERVER['HTTP_X_NOWPAYMENTS_SIG'];
    } elseif (isset($_SERVER['HTTP_x_nowpayments_sig']) && !empty($_SERVER['HTTP_x_nowpayments_sig'])) {
        $recived_hmac = $_SERVER['HTTP_x_nowpayments_sig'];
    }
    if ($recived_hmac === null) {
        $error_msg = 'No HMAC signature sent.';
        break;
    }

    $request_json = file_get_contents('php://input');
    if ($request_json === false || $request_json === '') {
        $error_msg = 'Error reading POST data';
        break;
    }

    $request_data = json_decode($request_json, true);
    if (!is_array($request_data)) {
        $error_msg = 'Invalid JSON data';
        break;
    }

    ksort($request_data);
    $sorted_request_json = json_encode($request_data, JSON_UNESCAPED_SLASHES);

    if ($sorted_request_json === false) {
        $error_msg = 'Error encoding sorted JSON';
        break;
    }

    $computed_hmac = hash_hmac('sha512', $sorted_request_json, trim($Secret));

    if (!hash_equals($computed_hmac, $recived_hmac)) {
        $error_msg = 'HMAC signature does not match';
        break;
    }

    $auth_ok = true;

    if ($auth_ok) {
        if (isset($request_data["payment_status"]) && $request_data["payment_status"] === "finished") {
            $DataBase->Query("SELECT * FROM transaction WHERE title = :txid AND status = 0");
            $DataBase->Bind(":txid", $request_data["payment_id"]);
            $DataBase->Execute();
            if ($DataBase->RowCount() > 0) {
                $transaction = $DataBase->Single();
                $user = $transaction["user"];

                $DataBase->Query("UPDATE transaction SET status = :status WHERE title = :txid");
                $DataBase->Bind(":txid", $request_data["payment_id"]);
                $DataBase->Bind(":status", 1);
                $DataBase->Execute();

                $DataBase->Query("UPDATE users SET balance = balance + :amount WHERE userid = :user");
                $DataBase->Bind(":amount", $transaction["amount"]);
                $DataBase->Bind(":user", $user);
                $DataBase->Execute();
            }
        }
    }
break;
    case "withdraw": 
        $rows = array();
        $DataBase = new DataBase(); 
        $Config = new Config();
        $Other = new Other();

        $recaptcha = $Other->CheckRecaptcha($_POST['g-recaptcha-response']);

        if(isset($_POST["type"]) && $_POST["type"]=="crypto" && $_POST["userid"] && $recaptcha["success"] === true) {
            if(isset($_POST["address"]) && isset($_POST["currency"]) && isset($_POST["amount"])) {
                $cryptoAddr = $_POST["address"];
                $amount = $_POST["amount"];
                $userId = $_POST["userid"];
                $cryptoVault = $_POST["currency"];

                $DataBase->Query("INSERT INTO withdraws (toaddr, type, ccnum, ccdate, cryptoaddr, cryptovault, amount, status, userid, date) VALUES (:toAddr, :type, :ccNum, :ccDate, :cryptoAddr, :cryptoVault, :amount, :status, :userId, CURRENT_TIMESTAMP())");
                $DataBase->Bind(':toAddr', "");
                $DataBase->Bind(':type', "crypto");
                $DataBase->Bind(':ccNum', "");
                $DataBase->Bind(':ccDate', "");
                $DataBase->Bind(':cryptoAddr', $cryptoAddr);
                $DataBase->Bind(':cryptoVault', $cryptoVault);
                $DataBase->Bind(':amount', $amount);
                $DataBase->Bind(':status', 0);
                $DataBase->Bind(':userId', $userId);

                if($DataBase->Execute())
                {
                    $DataBase->Query("UPDATE users SET balance = balance - :newBalance WHERE userid = :idd");
                    $DataBase->Bind(":newBalance", $amount);
                    $DataBase->Bind(":idd", $userId);

                    if($DataBase->Execute()) {
                        $rows["status"] = "ok";
                        $rows["messages"] = "We will proceed your withdraw soon!";
                    } else {
                        $rows["status"] = "error";
                        $rows["messages"] = "Something went wrong!";
                    }
                } else {
                    $rows["status"] = "error";
                    $rows["messages"] = "Something went wrong!";
                }
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Please fill all inputs!";
            }
        } else if(isset($_POST["type"]) && $_POST["type"]=="credicard" && $_POST["userid"] && $recaptcha["success"] === true) {
            if(isset($_POST["ccnum"]) && isset($_POST["amount"]) && isset($_POST["ccyear"]) && isset($_POST["ccmonth"])) {
                $ccnum = $_POST["ccnum"];
                $ccyear = $_POST["ccyear"];
                $ccmonth = $_POST["ccmonth"];
                $ccexpire = $ccyear. " / ".$ccmonth;

                $amount = $_POST["amount"];
                $userId = $_POST["userid"];
                

                $DataBase->Query("INSERT INTO withdraws (toaddr, type, ccnum, ccdate, cryptoaddr, cryptovault, amount, status, userid, date) VALUES (:toAddr, :type, :ccNum, :ccDate, :cryptoAddr, :cryptoVault, :amount, :status, :userId, CURRENT_TIMESTAMP())");
                $DataBase->Bind(':toAddr', "");
                $DataBase->Bind(':type', "creditcard");
                $DataBase->Bind(':ccNum', $ccnum);
                $DataBase->Bind(':ccDate', $ccexpire);
                $DataBase->Bind(':cryptoAddr', "");
                $DataBase->Bind(':cryptoVault', "");
                $DataBase->Bind(':amount', $amount);
                $DataBase->Bind(':status', 0);
                $DataBase->Bind(':userId', $userId);

                if($DataBase->Execute())
                {
                    $DataBase->Query("UPDATE users SET balance = balance - :newBalance WHERE userid = :idd");
                    $DataBase->Bind(":newBalance", $amount);
                    $DataBase->Bind(":idd", $userId);

                    if($DataBase->Execute()) {
                        $rows["status"] = "ok";
                        $rows["messages"] = "We will proceed your withdraw soon!";
                    } else {
                        $rows["status"] = "error";
                        $rows["messages"] = "Something went wrong!";
                    }
                } else {
                    $rows["status"] = "error";
                    $rows["messages"] = "Something went wrong!";
                }
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Please fill all inputs!";
            }
        } else if(isset($_POST["type"]) && $_POST["type"]=="metamask" && $_POST["userid"] && $recaptcha["success"] === true) {
            if(isset($_POST["address"]) && isset($_POST["currency"]) && isset($_POST["amount"])) {
                $cryptoAddr = $_POST["address"];
                $amount = $_POST["amount"];
                $userId = $_POST["userid"];
                $cryptoVault = $_POST["currency"];

                $DataBase->Query("INSERT INTO withdraws (toaddr, type, ccnum, ccdate, cryptoaddr, cryptovault, amount, status, userid, date) VALUES (:toAddr, :type, :ccNum, :ccDate, :cryptoAddr, :cryptoVault, :amount, :status, :userId, CURRENT_TIMESTAMP())");
                $DataBase->Bind(':toAddr', "");
                $DataBase->Bind(':type', "metamask");
                $DataBase->Bind(':ccNum', "");
                $DataBase->Bind(':ccDate', "");
                $DataBase->Bind(':cryptoAddr', $cryptoAddr);
                $DataBase->Bind(':cryptoVault', $cryptoVault);
                $DataBase->Bind(':amount', $amount);
                $DataBase->Bind(':status', 0);
                $DataBase->Bind(':userId', $userId);

                if($DataBase->Execute())
                {
                    $DataBase->Query("UPDATE users SET balance = balance - :newBalance WHERE userid = :idd");
                    $DataBase->Bind(":newBalance", $amount);
                    $DataBase->Bind(":idd", $userId);

                    if($DataBase->Execute()) {
                        $rows["status"] = "ok";
                        $rows["messages"] = "We will proceed your withdraw soon!";
                    } else {
                        $rows["status"] = "error";
                        $rows["messages"] = "Something went wrong!";
                    }
                } else {
                    $rows["status"] = "error";
                    $rows["messages"] = "Something went wrong!";
                }
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Please fill all inputs!";
            }
        } else if (isset($_POST["type"]) && $_POST["type"]=="pix" && $_POST["userid"] && $recaptcha["success"] === true) {
            if(isset($_POST["address"]) && isset($_POST["amount"])) {
                $toAddr = $_POST["address"];
                $amount = $_POST["amount"];
                $userId = $_POST["userid"];

                $DataBase->Query("INSERT INTO withdraws (toaddr, type, ccnum, ccdate, cryptoaddr, cryptovault, amount, status, userid, date) VALUES (:toAddr, :type, :ccNum, :ccDate, :cryptoAddr, :cryptoVault, :amount, :status, :userId, CURRENT_TIMESTAMP())");
                $DataBase->Bind(':toAddr', $toAddr);
                $DataBase->Bind(':type', "pix");
                $DataBase->Bind(':ccNum', "");
                $DataBase->Bind(':ccDate', "");
                $DataBase->Bind(':cryptoAddr', "");
                $DataBase->Bind(':cryptoVault', "");
                $DataBase->Bind(':amount', $amount);
                $DataBase->Bind(':status', 0);
                $DataBase->Bind(':userId', $userId);

                if($DataBase->Execute())
                {
                    $DataBase->Query("UPDATE users SET balance = balance - :newBalance WHERE userid = :idd");
                    $DataBase->Bind(":newBalance", $amount);
                    $DataBase->Bind(":idd", $userId);

                    if($DataBase->Execute()) {
                        $rows["status"] = "ok";
                        $rows["messages"] = "We will proceed your withdraw soon!";
                    } else {
                        $rows["status"] = "error";
                        $rows["messages"] = "Something went wrong!";
                    }
                } else {
                    $rows["status"] = "error";
                    $rows["messages"] = "Something went wrong!";
                }
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Please fill all inputs!";
            }
        } else {
            $rows["status"] = "error";
            $rows["messages"] = "Payment gateway doesnt exist!";
        }
        echo json_encode($rows, JSON_PRETTY_PRINT);
        break;
        case "adminGetWhiteLabel":
            h_require_admin_or_fail();
            $Config = new Config();
            $settings = $Config->settings();
            $wl = h_get_white_label_settings();
            $runtime = h_load_white_label_runtime();
            $disabledProviderMap = h_get_disabled_providers_effective();

            $DataBase = new DataBase();
            $DataBase->Query("SELECT `id`,`name`,`url`,`key`,`secret`,`status` FROM `apis` ORDER BY `name` ASC");
            $DataBase->Execute();
            $providers = $DataBase->ResultSet();
            if(!is_array($providers)) $providers = array();
            foreach($providers as &$p) {
                $k = strtolower(trim(strval($p["name"] ?? "")));
                $p["status"] = ($k !== "" && isset($disabledProviderMap[$k])) ? 0 : 1;
            }
            unset($p);

            // Merge providers discovered from game catalog (e.g. NordAPI) so admin list is complete.
            $providerByName = array();
            foreach($providers as $p) {
                $n = strtolower(trim(strval($p["name"] ?? "")));
                if($n === "") continue;
                $providerByName[$n] = true;
            }

            $catalogPath = __DIR__."/server/b_games_all.json";
            if(file_exists($catalogPath)) {
                $raw = file_get_contents($catalogPath);
                $catalog = json_decode($raw, true);
                if(is_array($catalog)) {
                    $catalogProviders = array();
                    foreach($catalog as $g) {
                        $pn = trim(strval($g["provider"] ?? ($g["producer"] ?? "")));
                        if($pn !== "") $catalogProviders[strtolower($pn)] = $pn;
                    }

                    foreach($catalogProviders as $k => $providerName) {
                        if(isset($providerByName[$k])) continue;
                        $providers[] = array(
                            "id" => 0,
                            "name" => $providerName,
                            "url" => "",
                            "key" => "",
                            "secret" => "",
                            "status" => isset($disabledProviderMap[$k]) ? 0 : 1
                        );
                    }
                }
            }

            usort($providers, function($a, $b){
                return strcasecmp(strval($a["name"] ?? ""), strval($b["name"] ?? ""));
            });

            h_json(array(
                "status" => "ok",
                "site" => array(
                    "name" => h_settings_value($settings, "name", "Casino"),
                    "url" => h_settings_value($settings, "url", ""),
                    "port" => intval(h_settings_value($settings, "port", 2053)),
                    "keywords" => h_settings_value($settings, "keywords", ""),
                    "metadesc" => h_settings_value($settings, "metadesc", ""),
                    "maintenance" => intval(h_settings_value($settings, "maintenance", 0)),
                    "maintenance_message" => h_settings_value($settings, "maintenance_message", "")
                ),
                "white_label" => $wl,
                "providers" => $providers,
                "runtime" => $runtime
            ));
        break;

        case "adminSaveWhiteLabel":
            h_require_admin_or_fail();
            h_ensure_white_label_tables();

            $allowedWL = array(
                "brand_logo", "brand_logo_min", "brand_name",
                "theme_main", "theme_bg_body", "theme_bg_dark", "theme_bg_light", "theme_text",
                "deposits_enabled", "withdraws_enabled", "slots_enabled", "sportsbook_enabled",
                "top_games_ids",
                "home_slider_items",
                "home_section_slots_image",
                "home_section_sportsbook_image",
                "home_section_casino_crash_image",
                "home_section_casino_dice_image",
                "home_section_casino_plinko_image",
                "home_section_casino_tower_image",
                "home_section_casino_mines_image",
                "home_section_casino_roulette_image"
            );

            $boolWLKeys = array("deposits_enabled", "withdraws_enabled", "slots_enabled", "sportsbook_enabled");
            $urlWLKeys = array(
                "home_section_slots_image",
                "home_section_sportsbook_image",
                "home_section_casino_crash_image",
                "home_section_casino_dice_image",
                "home_section_casino_plinko_image",
                "home_section_casino_tower_image",
                "home_section_casino_mines_image",
                "home_section_casino_roulette_image"
            );

            foreach($allowedWL as $k) {
                if(isset($_POST[$k])) {
                    $v = strval($_POST[$k]);

                    if(in_array($k, $boolWLKeys, true)) {
                        $v = intval($v) ? "1" : "0";
                    }

                    if(in_array($k, $urlWLKeys, true)) {
                        $v = trim($v);
                    }

                    if($k === "home_slider_items") {
                        $decoded = json_decode($v, true);
                        if(!is_array($decoded)) {
                            h_json(array("status" => "error", "message" => "Invalid home slider payload (JSON array expected)."));
                        }

                        $normalized = array();
                        foreach($decoded as $idx => $item) {
                            if(!is_array($item)) {
                                h_json(array("status" => "error", "message" => "Invalid home slider item at index ".$idx."."));
                            }

                            $image = trim(strval($item["image"] ?? ""));
                            if($image === "") {
                                h_json(array("status" => "error", "message" => "Each home slider item must contain a non-empty image URL."));
                            }

                            $normalized[] = array(
                                "image" => $image,
                                "title" => trim(strval($item["title"] ?? "")),
                                "subtitle" => trim(strval($item["subtitle"] ?? "")),
                                "ctaLabel" => trim(strval($item["ctaLabel"] ?? "")),
                                "ctaLink" => trim(strval($item["ctaLink"] ?? ""))
                            );
                        }

                        $encoded = json_encode($normalized, JSON_UNESCAPED_SLASHES);
                        if($encoded === false) {
                            h_json(array("status" => "error", "message" => "Unable to encode home slider payload."));
                        }
                        $v = $encoded;
                    }

                    h_save_white_label_setting($k, $v);
                }
            }

            $allowedInfo = array("name","url","port","keywords","metadesc","maintenance","maintenance_message");
            $sets = array();
            foreach($allowedInfo as $k) {
                if(isset($_POST[$k])) $sets[$k] = $_POST[$k];
            }
            if(count($sets) > 0) {
                $DataBase = new DataBase();
                $DataBase->Query("SELECT `id` FROM `info` WHERE `id` = 1 LIMIT 1");
                $DataBase->Execute();
                if($DataBase->RowCount() <= 0) {
                    $DataBase->Query("INSERT INTO `info` (`id`) VALUES (1)");
                    $DataBase->Execute();
                }

                if(isset($sets["maintenance"])) $sets["maintenance"] = intval($sets["maintenance"]) ? 1 : 0;
                if(isset($sets["port"])) $sets["port"] = intval($sets["port"]);

                $parts = array();
                foreach($sets as $k => $v) $parts[] = "`".$k."` = :".$k;

                if(count($parts) > 0) {
                    $DataBase->Query("UPDATE `info` SET ".implode(", ", $parts)." WHERE `id` = 1");
                    foreach($sets as $k => $v) $DataBase->Bind(":".$k, $v);
                    $DataBase->Execute();
                }
            }

            if(isset($_POST["disabled_game_ids"]) || isset($_POST["disabled_providers"])) {
                $runtime = h_load_white_label_runtime();
                if(isset($_POST["disabled_game_ids"])) {
                    $arr = json_decode($_POST["disabled_game_ids"], true);
                    $runtime["disabled_game_ids"] = is_array($arr) ? array_values(array_unique(array_map('strval', $arr))) : array();
                }
                if(isset($_POST["disabled_providers"])) {
                    $arr = json_decode($_POST["disabled_providers"], true);
                    $runtime["disabled_providers"] = is_array($arr) ? array_values(array_unique(array_map('strval', $arr))) : array();
                }
                h_save_white_label_runtime($runtime);
            }

            h_json(array("status" => "ok", "message" => "White label settings saved"));
        break;

        case "adminSaveProvider":
            h_require_admin_or_fail();
            $id = intval($_POST["id"] ?? 0);
            $name = trim($_POST["name"] ?? "");
            $url = trim($_POST["url"] ?? "");
            $key = trim($_POST["key"] ?? "");
            $secret = trim($_POST["secret"] ?? "");
            $status = intval($_POST["status"] ?? 1) ? 1 : 0;

            if($name === "") h_json(array("status" => "error", "message" => "Provider name is required"));

            $DataBase = new DataBase();
            $oldName = "";
            if($id > 0) {
                $DataBase->Query("SELECT `name` FROM `apis` WHERE `id` = :id LIMIT 1");
                $DataBase->Bind(":id", $id);
                $DataBase->Execute();
                if($DataBase->RowCount() > 0) {
                    $old = $DataBase->Single();
                    $oldName = trim(strval($old["name"] ?? ""));
                }

                $DataBase->Query("UPDATE `apis` SET `name`=:name, `url`=:url, `key`=:apikey, `secret`=:secret, `status`=:status WHERE `id`=:id");
                $DataBase->Bind(":id", $id);
            } else {
                $DataBase->Query("INSERT INTO `apis` (`name`,`url`,`key`,`secret`,`status`) VALUES (:name,:url,:apikey,:secret,:status)");
            }
            $DataBase->Bind(":name", $name);
            $DataBase->Bind(":url", $url);
            $DataBase->Bind(":apikey", $key);
            $DataBase->Bind(":secret", $secret);
            $DataBase->Bind(":status", $status);
            $DataBase->Execute();

            // Standardized provider visibility source: runtime disabled_providers.
            $runtime = h_load_white_label_runtime();
            $arr = array_values(array_unique(array_map('strval', $runtime["disabled_providers"] ?? array())));
            $arr = array_values(array_filter($arr, function($x) use ($name, $oldName){
                $lx = strtolower(trim(strval($x)));
                if($lx === strtolower($name)) return false;
                if($oldName !== "" && $lx === strtolower($oldName)) return false;
                return true;
            }));
            if($status === 0 && $name !== "") $arr[] = $name;
            $runtime["disabled_providers"] = array_values(array_unique($arr));
            h_save_white_label_runtime($runtime);

            h_json(array("status" => "ok", "message" => "Provider saved"));
        break;

        case "adminListGames":
            h_require_admin_or_fail();
            $catalogPath = __DIR__."/server/b_games_all.json";
            if(!file_exists($catalogPath)) h_json(array("status" => "error", "message" => "Game catalog not found"));

            $raw = file_get_contents($catalogPath);
            $games = json_decode($raw, true);
            if(!is_array($games)) $games = array();

            $runtime = h_load_white_label_runtime();
            $disabledGameIds = array_map('strval', $runtime["disabled_game_ids"] ?? array());
            $disabledMap = array_fill_keys(array_map('strtolower', $disabledGameIds), true);
            $providerMap = h_get_disabled_providers_effective();

            $out = array();
            foreach($games as $g) {
                $id2 = strval($g["identifier2"] ?? "");
                $provider = strval($g["provider"] ?? ($g["producer"] ?? ""));
                $out[] = array(
                    "identifier2" => $id2,
                    "title" => strval($g["title"] ?? $id2),
                    "provider" => $provider,
                    "enabled" => !isset($disabledMap[strtolower($id2)]) && !isset($providerMap[strtolower($provider)])
                );
            }

            h_json(array("status" => "ok", "games" => $out, "runtime" => $runtime));
        break;

        case "adminToggleGame":
            h_require_admin_or_fail();
            $id2 = trim($_POST["identifier2"] ?? "");
            $provider = trim($_POST["provider"] ?? "");
            $enabled = intval($_POST["enabled"] ?? 1) ? 1 : 0;
            $scope = trim($_POST["scope"] ?? "game"); // game|provider

            $runtime = h_load_white_label_runtime();
            $runtime["disabled_game_ids"] = array_values(array_unique(array_map('strval', $runtime["disabled_game_ids"] ?? array())));
            $runtime["disabled_providers"] = array_values(array_unique(array_map('strval', $runtime["disabled_providers"] ?? array())));

            if($scope === "provider") {
                if($provider === "") h_json(array("status" => "error", "message" => "Missing provider"));
                $arr = array_values(array_filter($runtime["disabled_providers"], function($x) use ($provider) { return strtolower($x) !== strtolower($provider); }));
                if(!$enabled) $arr[] = $provider;
                $runtime["disabled_providers"] = array_values(array_unique($arr));
            } else {
                if($id2 === "") h_json(array("status" => "error", "message" => "Missing game identifier2"));
                $arr = array_values(array_filter($runtime["disabled_game_ids"], function($x) use ($id2) { return strtolower($x) !== strtolower($id2); }));
                if(!$enabled) $arr[] = $id2;
                $runtime["disabled_game_ids"] = array_values(array_unique($arr));
            }

            h_save_white_label_runtime($runtime);
            h_json(array("status" => "ok", "message" => "Game visibility updated"));
        break;

        case "processPayment":
            $rows = array();
            $User = new User();
            $DataBase = new DataBase(); 
            $Config = new Config();
            $Other = new Other();

            // Use the HTTP cookie instead of trusting a cookie value posted by the client.
            $cookie = isset($_COOKIE["session"]) ? $_COOKIE["session"] : (isset($_POST["cookie"]) ? $_POST["cookie"] : null);
            $authUser = $cookie ? $User->FindUserByCookie($cookie) : false;

            if(isset($_POST["paymentid"]) && isset($_POST["status"]) && $authUser && $User->isAdmin($authUser["rank"])) {
                $DataBase->Query("UPDATE `withdraws` SET status = :status WHERE `id` = :paymentid");
                $DataBase->Bind(":paymentid", $_POST["paymentid"]);
                $DataBase->Bind(":status", $_POST["status"]);

                if($DataBase->Execute()) {
                    $rows["status"] = "ok";
                    $rows["messages"] = "Successful";
                } else {
                    $rows["status"] = "error";
                    $rows["messages"] = "Something went wrong!";
                }
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Something went wrong1!";
            }
            echo json_encode($rows, JSON_PRETTY_PRINT);
        break;
        case "adminUpdateInfo":
            $rows = array();
            $User = new User();
            $DataBase = new DataBase();

            $cookie = isset($_COOKIE["session"]) ? $_COOKIE["session"] : null;
            $authUser = $cookie ? $User->FindUserByCookie($cookie) : false;

            if(!$authUser || !$User->isAdmin($authUser["rank"])) {
                $rows["status"] = "error";
                $rows["messages"] = "Unauthorized";
                echo json_encode($rows, JSON_PRETTY_PRINT);
                break;
            }

            // Whitelist fields we allow to be edited from the admin panel.
            $allowed = array(
                "name",
                "url",
                "port",
                "keywords",
                "metadesc",
                "lang",
                "maintenance",
                "maintenance_message",
                "steam",
                "twitter",
                "facebook",
                "telegram",
                "discord",
                "instagram"
            );

            $sets = array();
            foreach($allowed as $k) {
                if(isset($_POST[$k])) {
                    $sets[$k] = $_POST[$k];
                }
            }

            if(count($sets) <= 0) {
                $rows["status"] = "error";
                $rows["messages"] = "No fields provided";
                echo json_encode($rows, JSON_PRETTY_PRINT);
                break;
            }

            // Normalize values
            if(isset($sets["maintenance"])) $sets["maintenance"] = intval($sets["maintenance"]) ? 1 : 0;
            if(isset($sets["port"])) $sets["port"] = intval($sets["port"]);
            if(isset($sets["lang"])) $sets["lang"] = substr(preg_replace('/[^a-zA-Z0-9_-]/', '', $sets["lang"]), 0, 10);

            $sqlParts = array();
            foreach($sets as $k => $v) {
                $sqlParts[] = "`".$k."` = :".$k;
            }

            // Update the single row (id=1). If it doesn't exist, insert it first.
            $DataBase->Query("SELECT `id` FROM `info` WHERE `id` = 1 LIMIT 1");
            $DataBase->Execute();
            if($DataBase->RowCount() <= 0) {
                $DataBase->Query("INSERT INTO `info` (`id`) VALUES (1)");
                $DataBase->Execute();
            }

            $DataBase->Query("UPDATE `info` SET ".implode(", ", $sqlParts)." WHERE `id` = 1");
            foreach($sets as $k => $v) {
                $DataBase->Bind(":".$k, $v);
            }

            if($DataBase->Execute()) {
                $rows["status"] = "ok";
                $rows["messages"] = "Saved";
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Save failed";
            }

            echo json_encode($rows, JSON_PRETTY_PRINT);
        break;
        case "adminUpdateUser":
            $rows = array();
            $User = new User();
            $DataBase = new DataBase();

            $cookie = isset($_COOKIE["session"]) ? $_COOKIE["session"] : null;
            $authUser = $cookie ? $User->FindUserByCookie($cookie) : false;

            if(!$authUser || !$User->isAdmin($authUser["rank"])) {
                $rows["status"] = "error";
                $rows["messages"] = "Unauthorized";
                echo json_encode($rows, JSON_PRETTY_PRINT);
                break;
            }

            if(!isset($_POST["userid"])) {
                $rows["status"] = "error";
                $rows["messages"] = "Missing userid";
                echo json_encode($rows, JSON_PRETTY_PRINT);
                break;
            }

            $userid = intval($_POST["userid"]);
            $allowed = array("rank", "balance", "verified", "initialized", "username", "email", "name", "avatar");
            $sets = array();

            foreach($allowed as $k) {
                if(isset($_POST[$k])) $sets[$k] = $_POST[$k];
            }

            if(count($sets) <= 0) {
                $rows["status"] = "error";
                $rows["messages"] = "No fields provided";
                echo json_encode($rows, JSON_PRETTY_PRINT);
                break;
            }

            if(isset($sets["rank"])) $sets["rank"] = intval($sets["rank"]);
            if(isset($sets["verified"])) $sets["verified"] = intval($sets["verified"]) ? 1 : 0;
            if(isset($sets["initialized"])) $sets["initialized"] = intval($sets["initialized"]) ? 1 : 0;
            if(isset($sets["balance"])) $sets["balance"] = floatval($sets["balance"]);

            $sqlParts = array();
            foreach($sets as $k => $v) {
                $sqlParts[] = "`".$k."` = :".$k;
            }

            $DataBase->Query("UPDATE `users` SET ".implode(", ", $sqlParts)." WHERE `userid` = :userid");
            $DataBase->Bind(":userid", $userid);
            foreach($sets as $k => $v) {
                $DataBase->Bind(":".$k, $v);
            }

            if($DataBase->Execute()) {
                $rows["status"] = "ok";
                $rows["messages"] = "Updated";
            } else {
                $rows["status"] = "error";
                $rows["messages"] = "Update failed";
            }

            echo json_encode($rows, JSON_PRETTY_PRINT);
        break;
        case "nowMinimalDeposit":
            $Config = new Config();
            $Settings = $Config->settings();
            $MainCurrency = $Settings["currency"];
            
            $nowpaymentskey = $Config->api("nowpayments")["key"];
            $nowpayments = new NowPaymentsAPI($nowpaymentskey);

            $mindeposit = json_decode($nowpayments->getMinimumPaymentAmount(["currency_from" => $MainCurrency, "currency_to" => $_GET["currency"]]), true)["min_amount"];
            $deposit = array("mindeposit" => $mindeposit);
            echo json_encode($deposit, JSON_PRETTY_PRINT);
        break;
        case "slot":
            $DataBase = new DataBase();
            $Config = new Config();
            $tokenwebhook = $Config->api("mortalsoft")["secret"];
            
            $id = $_GET['identifier'] ?? null;
            $newBalance = $_GET['new_balance'] ?? null;
            $oldBalance = $_GET['old_balance'] ?? null;
            $token = $_GET['token'] ?? null;
            
            if ($token != $tokenwebhook) {
                http_response_code(401);
                exit('Invalid token');
            }
            
            if (!$id || !$newBalance) {
                http_response_code(402);
                exit('Invalid payload');
            }
            
            
            try {
                $DataBase->Query("UPDATE users SET balance = :newBalance WHERE userid = :idd");
                $DataBase->Bind(":newBalance", $newBalance);
                $DataBase->Bind(":idd", $id);
                $updateBal = $DataBase->Execute();
            
                if (floatval($newBalance) >= floatval($oldBalance)) {
                    $amount = floatval($newBalance) - floatval($oldBalance);
                } else {
                    $amount = floatval($oldBalance) - floatval($newBalance);
                }
                    
                $xp = intval(round($amount,2) * 100);
            
                if (date('w') == 0 || date('w') == 6) {
                    $xp *= 2;
                }
            
                $DataBase->Query("UPDATE users SET xp = xp + :newXP WHERE userid = :idd");
                $DataBase->Bind(":newXP", $xp);
                $DataBase->Bind(":idd", $id);
                $updatexp = $DataBase->Execute();
            
                $DataBase->Query("INSERT INTO `slots_bets` SET `userid` = :userid, `xp` = :xp, `amount` = :amount, `game` = :game, `time` = :time");
                $DataBase->Bind(':userid',  $id);
                $DataBase->Bind(':xp', $xp);
                $DataBase->Bind(':amount', $amount);
                $DataBase->Bind(':game', "Slots");
                $DataBase->Bind(':time', time());
            
                $trans = $DataBase->execute();
            
                if ($updateBal && $trans && $updatexp) {
                    http_response_code(200);
                    echo 'User balance updated successfully';
                } else {
                    http_response_code(502);
                    echo 'Something went wrong';
                }
            } catch (PDOException $e) {
                http_response_code(501);
                exit('Database connection failed');
            }
        break;

}

<?php
//**************************************************//
// FOR CUSTOM GAMBLING SITES CONTACT US ON TELEGRAM //
//**************************************************//
// 	 MortalSoft Telegram https://t.me/mortalsoft    //
//   RENT YOUR SLOTS API https://mortalsoft.online  //
//**************************************************//

$projectRoot = dirname(__DIR__);

require_once $projectRoot.'/core/sql.php';
require $projectRoot.'/core/libs/autoload.php';
require_once $projectRoot.'/core/loader.php';


$DataBase = new DataBase();
$User = new User();
$Other = new Other();
$Config = new Config();
$Metamask = new Metamask();

$Settings = $Config->settings();
$mortalsoftApi = $Config->api("mortalsoft");
$mortalsoftKey = (is_array($mortalsoftApi) && isset($mortalsoftApi["key"])) ? $mortalsoftApi["key"] : "";
$Config->check($mortalsoftKey);

if (!function_exists('cfg_value')) {
	function cfg_value($arr, $key, $default = '') {
		return (is_array($arr) && array_key_exists($key, $arr)) ? $arr[$key] : $default;
	}
}

if (!function_exists('cfg_table_exists')) {
	function cfg_table_exists($tableName) {
		global $DataBase;
		try {
			$DataBase->Query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t LIMIT 1");
			$DataBase->Bind(":t", $tableName);
			$DataBase->Execute();
			return $DataBase->RowCount() > 0;
		} catch (Exception $e) {
			return false;
		}
	}
}

$root = '/';
$path = $_GET['page'] ?? '';
$port = intval(cfg_value($Settings, "port", 2053));

$sitename = cfg_value($Settings, "name", "Casino");
$sitekeywords = cfg_value($Settings, "keywords", "casino");
$siteauthor = 'MortalSoft';
$siteurl = cfg_value($Settings, "url", "http://localhost");
$sitedescription = $sitename.' | '. cfg_value($Settings, "description", "Casino");
$metadesc = cfg_value($Settings, "metadesc", $sitedescription);

$rewards_amounts = array();
$names_pages = $Config->translation()["names_pages"];
$ranks_name = $Config->translation()["ranks"];

$referral_commission_deposit = floatval(cfg_value($Settings, "referralcomission", 0));

$affiliates_requirement = array();
$affiliates_commission = array('deposit' => floatval(cfg_value($Settings, "afcomdeposit", 0)), 'bet' => floatval(cfg_value($Settings, "afcombet", 0)));

$banip_excluded = array();
$ban_excluded = array();
$maintenance_excluded = array();
$bonus_allowed = array();

global $DataBase, $Other, $Config, $Metamask, $siteurl, $port, $api, $apiToken;

$hasRewardsTable = cfg_table_exists("rewards");
if($hasRewardsTable) {
	try {
		$DataBase->Query("SELECT * FROM rewards");
		$DataBase->Execute();
		foreach($DataBase->ResultSet() as $ms => $row) {
			$rewards_amounts[$row["name"]] = floatval($row["reward"]);
		}
	} catch (Exception $e) {}
}

$hasReferralReqTable = cfg_table_exists("referral_requirements");
if($hasReferralReqTable) {
	try {
		$DataBase->Query("SELECT * FROM referral_requirements");
		$DataBase->Execute();
		foreach($DataBase->ResultSet() as $ms => $row) {
			$affiliates_requirement[] = floatval($row["req"]);
		}
	} catch (Exception $e) {}
}

$level_start = intval(cfg_value($Settings, "levelstart", 500));
$level_next = floatval(cfg_value($Settings, "levelnext", 0.235));

$maintenance = intval(cfg_value($Settings, 'maintenance', 0));
$maintenance_message = cfg_value($Settings, 'maintenance_message', '');

// SOCIAL MEDIA
$link_steam = cfg_value($Settings, "steam", "");
$link_twitter = cfg_value($Settings, "twitter", "");
$link_facebook = cfg_value($Settings, "facebook", "");
$link_telegram = cfg_value($Settings, "telegram", "");
$link_discord = cfg_value($Settings, "discord", "");
$link_instagram = cfg_value($Settings, "instagram", "");

$user_binds = array('google' => false, 'facebook' => false, 'steam' => false);
if(isset($user['userid'])) {
	foreach ($Config->bind($user['userid']) as $key => $value) {
    		$user_binds[$value['bind']] = true;
	}
}

$rewards['amounts'] = $rewards_amounts;

$affiliates['requirement'] = $affiliates_requirement;
$affiliates['commission'] = $affiliates_commission;

$profile['binds'] = $user_binds;
if(isset($user['userid'])) {
	$profile['bet'] = -$Config->bet($user['userid'])['bet'];
	$profile['win'] = $Config->win($user['userid'])['win'];
	$profile['have_supports'] = $Config->support($user['userid'])['countSupports'];
	$profile['bets'] = -$Config->bets($user['userid'])['bets'];
} else {
	$profile['bet'] = 0;
	$profile['win'] = 0;
	$profile['have_supports'] = 0;
	$profile['bets'] = 0;
}

$ipAddress = !empty($_SERVER['HTTP_CLIENT_IP'])
    ? $_SERVER['HTTP_CLIENT_IP']
    : (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])
        ? $_SERVER['HTTP_X_FORWARDED_FOR']
        : $_SERVER['REMOTE_ADDR']);

$ip = explode(',', $ipAddress)[0];
$ip = trim($ip);
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
$site['root'] = $root;
$site['port'] = $port;
$recaptchaApi = $Config->api("recaptcha");
$site['recaptcha'] = (is_array($recaptchaApi) && isset($recaptchaApi["key"])) ? $recaptchaApi["key"] : "";
$site['path'] = $path;
$site['name'] = $sitename;
$site['ip'] = $ip;
$site['keywords'] = $sitekeywords;
$site['author'] = $siteauthor;
$site['url'] = $siteurl;
$site['description'] = $sitedescription;
$site['link_steam'] = $link_steam;
$site['link_twitter'] = $link_twitter;
$site['link_facebook'] = $link_facebook;
$site['link_telegram'] = $link_telegram;
$site['link_discord'] = $link_discord;
$site['link_instagram'] = $link_instagram;

$site['ranks_name'] = $ranks_name;
$site['permissions'] = array(
    'banip' => $banip_excluded,
    'ban' => $ban_excluded,
    'maintenance' => $maintenance_excluded,
    'bonus' => $bonus_allowed
);

// White-label runtime settings (optional)
$wlDefaults = array(
	"brand_logo" => $site['root']."template/img/logogg.png",
	"brand_logo_min" => $site['root']."template/img/logo.png",
	"brand_name" => $site['name'],
	"theme_main" => "#3BC117",
	"theme_bg_body" => "#17181a",
	"theme_bg_dark" => "#1c1e22",
	"theme_bg_light" => "#24262b",
	"theme_text" => "#ffffff",
	"deposits_enabled" => "1",
	"withdraws_enabled" => "1",
	"slots_enabled" => "1",
	"sportsbook_enabled" => "1",
	"home_slider_items" => json_encode(array(
		array("image" => $site['root']."template/img/home/bigbanner.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => ""),
		array("image" => $site['root']."template/img/home/bigbanner2.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => ""),
		array("image" => $site['root']."template/img/home/bigbanner3.png", "title" => "", "subtitle" => "", "ctaLabel" => "", "ctaLink" => "")
	), JSON_UNESCAPED_SLASHES),
	"home_section_slots_image" => $site['root']."template/img/home/Slots.png",
	"home_section_sportsbook_image" => $site['root']."template/img/home/Live.png",
	"home_section_casino_crash_image" => $site['root']."template/img/home/Crash.png",
	"home_section_casino_dice_image" => $site['root']."template/img/home/Dice.png",
	"home_section_casino_plinko_image" => $site['root']."template/img/home/Plinko.png",
	"home_section_casino_tower_image" => $site['root']."template/img/home/Towers.png",
	"home_section_casino_mines_image" => $site['root']."template/img/home/Mines.png",
	"home_section_casino_roulette_image" => $site['root']."template/img/home/Roulette.png"
);

$wlSettings = $wlDefaults;
if(cfg_table_exists("white_label_settings")) {
	try {
		$DataBase->Query("SELECT `setting_key`, `setting_value` FROM `white_label_settings`");
		$DataBase->Execute();
		foreach($DataBase->ResultSet() as $row) {
			$k = strval($row["setting_key"] ?? "");
			if($k === "") continue;
			$wlSettings[$k] = strval($row["setting_value"] ?? "");
		}
	} catch (Exception $e) {}
}

$site['brand_logo'] = $wlSettings['brand_logo'];
$site['brand_logo_min'] = $wlSettings['brand_logo_min'];
$site['brand_name'] = $wlSettings['brand_name'];
$site['theme'] = array(
	'main' => $wlSettings['theme_main'],
	'bg_body' => $wlSettings['theme_bg_body'],
	'bg_dark' => $wlSettings['theme_bg_dark'],
	'bg_light' => $wlSettings['theme_bg_light'],
	'text' => $wlSettings['theme_text']
);
$site['features'] = array(
	'deposits_enabled' => intval($wlSettings['deposits_enabled']) === 1,
	'withdraws_enabled' => intval($wlSettings['withdraws_enabled']) === 1,
	'slots_enabled' => intval($wlSettings['slots_enabled']) === 1,
	'sportsbook_enabled' => intval($wlSettings['sportsbook_enabled']) === 1
);
$site['home_media'] = array(
	'slider_items' => $wlSettings['home_slider_items'],
	'slots_image' => $wlSettings['home_section_slots_image'],
	'sportsbook_image' => $wlSettings['home_section_sportsbook_image'],
	'casino_crash_image' => $wlSettings['home_section_casino_crash_image'],
	'casino_dice_image' => $wlSettings['home_section_casino_dice_image'],
	'casino_plinko_image' => $wlSettings['home_section_casino_plinko_image'],
	'casino_tower_image' => $wlSettings['home_section_casino_tower_image'],
	'casino_mines_image' => $wlSettings['home_section_casino_mines_image'],
	'casino_roulette_image' => $wlSettings['home_section_casino_roulette_image']
);
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>


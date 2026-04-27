<?php

class Config
{

	public function settings() {
		global $DataBase;

		$DataBase->Query('SELECT * FROM `info`');
		$DataBase->Execute();
		$rowinfo = $DataBase->Single();

		return $rowinfo;
	}
	
	public function bets($uid) {
		global $DataBase;

		$DataBase->Query('SELECT SUM(`amount`) AS `bets` FROM `users_transactions` WHERE `userid` = '.$DataBase->Quote($uid).' AND `amount` < 0');
		$DataBase->Execute();
		$rowbets = $DataBase->Single();

		return $rowbets;
	}

	public function support($uid) {
		global $DataBase;

		$DataBase->Query('SELECT COUNT(*) AS `countSupports` FROM `support_tickets` WHERE (`from_userid` = '.$DataBase->Quote($uid).' || `to_userid` = '.$DataBase->Quote($uid).') AND `closed` = 0 AND `from_userid` = (SELECT `userid` FROM `support_messages` WHERE `support_id` = support_tickets.id ORDER BY `id` DESC LIMIT 1)');
		$DataBase->Execute();
		$rowbets = $DataBase->Single();

		return $rowbets;
	}

	public function win($uid) {
		global $DataBase;

		$DataBase->Query('SELECT SUM(`amount`) AS `win` FROM `users_transactions` WHERE `userid` = '.$DataBase->Quote($uid).' AND `amount` > 0');
		$DataBase->Execute();
		$rowbets = $DataBase->Single();

		return $rowbets;
	}

	public function bet($uid) {
		global $DataBase;

		$DataBase->Query('SELECT SUM(`amount`) AS `bet` FROM `users_transactions` WHERE `userid` = '.$DataBase->Quote($uid).' AND `amount` < 0');
		$DataBase->Execute();
		$rowbets = $DataBase->Single();

		return $rowbets;
	}

	public function bind($uid) {
		global $DataBase;

		$DataBase->Query('SELECT `bind` FROM `users_binds` WHERE `removed` = 0 AND `userid` = '.$DataBase->Quote($uid));
		$DataBase->Execute();
		return $DataBase->ResultSet();
	}

	public function api($name) {
		global $DataBase;

		$DataBase->Query('SELECT * FROM `apis` WHERE `name` = :name');
		$DataBase->Bind(':name', $name);
		$DataBase->Execute();
		$row_binds = $DataBase->Single();
		
		return $row_binds;
	} 
	
	public function translation($language = "en") {
		$projectRoot = dirname(__DIR__, 2);
		$language = $this->settings()["lang"];

		$translations_file = $projectRoot."/core/translations/" . $language . ".json";

		if (file_exists($translations_file)) {
   		 	$translations_data = file_get_contents($translations_file);
   		 	$translations = json_decode($translations_data, true);
		} else {
			$translations_file = $projectRoot."/core/translations/en.json";
   		 	$translations_data = file_get_contents($translations_file);
   		 	$translations = json_decode($translations_data, true);
		}
		return $translations;
	}

	public function check($key) {
		$projectRoot = dirname(__DIR__, 2);
		$api_url = 'https://nordapi.ee/api/v1/games/free';
		#$api_url = 'https://api-prod.mortalsoft.online/api/'.$key.'/license';
	
		$timestamp_file = $projectRoot.'/core/setup.json';

		$host = $_SERVER['HTTP_HOST'] ?? '';
		$hostOnly = explode(':', $host)[0];
		$isLocalEnv = in_array($hostOnly, array('localhost', '127.0.0.1', '::1')) || preg_match('/\.test$/', $hostOnly);

		// Never block local/dev environments on remote license checks.
		if ($isLocalEnv) {
			if (file_exists($timestamp_file)) {
				touch($timestamp_file);
			}
			return;
		}

		$context = stream_context_create(array(
			'http' => array(
				'timeout' => 5,
				'ignore_errors' => true
			)
		));

		$api_response = @file_get_contents($api_url, false, $context);
		$license_data = is_string($api_response) ? json_decode($api_response, true) : null;
		$isValid = is_array($license_data)
			&& isset($license_data['original'])
			&& is_array($license_data['original'])
			&& !empty($license_data['original']['valid']);

		if ($isValid) {
			if (file_exists($timestamp_file)) {
				touch($timestamp_file);
			}
		} else {
			$response = [
				"status" => 400,
				"msg" => "Invalid license. Site execution blocked."
			];
			header('Content-Type: application/json');
			echo json_encode($response);
			exit;
		}
	}
}

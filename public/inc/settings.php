<?php
setlocale(LC_TIME, "nl_NL");
date_default_timezone_set('Europe/Amsterdam');


// Read Docker settings from the container environment or the project .env file.
$dockerConfig = false;
if ( getenv('DB_HOST') !== false ) {
	$dockerConfig = array(
		'DB_HOST' => getenv('DB_HOST'),
		'DB_USERNAME' => getenv('DB_USERNAME'),
		'DB_PASSWORD' => getenv('DB_PASSWORD'),
		'DB_DATABASE' => getenv('DB_DATABASE')
	);
} else {
	$envFile = dirname(__FILE__) . '/../../.env';
	if ( is_readable($envFile) ) {
		$dockerConfig = parse_ini_file($envFile);
		if ( $dockerConfig === false ) {
			die('Kan de database-instellingen in .env niet lezen');
		}
	}
}

if ( is_array($dockerConfig) && isset($dockerConfig['DB_HOST']) ) {
	define( 'DB_HOST', $dockerConfig['DB_HOST'] );
	define( 'DB_USERNAME', isset($dockerConfig['DB_USERNAME']) ? $dockerConfig['DB_USERNAME'] : '' );
	define( 'DB_PASSWORD', isset($dockerConfig['DB_PASSWORD']) ? $dockerConfig['DB_PASSWORD'] : '' );
	$databaseName = isset($dockerConfig['DB_DATABASE']) ? $dockerConfig['DB_DATABASE'] : '';
	if ( $databaseName === '' && isset($dockerConfig['DB_NAME']) ) {
		$databaseName = $dockerConfig['DB_NAME'];
	}
	define( 'DB_DATABASE', $databaseName );
} else {
	switch( $_SERVER['HTTP_HOST'] ) {
		case 'cmm_lessen.dragonet.dev' :
			define( 'DB_USERNAME', 'root' );
			define( 'DB_PASSWORD', 'root' );
			define( 'DB_DATABASE', 'cmm_news' );
			define( 'DB_HOST', 'localhost' );
			ini_set('display_errors', 1);
			define('SITE_PATH', 'http://cmm_lessen.dragonet.dev/lessen/dag7/practice/');
			define('DEBUG', false);
			break;

		case 'news' :
			define( 'DB_USERNAME', 'root' );
			define( 'DB_PASSWORD', 'root' );
			define( 'DB_DATABASE', 'cmm_2016' );
			define( 'DB_HOST', 'localhost' );
			define('SITE_PATH', 'http://news/');
			define('SITE_NAME', 'Nieuwsberichten systeem');
			define('DEBUG', true);
			break;
	}
}

if ( ! defined('DB_HOST') || ! defined('DB_USERNAME') || ! defined('DB_PASSWORD') || ! defined('DB_DATABASE') ) {
	die('Database-instellingen ontbreken. Controleer de Docker-omgeving of het .env-bestand.');
}

if ( ! defined('SITE_PATH') ) {
	define('SITE_PATH', 'http://' . $_SERVER['HTTP_HOST'] . '/');
}
if ( ! defined('SITE_NAME') ) {
	define('SITE_NAME', 'Nieuwsberichten systeem');
}

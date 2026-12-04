<?php
/**
 * PHPUnit bootstrap file.
 *
 * @package VmfaAiOrganizer
 */

declare( strict_types=1 );

// Plugin source files exit early unless ABSPATH is defined.
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', sys_get_temp_dir() . '/wordpress/' );
}

// WordPress constants used by plugin source.
if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 86400 );
}
if ( ! defined( 'ARRAY_A' ) ) {
	define( 'ARRAY_A', 'ARRAY_A' );
}

// Composer autoloader.
require_once dirname( __DIR__ ) . '/vendor/autoload.php';

// Bootstrap Brain Monkey.
require_once __DIR__ . '/BrainMonkeyTestCase.php';

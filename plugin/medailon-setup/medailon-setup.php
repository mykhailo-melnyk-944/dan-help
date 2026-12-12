<?php
/**
 * Plugin Name: Medailon – instalace obsahu
 * Description: Jednorázově založí obsah webu Medailon: stránky, novinky, kategorie, menu, galerii, kontaktní formulář a anketu (Forminator), úvodní stránku a trvalé odkazy. Opakované spuštění nic nezdvojí. Obsah načítá ze složky content/.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: [Jméno Příjmení]
 * License: GPL-2.0-or-later
 * Text Domain: medailon-setup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MEDAILON_SETUP_SLOZKA', plugin_dir_path( __FILE__ ) );

require_once MEDAILON_SETUP_SLOZKA . 'includes/class-instalator.php';

register_activation_hook( __FILE__, array( 'Medailon_Instalator', 'pri_aktivaci' ) );

add_action( 'admin_init', array( 'Medailon_Instalator', 'pokracuj_v_administraci' ) );
add_action( 'admin_notices', array( 'Medailon_Instalator', 'oznameni' ) );
add_action( 'admin_post_medailon_setup', array( 'Medailon_Instalator', 'akce_z_administrace' ) );

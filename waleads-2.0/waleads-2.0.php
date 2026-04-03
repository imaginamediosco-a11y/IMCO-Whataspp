<?php
/**
 * Plugin Name:       Waleads 2.1
 * Author:            Digital Marketing
 * Version:           2.2.1
 * Description:       Solución completa para la captación de leads y comunicación vía WhatsApp en WordPress.
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       waleads-2-1
 */

if ( ! defined( 'WPINC' ) ) { die; }

define( 'WALEADS_VERSION', '2.2.1' );
define( 'WALEADS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WALEADS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

function run_waleads_2_0() {
	require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-main.php';
	Waleads_Main::get_instance();
}
add_action( 'plugins_loaded', 'run_waleads_2_0' );

function waleads_activate_plugin() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'waleads_leads';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        submitted_at datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        name varchar(255) DEFAULT '' NOT NULL,
        city varchar(255) DEFAULT '' NOT NULL,
        email varchar(255) DEFAULT '' NOT NULL,
        phone varchar(50) DEFAULT '' NOT NULL,
        message text NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}
register_activation_hook( __FILE__, 'waleads_activate_plugin' );
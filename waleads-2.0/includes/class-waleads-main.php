<?php
/**
 * Clase principal del plugin Waleads 2.0
 * Se encarga de cargar todas las dependencias y registrar los hooks.
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

class Waleads_Main {

	private static $instance;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		$this->load_dependencies();
		$this->add_admin_hooks();
		new Waleads_Frontend_Button();
        new Waleads_Ajax_Handler();
	}
	
	private function load_dependencies() {
		require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-admin-panel.php';
		require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-assets.php';
		require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-settings-api.php';
		require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-frontend-button.php';
        require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-ajax-handler.php';
        require_once WALEADS_PLUGIN_DIR . 'includes/class-waleads-api-integrations.php';
        require_once WALEADS_PLUGIN_DIR . 'admin/class-waleads-leads-list-table.php';
	}

	private function add_admin_hooks() {
		$admin_panel  = new Waleads_Admin_Panel();
		$assets       = new Waleads_Assets();
		$settings_api = new Waleads_Settings_API();
		
		add_action( 'admin_menu', array( $admin_panel, 'add_plugin_menu' ) );
	}
}
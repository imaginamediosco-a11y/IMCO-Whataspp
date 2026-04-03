<?php
/**
 * Gestiona la carga de scripts y estilos (CSS & JS).
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

class Waleads_Assets {

	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'load_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'load_public_assets' ) );
	}

	/**
	 * Carga los CSS y JS para el panel de administración.
	 */
	public function load_admin_assets( $hook ) {
		// Solo carga nuestros estilos y scripts en las páginas de nuestro plugin.
		if ( strpos($hook, 'waleads-2-0') === false ) {
			return;
		}

		// Cargar el archivo de estilos CSS del admin
		wp_enqueue_style(
			'waleads-admin-styles',
			WALEADS_PLUGIN_URL . 'admin/css/admin-styles.css',
			array(),
			WALEADS_VERSION
		);

        // Esta función es necesaria para que el cargador de medios funcione.
        wp_enqueue_media();

        // Añadimos 'wp-mediaelement' como una dependencia para el cargador de imágenes.
		wp_enqueue_script(
			'waleads-admin-main-js',
			WALEADS_PLUGIN_URL . 'admin/js/admin-main.js',
			array( 'jquery', 'wp-color-picker', 'wp-mediaelement' ),
			WALEADS_VERSION,
			true
		);
	}

	/**
	 * Carga los CSS y JS para el frontend del sitio.
	 */
	public function load_public_assets() {
		$general_settings = get_option('waleads_general_settings');
		if ( empty( $general_settings['enable_plugin'] ) ) { return; }
		
		wp_enqueue_style( 'dashicons' );

		wp_enqueue_script(
			'waleads-frontend-js',
			WALEADS_PLUGIN_URL . 'public/js/frontend-main.js',
			array( 'jquery' ),
			WALEADS_VERSION,
			true
		);
        
        $design_settings = get_option('waleads_design_settings');
        $integrations_settings = get_option('waleads_integrations_settings');

        $localized_data = [
            'ajax_url'  => admin_url( 'admin-ajax.php' ),
            'nonce'     => wp_create_nonce( 'waleads_form_nonce' ),
            'delay'     => ( isset($design_settings['delay_seconds']) ? (float)$design_settings['delay_seconds'] : 1 ) * 1000,
            'gtm_enabled' => ! empty( $integrations_settings['enable_gtm'] ),
            'gtm_click_event_name' => ! empty( $integrations_settings['gtm_click_event'] ) ? $integrations_settings['gtm_click_event'] : 'waleads_click',
            'gtm_lead_event_name' => ! empty( $integrations_settings['gtm_lead_event'] ) ? $integrations_settings['gtm_lead_event'] : 'waleads_lead_generated',
            'cta_enabled' => ! empty( $design_settings['enable_cta_bubble']),
        ];

        wp_localize_script( 'waleads-frontend-js', 'waleads_frontend_data', $localized_data );
	}
}
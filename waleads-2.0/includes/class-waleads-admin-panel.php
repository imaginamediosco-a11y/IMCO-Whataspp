<?php
/**
 * Gestiona el panel de administración, las pestañas y la página principal.
 * También manejará acciones como la exportación de datos.
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

class Waleads_Admin_Panel {

    public function __construct() {
        // Enganchamos la lógica de exportación al inicio de la carga del panel de admin
        add_action('admin_init', array($this, 'handle_export_action'));
    }

	/**
	 * Añade la página del plugin al menú de administración de WordPress.
	 */
	public function add_plugin_menu() {
		add_menu_page(
			'Ajustes de Waleads 2.0',
			'Waleads 2.0',
			'manage_options',
			'waleads-2-0',
			array( $this, 'create_admin_page' ),
			'dashicons-whatsapp',
			75
		);
	}

	/**
	 * Crea el contenido HTML de la página de administración con la estructura de pestañas.
	 */
	public function create_admin_page() {
		$tabs = array(
			'general'       => 'Ajustes Generales',
            'canales'       => 'Canales de Contacto', // <-- MOVIMOS ESTA LÍNEA AQUÍ
			'diseno'        => 'Diseño y Comportamiento',
			'formulario'    => 'Formulario de Leads',
			'gestion'       => 'Gestión y Notificaciones',
            'integraciones' => 'Integraciones y Analytics'
		);

		// Obtiene la pestaña activa de la URL, o establece 'general' por defecto.
		$active_tab = isset( $_GET['tab'] ) && array_key_exists( $_GET['tab'], $tabs ) ? $_GET['tab'] : 'general';

		?>
		<div class="wrap waleads-settings-wrap">
			<h1><span class="dashicons-before dashicons-whatsapp" style="font-size: 1.2em;"></span> Waleads 2.0</h1>

			<h2 class="nav-tab-wrapper">
				<?php
				foreach ( $tabs as $tab_slug => $tab_title ) {
					$class = ( $tab_slug == $active_tab ) ? 'nav-tab-active' : '';
					echo '<a href="?page=waleads-2-0&tab=' . esc_attr( $tab_slug ) . '" class="nav-tab ' . esc_attr( $class ) . '">' . esc_html( $tab_title ) . '</a>';
				}
				?>
			</h2>

			<div class="tab-content">
				<form method="post" action="options.php">
					<?php
						// Lógica para mostrar los campos de la pestaña correcta
						switch ($active_tab) {
							case 'general':
								settings_fields('waleads_general_options_group');
								do_settings_sections('waleads_general_options_group');
								break;
							case 'canales':
								settings_fields('waleads_channels_options_group');
								do_settings_sections('waleads_channels_options_group');
								break;
							case 'diseno':
								settings_fields('waleads_design_options_group');
								do_settings_sections('waleads_design_options_group');
								break;
							case 'formulario':
								settings_fields('waleads_form_options_group');
								do_settings_sections('waleads_form_options_group');
								break;
							case 'gestion':
								// La pestaña de gestión tiene su propio formulario para la tabla
								include_once WALEADS_PLUGIN_DIR . 'admin/views/view-tab-gestion.php';
								break;
							case 'integraciones':
								settings_fields('waleads_integrations_options_group');
								do_settings_sections('waleads_integrations_options_group');
								break;
						}

						// No mostrar el botón de guardar en la pestaña de gestión
						if ('gestion' !== $active_tab) {
							submit_button('Guardar Cambios');
						}
					?>
				</form>
			</div>
		</div>
		<?php
	}
    
    /**
     * Revisa si se ha solicitado una exportación y la procesa.
     */
    public function handle_export_action() {
        if ( isset($_GET['action']) && $_GET['action'] == 'export_leads' ) {
            if ( ! isset($_GET['_wpnonce']) || ! wp_verify_nonce($_GET['_wpnonce'], 'waleads_export_nonce') ) {
                wp_die('Error de seguridad.');
            }
            if ( ! current_user_can('manage_options') ) {
                wp_die('No tienes permisos para realizar esta acción.');
            }

            global $wpdb;
            $table_name = $wpdb->prefix . 'waleads_leads';
            $leads = $wpdb->get_results("SELECT id, submitted_at, name, city, email, phone, message FROM $table_name ORDER BY submitted_at DESC", ARRAY_A);

            $filename = 'waleads-leads-' . date('Y-m-d') . '.csv';

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');

            $output = fopen('php://output', 'w');
            fputcsv($output, array('ID', 'Fecha de Envío', 'Nombre', 'Ciudad', 'Correo Electrónico', 'Celular', 'Mensaje'));

            if ( ! empty($leads) ) {
                foreach ($leads as $lead) {
                    fputcsv($output, $lead);
                }
            }
            
            fclose($output);
            exit;
        }
    }
}
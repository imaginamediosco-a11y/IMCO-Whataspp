<?php
/**
 * Clase para renderizar la tabla de leads en el panel de administración.
 * Extiende la clase WP_List_Table de WordPress.
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Nos aseguramos de que la clase base de WordPress esté disponible
if ( ! class_exists( 'WP_List_Table' ) ) {
    require_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );
}

class Waleads_Leads_List_Table extends WP_List_Table {

    /**
     * Constructor. Configura los nombres singular y plural para la tabla.
     */
    public function __construct() {
        parent::__construct([
            'singular' => 'Lead',
            'plural'   => 'Leads',
            'ajax'     => false // No usaremos AJAX para la paginación de esta tabla
        ]);
    }

    /**
     * Define las columnas de la tabla.
     * @return array Un array asociativo de columnas.
     */
    public function get_columns() {
        return [
            'cb'           => '<input type="checkbox" />',
            'name'         => 'Nombre',
            'email'        => 'Correo Electrónico',
            'phone'        => 'Celular',
            'submitted_at' => 'Fecha de Envío'
        ];
    }

    /**
     * Define las columnas que pueden ser ordenadas por el usuario.
     * @return array
     */
    public function get_sortable_columns() {
        return [
            'name'         => ['name', false],
            'email'        => ['email', false],
            'submitted_at' => ['submitted_at', true] // true para que el orden inicial sea descendente
        ];
    }

    /**
     * Define las acciones en lote (bulk actions) disponibles.
     * @return array
     */
    public function get_bulk_actions() {
        return ['bulk-delete' => 'Eliminar'];
    }

    /**
     * Procesa las acciones (borrado individual y en lote).
     */
    public function process_actions() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'waleads_leads';

        // Procesar borrado individual
        if ( 'delete' === $this->current_action() && isset($_GET['lead_id']) && isset($_GET['_wpnonce']) ) {
            if ( wp_verify_nonce($_GET['_wpnonce'], 'waleads_delete_lead_' . $_GET['lead_id']) ) {
                $wpdb->delete($table_name, ['id' => absint($_GET['lead_id'])]);
            }
        }

        // Procesar borrado en lote
        if ( 'bulk-delete' === $this->current_action() && isset($_POST['lead']) && isset($_POST['_wpnonce']) ) {
            if ( wp_verify_nonce($_POST['_wpnonce'], 'bulk-' . $this->_args['plural']) ) {
                $delete_ids = array_map('absint', $_POST['lead']);
                foreach ($delete_ids as $id) {
                    $wpdb->delete($table_name, ['id' => $id]);
                }
            }
        }
    }

    /**
     * Prepara los items para mostrar. Busca en la BD, pagina, ordena, etc.
     */
    public function prepare_items() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'waleads_leads';
        $per_page = 20;

        $this->_column_headers = [$this->get_columns(), [], $this->get_sortable_columns()];
        
        // Procesar acciones ANTES de obtener los datos para que la tabla se actualice
        $this->process_actions();

        // Lógica de ordenación
        $orderby = isset($_GET['orderby']) && array_key_exists($_GET['orderby'], $this->get_sortable_columns()) ? sanitize_key($_GET['orderby']) : 'submitted_at';
        $order = isset($_GET['order']) && in_array(strtolower($_GET['order']), ['asc', 'desc']) ? strtolower($_GET['order']) : 'desc';

        // Lógica de paginación
        $current_page = $this->get_pagenum();
        $total_items = (int) $wpdb->get_var("SELECT COUNT(id) FROM $table_name");

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $per_page
        ]);
        
        $offset = ( $current_page - 1 ) * $per_page;
        $query = "SELECT * FROM $table_name ORDER BY $orderby $order LIMIT %d OFFSET %d";
        $this->items = $wpdb->get_results( $wpdb->prepare( $query, $per_page, $offset ), ARRAY_A );
    }

    /**
     * Define cómo se muestra el contenido de cada celda por defecto.
     */
    public function column_default( $item, $column_name ) {
        return isset($item[$column_name]) ? esc_html($item[$column_name]) : '';
    }

    /**
     * Define cómo se muestra la celda del checkbox para acciones en lote.
     */
    public function column_cb( $item ) {
        return sprintf('<input type="checkbox" name="lead[]" value="%s" />', $item['id']);
    }

    /**
     * Añade el enlace de "Eliminar" a la columna del nombre.
     */
    public function column_name( $item ) {
        $delete_nonce = wp_create_nonce('waleads_delete_lead_' . $item['id']);
        $page = esc_attr($_REQUEST['page']);
        $delete_url = sprintf('?page=%s&tab=gestion&action=%s&lead_id=%s&_wpnonce=%s', $page, 'delete', absint($item['id']), $delete_nonce);
        
        $actions = [
            'delete' => sprintf('<a href="%s" class="waleads-delete-link" style="color:#a00;">Eliminar</a>', $delete_url)
        ];

        return sprintf('%1$s %2$s', esc_html($item['name']), $this->row_actions($actions));
    }
}
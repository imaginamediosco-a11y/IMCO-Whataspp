<?php
/**
 * Contenido de la pestaña "Gestión y Notificaciones".
 * Muestra los ajustes y la tabla de leads capturados.
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<form method="post" action="options.php">
    <?php
        // Mostramos solo el grupo de ajustes de "Gestión"
        settings_fields( 'waleads_management_options_group' );
        do_settings_sections( 'waleads_management_options_group' );
        submit_button( 'Guardar Ajustes' );
    ?>
</form>

<hr/>

<div class="wrap">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 1em;">
        <h2 style="margin: 0;"><span class="dashicons dashicons-database"></span> Leads Capturados</h2>
        <?php
            // Creamos el enlace de exportación con un nonce de seguridad
            $export_nonce = wp_create_nonce('waleads_export_nonce');
            $export_url = add_query_arg([
                'action' => 'export_leads',
                '_wpnonce' => $export_nonce
            ]);
        ?>
        <a href="<?php echo esc_url($export_url); ?>" class="button button-secondary">Exportar Leads a CSV</a>
    </div>

    <p>Aquí puedes ver todos los leads que han sido capturados a través del formulario de contacto.</p>
    
    <form id="leads-filter" method="post">
        <input type="hidden" name="page" value="<?php echo esc_attr( $_REQUEST['page'] ) ?>" />
        <input type="hidden" name="tab" value="<?php echo esc_attr( $_REQUEST['tab'] ) ?>" />
        <?php
            // Preparamos y mostramos la tabla de leads
            $list_table = new Waleads_Leads_List_Table();
            $list_table->prepare_items();
            $list_table->display();
        ?>
    </form>
</div>
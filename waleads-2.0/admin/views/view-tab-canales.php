<?php
/**
 * Vista para la pestaña "Canales de Contacto".
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<form method="post" action="options.php">
    <?php
        // Llama al grupo de ajustes que creamos para esta pestaña.
        settings_fields( 'waleads_channels_options_group' );
        do_settings_sections( 'waleads_channels_options_group' );

        // Dibuja el botón de "Guardar Cambios"
        submit_button( 'Guardar Cambios' );
    ?>
</form>
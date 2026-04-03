<?php
/**
 * Contenido de la pestaña "Integraciones y Analytics".
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<form method="post" action="options.php">
	<?php
        // Mostramos solo el grupo de ajustes de "Integraciones"
		settings_fields( 'waleads_integrations_options_group' );
		do_settings_sections( 'waleads_integrations_options_group' );
		submit_button( 'Guardar Ajustes' );
	?>
</form>
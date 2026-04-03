<?php
/**
 * Contenido de la pestaña "Formulario de Captura de Leads".
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<form method="post" action="options.php">
	<?php
		// Renderiza los campos de seguridad para el grupo del formulario.
		settings_fields( 'waleads_form_options_group' );

		// Renderiza todas las secciones y campos del grupo del formulario.
		do_settings_sections( 'waleads_form_options_group' );

		// Renderiza el botón de guardado.
		submit_button();
	?>
</form>
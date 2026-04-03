<?php
/**
 * Contenido de la pestaña "Diseño y Comportamiento".
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<form method="post" action="options.php">
	<?php
		// Renderiza los campos de seguridad para el grupo de diseño.
		settings_fields( 'waleads_design_options_group' );

		// Renderiza todas las secciones y campos del grupo de diseño.
		do_settings_sections( 'waleads_design_options_group' );

		// Renderiza el botón de guardado.
		submit_button();
	?>
</form>
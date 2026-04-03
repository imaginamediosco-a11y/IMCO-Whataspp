<?php
/**
 * Contenido de la pestaña "Ajustes Generales".
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<form method="post" action="options.php">
	<?php
		// Renderiza los campos de seguridad (nonces, etc.) para nuestro grupo de opciones.
		settings_fields( 'waleads_general_options_group' );

		// Renderiza todas las secciones y campos que hemos añadido a nuestro grupo.
		do_settings_sections( 'waleads_general_options_group' );

		// Renderiza el botón de guardado estándar de WordPress.
		submit_button();
	?>
</form>
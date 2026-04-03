<?php
/**
 * Gestiona el registro de todos los ajustes del plugin usando la Settings API de WordPress.
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

class Waleads_Settings_API {

	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public function register_settings() {
		register_setting('waleads_general_options_group', 'waleads_general_settings', array( $this, 'sanitize_general_settings' ));
		$this->register_general_fields();

        register_setting('waleads_channels_options_group', 'waleads_channels_settings', array( $this, 'sanitize_channels_settings' ));
        $this->register_channels_fields();

		register_setting('waleads_design_options_group', 'waleads_design_settings', array( $this, 'sanitize_design_settings' ));
		$this->register_design_fields();

		register_setting('waleads_form_options_group', 'waleads_form_settings', array( $this, 'sanitize_form_settings' ));
        $this->register_form_fields();

		register_setting('waleads_management_options_group', 'waleads_management_settings', array( $this, 'sanitize_management_settings' ));
        $this->register_management_fields();

        register_setting('waleads_integrations_options_group', 'waleads_integrations_settings', array( $this, 'sanitize_integrations_settings' ));
        $this->register_integrations_fields();
	}
    
	private function register_general_fields() {
		add_settings_section('waleads_general_section', 'Ajustes Principales', null, 'waleads_general_options_group');
		add_settings_field('enable_plugin', 'Activar Plugin', array( $this, 'render_field_html' ), 'waleads_general_options_group', 'waleads_general_section', ['type' => 'checkbox', 'id' => 'enable_plugin', 'option_name' => 'waleads_general_settings', 'description' => 'Activa o desactiva por completo el widget de Waleads en todo el sitio.']);
	}

    private function register_channels_fields() {
		add_settings_section('waleads_channels_whatsapp_section', 'Canal de WhatsApp', null, 'waleads_channels_options_group');
		add_settings_field('contact_mode', 'Modo de Contacto de WhatsApp', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_channels_whatsapp_section', ['type' => 'radio', 'id' => 'contact_mode', 'option_name' => 'waleads_channels_settings', 'options' => ['single_agent' => 'Agente Único', 'multi_agent' => 'Múltiples Agentes'], 'default' => 'single_agent']);
        add_settings_field('multi_agent_display_mode', 'Presentación (Múltiples Agentes)', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_channels_whatsapp_section', ['type' => 'radio', 'id' => 'multi_agent_display_mode', 'option_name' => 'waleads_channels_settings', 'options' => ['random' => 'Asignación Aleatoria', 'list' => 'Mostrar Listado al Usuario'], 'default' => 'random', 'wrapper_id' => 'multi_agent_display_mode_wrapper']);
		add_settings_field('default_message', 'Mensaje Predeterminado de WhatsApp', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_channels_whatsapp_section', ['type' => 'textarea', 'id' => 'default_message', 'option_name' => 'waleads_channels_settings', 'placeholder' => 'Hola, me gustaría obtener más información.']);
		
		add_settings_section('waleads_single_agent_section', 'Configuración de Agente Único (WhatsApp)', null, 'waleads_channels_options_group');
		add_settings_field('agent_name', 'Nombre del Agente', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_single_agent_section', ['type' => 'text', 'id' => 'agent_name', 'option_name' => 'waleads_channels_settings', 'placeholder' => 'Ej: Soporte de Ventas' ]);
		add_settings_field('agent_number', 'Número de WhatsApp', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_single_agent_section', ['type' => 'text', 'id' => 'agent_number', 'option_name' => 'waleads_channels_settings', 'placeholder' => 'Ej: 573001234567', 'description' => 'Incluye el código de país sin el símbolo "+".']);
        
		add_settings_section('waleads_multi_agent_section', 'Gestión de Múltiples Agentes (WhatsApp)', null, 'waleads_channels_options_group');
        add_settings_field('agents', 'Agentes', array( $this, 'render_agents_repeater' ), 'waleads_channels_options_group', 'waleads_multi_agent_section');

        add_settings_section('waleads_channels_call_section', 'Canal de Llamada Telefónica', function() { echo '<hr style="margin-top: 20px;">'; }, 'waleads_channels_options_group');
        add_settings_field('enable_call_button', 'Activar Botón de Llamada', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_channels_call_section', ['type' => 'checkbox', 'id' => 'enable_call_button', 'option_name' => 'waleads_channels_settings', 'description' => 'Añade un botón de llamada como opción secundaria.']);
        add_settings_field('call_button_number', 'Número de Teléfono para Llamada', array( $this, 'render_field_html' ), 'waleads_channels_options_group', 'waleads_channels_call_section', ['type' => 'text', 'id' => 'call_button_number', 'option_name' => 'waleads_channels_settings', 'placeholder' => 'Ej: +573001234567', 'description' => 'El número que se marcará. Incluye el indicativo de país.']);
    }
	
	private function register_design_fields() {
		add_settings_section('waleads_design_appearance_section', 'Apariencia de los Botones', array( $this, 'render_appearance_section' ), 'waleads_design_options_group');
        
		add_settings_section('waleads_design_position_section', 'Posicionamiento y Visibilidad del Widget', null, 'waleads_design_options_group');
		add_settings_field('position_x', 'Posición Horizontal (Eje X)', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_position_section', ['type' => 'number', 'id' => 'position_x', 'option_name' => 'waleads_design_settings', 'default' => '20', 'description' => 'Distancia desde la derecha en píxeles (px).']);
		add_settings_field('position_y', 'Posición Vertical (Eje Y)', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_position_section', ['type' => 'number', 'id' => 'position_y', 'option_name' => 'waleads_design_settings', 'default' => '20', 'description' => 'Distancia desde abajo en píxeles (px).']);
        add_settings_field('delay_seconds', 'Retraso de Aparición (segundos)', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_position_section', ['type' => 'number', 'id' => 'delay_seconds', 'option_name' => 'waleads_design_settings', 'default' => '1', 'step' => '0.1', 'description' => 'Segundos a esperar antes de que el botón aparezca. Admite decimales.']);
		add_settings_field('entry_animation', 'Animación de Entrada', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_position_section', ['type' => 'select', 'id' => 'entry_animation', 'option_name' => 'waleads_design_settings', 'options' => ['none' => 'Ninguna', 'fade' => 'Desvanecer', 'slide' => 'Deslizar', 'zoom' => 'Zoom']]);
		add_settings_field('show_on_devices', 'Mostrar en Dispositivos', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_position_section', ['type' => 'multicheckbox', 'id' => 'show_on_devices', 'option_name' => 'waleads_design_settings', 'options' => ['desktop' => 'Escritorio', 'mobile' => 'Móvil'], 'default' => ['desktop', 'mobile']]);
	
        add_settings_section('waleads_design_cta_bubble_section', 'Burbuja de Llamada a la Acción (CTA)', function() { echo '<p>Muestra un pequeño mensaje sobre el botón para captar la atención.</p>'; }, 'waleads_design_options_group');
        add_settings_field('enable_cta_bubble', 'Activar Burbuja CTA', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_cta_bubble_section', ['type' => 'checkbox', 'id' => 'enable_cta_bubble', 'option_name' => 'waleads_design_settings']);
        add_settings_field('cta_bubble_text', 'Texto de la Burbuja', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_cta_bubble_section', ['type' => 'text', 'id' => 'cta_bubble_text', 'option_name' => 'waleads_design_settings', 'default' => '¿Necesitas ayuda?']);
        add_settings_field('cta_bubble_bg_color', 'Color de Fondo de la Burbuja', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_cta_bubble_section', ['type' => 'color', 'id' => 'cta_bubble_bg_color', 'option_name' => 'waleads_design_settings', 'default' => '#3d4a54']);
        add_settings_field('cta_bubble_text_color', 'Color del Texto de la Burbuja', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_cta_bubble_section', ['type' => 'color', 'id' => 'cta_bubble_text_color', 'option_name' => 'waleads_design_settings', 'default' => '#ffffff']);
        add_settings_field('cta_entry_animation', 'Animación de Entrada (CTA)', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_cta_bubble_section', ['type' => 'select', 'id' => 'cta_entry_animation', 'option_name' => 'waleads_design_settings', 'options' => ['none' => 'Ninguna', 'fade' => 'Desvanecer', 'slide-up' => 'Deslizar hacia arriba']]);
        
        add_settings_section('waleads_design_schedule_section', 'Horarios de Atención', function() { echo '<p>Define los días y horas en los que el botón estará visible. Si se desactiva, será visible siempre (24/7). <br><strong>Importante:</strong> El horario se basa en la zona horaria configurada en <a href="'.admin_url('options-general.php').'">Ajustes > Generales</a>.</p>'; }, 'waleads_design_options_group');
        add_settings_field('enable_schedule', 'Activar Horarios de Atención', array( $this, 'render_field_html' ), 'waleads_design_options_group', 'waleads_design_schedule_section', ['type' => 'checkbox', 'id' => 'enable_schedule', 'option_name' => 'waleads_design_settings']);
        add_settings_field('schedule_table', 'Configurar Horario Semanal', array( $this, 'render_schedule_manager' ), 'waleads_design_options_group', 'waleads_design_schedule_section');
    }

    private function register_form_fields() {
        add_settings_section('waleads_form_activation_section', 'Activación del Formulario', null, 'waleads_form_options_group');
        add_settings_field('enable_lead_form', 'Activar Formulario de Captura', array( $this, 'render_field_html' ), 'waleads_form_options_group', 'waleads_form_activation_section', ['type' => 'checkbox', 'id' => 'enable_lead_form', 'option_name' => 'waleads_form_settings', 'description' => 'Si se activa, se mostrará un formulario emergente antes de redirigir a WhatsApp.']);
		add_settings_section('waleads_form_fields_section', 'Campos del Formulario', null, 'waleads_form_options_group');
        add_settings_field('form_fields', 'Gestionar Campos', array( $this, 'render_form_fields_manager' ), 'waleads_form_options_group', 'waleads_form_fields_section');
        add_settings_section('waleads_form_style_section', 'Estilo del Formulario', null, 'waleads_form_options_group');
        add_settings_field('form_label_color', 'Color de Etiquetas', array( $this, 'render_field_html' ), 'waleads_form_options_group', 'waleads_form_style_section', ['type' => 'color', 'id' => 'form_label_color', 'option_name' => 'waleads_form_settings', 'default' => '#1d2327', 'description' => 'Color para los títulos de los campos (Nombre, Email, etc.).']);
        add_settings_section('waleads_form_questions_section', 'Preguntas Preseleccionadas', null, 'waleads_form_options_group');
        add_settings_field('enable_questions', 'Activar Preguntas', array( $this, 'render_field_html' ), 'waleads_form_options_group', 'waleads_form_questions_section', ['type' => 'checkbox', 'id' => 'enable_questions', 'option_name' => 'waleads_form_settings', 'description' => 'Muestra una lista desplegable con preguntas comunes para el usuario.']);
        add_settings_field('questions_label', 'Título del Menú de Preguntas', array( $this, 'render_field_html' ), 'waleads_form_options_group', 'waleads_form_questions_section', ['type' => 'text', 'id' => 'questions_label', 'option_name' => 'waleads_form_settings', 'default' => '¿En qué podemos ayudarte?']);
        add_settings_field('questions_list', 'Lista de Preguntas', array( $this, 'render_questions_repeater' ), 'waleads_form_options_group', 'waleads_form_questions_section');
    }

	private function register_management_fields() {
        add_settings_section('waleads_notification_section', 'Ajustes de Notificaciones por Correo', function() { echo '<p>Configura los correos electrónicos que se envían cuando se recibe un nuevo lead.</p>'; }, 'waleads_management_options_group');
        add_settings_field('enable_notifications', 'Activar Notificaciones por Correo', array( $this, 'render_field_html' ), 'waleads_management_options_group', 'waleads_notification_section', ['type' => 'checkbox', 'id' => 'enable_notifications', 'option_name' => 'waleads_management_settings', 'description' => 'Enviar un correo electrónico por cada nuevo lead capturado.']);
        add_settings_field('notification_logo', 'Logo para Notificaciones', array( $this, 'render_field_html' ), 'waleads_management_options_group', 'waleads_notification_section', ['type' => 'image_uploader', 'id' => 'notification_logo', 'option_name' => 'waleads_management_settings', 'description' => 'Sube un logo para que aparezca en la cabecera de los correos.']);
        add_settings_field('recipient_email', 'Correos de Destinatarios', array( $this, 'render_field_html' ), 'waleads_management_options_group', 'waleads_notification_section', ['type' => 'textarea', 'id' => 'recipient_email', 'option_name' => 'waleads_management_settings', 'placeholder' => 'correo1@ejemplo.com, correo2@ejemplo.com', 'description' => 'Ingresa uno o más correos electrónicos separados por comas.']);
        add_settings_field('notification_country_code', 'Prefijo de País por Defecto', array( $this, 'render_field_html' ), 'waleads_management_options_group', 'waleads_notification_section', ['type' => 'text', 'id' => 'notification_country_code', 'option_name' => 'waleads_management_settings', 'placeholder' => '57', 'description' => 'Para enlaces de WhatsApp en el correo. Ingresa solo números, sin el "+".']);
        add_settings_field('email_subject', 'Asunto del Correo', array( $this, 'render_field_html' ), 'waleads_management_options_group', 'waleads_notification_section', ['type' => 'text', 'id' => 'email_subject', 'option_name' => 'waleads_management_settings', 'default' => 'Nuevo Lead Recibido desde tu Sitio Web']);
    }

    private function register_integrations_fields() {
        add_settings_section('waleads_gtm_section', 'Integración con Google Tag Manager', function() { echo '<p>Envía eventos al dataLayer para medir conversiones con GTM.</p>'; }, 'waleads_integrations_options_group');
        add_settings_field('enable_gtm', 'Activar Integración con GTM', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_gtm_section', ['type' => 'checkbox', 'id' => 'enable_gtm', 'option_name' => 'waleads_integrations_settings', 'description' => 'Habilita el envío de eventos al dataLayer.']);
        add_settings_field('gtm_click_event', 'Nombre del Evento de Clic', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_gtm_section', ['type' => 'text', 'id' => 'gtm_click_event', 'option_name' => 'waleads_integrations_settings', 'default' => 'waleads_click']);
        add_settings_field('gtm_lead_event', 'Nombre del Evento de Lead', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_gtm_section', ['type' => 'text', 'id' => 'gtm_lead_event', 'option_name' => 'waleads_integrations_settings', 'default' => 'waleads_lead_generated']);
        add_settings_section('waleads_integrations_provider_section', 'Proveedor de Email Marketing', function() { echo '<hr><p>Envía automáticamente los datos de tus leads a tu plataforma de email marketing preferida.</p>'; }, 'waleads_integrations_options_group');
        add_settings_field('provider', 'Seleccionar Proveedor', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_integrations_provider_section', ['type' => 'select', 'id' => 'provider', 'option_name' => 'waleads_integrations_settings', 'options' => ['none' => 'Ninguno', 'mailchimp' => 'Mailchimp', 'brevo' => 'Brevo (Sendinblue)']]);
        add_settings_section('waleads_integrations_mailchimp_section', 'Ajustes de Mailchimp', null, 'waleads_integrations_options_group');
        add_settings_field('mc_api_key', 'Clave de API (API Key)', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_integrations_mailchimp_section', ['type' => 'text', 'id' => 'mc_api_key', 'option_name' => 'waleads_integrations_settings', 'placeholder' => 'Tu clave de API de Mailchimp']);
        add_settings_field('mc_server_prefix', 'Prefijo del Servidor', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_integrations_mailchimp_section', ['type' => 'text', 'id' => 'mc_server_prefix', 'option_name' => 'waleads_integrations_settings', 'placeholder' => 'Ej: us19', 'description' => 'Lo encuentras al final de tu clave de API (ej: ...-us19)']);
        add_settings_field('mc_audience_id', 'ID de la Audiencia (Audience ID)', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_integrations_mailchimp_section', ['type' => 'text', 'id' => 'mc_audience_id', 'option_name' => 'waleads_integrations_settings', 'placeholder' => 'El ID de tu lista de Mailchimp']);
        add_settings_section('waleads_integrations_brevo_section', 'Ajustes de Brevo (Sendinblue)', null, 'waleads_integrations_options_group');
        add_settings_field('brevo_api_key', 'Clave de API v3', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_integrations_brevo_section', ['type' => 'text', 'id' => 'brevo_api_key', 'option_name' => 'waleads_integrations_settings', 'placeholder' => 'Tu clave de API de Brevo']);
        add_settings_field('brevo_list_id', 'ID de la Lista', array( $this, 'render_field_html' ), 'waleads_integrations_options_group', 'waleads_integrations_brevo_section', ['type' => 'number', 'id' => 'brevo_list_id', 'option_name' => 'waleads_integrations_settings', 'placeholder' => 'El ID numérico de tu lista de contactos en Brevo']);
    }

	public function render_appearance_section() {
		echo '<p>Personaliza los colores, el ícono y el texto del botón principal.</p>'; 
		echo '<div class="appearance-section-grid">';
		echo '<div class="appearance-field-wrapper"><strong>Color del Botón Principal/WhatsApp</strong>';
		$this->render_field_html(['type' => 'color', 'id' => 'bg_color', 'option_name' => 'waleads_design_settings', 'default' => '#25D366']);
		echo '</div>'; 
		echo '<div class="appearance-field-wrapper"><strong>Color del Botón de Llamada</strong>';
		$this->render_field_html(['type' => 'color', 'id' => 'call_button_color', 'option_name' => 'waleads_design_settings', 'default' => '#0073aa']);
		echo '</div>';
        echo '<div class="appearance-field-wrapper"><strong>Icono del Botón Principal</strong><p class="description">Este es el ícono que se ve antes de hacer clic.</p>';
		$this->render_field_html(['type' => 'select', 'id' => 'icon_choice', 'option_name' => 'waleads_design_settings', 'options' => ['whatsapp' => 'Logo de WhatsApp', 'chat' => 'Burbuja de Chat', 'phone' => 'Teléfono', 'plus' => 'Signo Más (+)']]);
		echo '</div>';
        echo '<div class="appearance-field-wrapper"><strong>Texto del Botón Principal</strong>';
		$this->render_field_html(['type' => 'text', 'id' => 'button_text', 'option_name' => 'waleads_design_settings', 'placeholder' => 'Chatea con nosotros']);
        echo '<p class="description">Dejar vacío para no mostrar texto.</p>';
        $this->render_field_html(['type' => 'checkbox', 'id' => 'hide_text_on_mobile', 'option_name' => 'waleads_design_settings', 'description' => 'Ocultar texto en móviles']);
		echo '</div>';
		echo '</div>';
	}
    
    public function render_agents_repeater() {
        $options = get_option('waleads_channels_settings'); $agents = isset($options['agents']) && is_array($options['agents']) ? $options['agents'] : array();
        ?>
        <div id="agents-repeater-container">
            <?php if ( ! empty( $agents ) ) : foreach ( $agents as $index => $agent ) : $agent_name_display = ! empty( $agent['name'] ) ? $agent['name'] : 'Agente sin nombre'; ?>
            <div class="agent-row collapsible" data-index="<?php echo esc_attr($index); ?>"><div class="agent-header"><span class="agent-title-display"><?php echo esc_html($agent_name_display); ?></span><span class="dashicons dashicons-arrow-down"></span></div><div class="agent-body" style="display: none;"><p><label>Nombre del Agente:</label><br><input type="text" class="agent-name-input regular-text" name="waleads_channels_settings[agents][<?php echo esc_attr($index); ?>][name]" value="<?php echo esc_attr($agent['name'] ?? ''); ?>" /></p><p><label>Cargo o Título (opcional):</label><br><input type="text" class="regular-text" name="waleads_channels_settings[agents][<?php echo esc_attr($index); ?>][title]" value="<?php echo esc_attr($agent['title'] ?? ''); ?>" placeholder="Ej: Ventas" /></p><p><label>Número de WhatsApp:</label><br><input type="text" class="regular-text" name="waleads_channels_settings[agents][<?php echo esc_attr($index); ?>][number]" value="<?php echo esc_attr($agent['number'] ?? ''); ?>" /></p><button type="button" class="button button-danger remove-agent-row">Eliminar Agente</button></div></div>
            <?php endforeach; endif; ?>
        </div><button type="button" class="button button-primary add-agent-row">Añadir Agente</button>
        <script type="text/html" id="tmpl-agent-row"><div class="agent-row collapsible is-open" data-index="__INDEX__"><div class="agent-header"><span class="agent-title-display">Nuevo Agente</span><span class="dashicons dashicons-arrow-down"></span></div><div class="agent-body"><p><label>Nombre del Agente:</label><br><input type="text" class="agent-name-input regular-text" name="waleads_channels_settings[agents][__INDEX__][name]" value="" /></p><p><label>Cargo o Título (opcional):</label><br><input type="text" class="regular-text" name="waleads_channels_settings[agents][__INDEX__][title]" value="" placeholder="Ej: Ventas" /></p><p><label>Número de WhatsApp:</label><br><input type="text" class="regular-text" name="waleads_channels_settings[agents][__INDEX__][number]" value="" /></p><button type="button" class="button button-danger remove-agent-row">Eliminar Agente</button></div></div></script>
        <?php
    }

    public function render_form_fields_manager() {
		$options = get_option('waleads_form_settings');
		$all_fields = ['name' => 'Nombre', 'city' => 'Ciudad', 'email' => 'Correo Electrónico', 'phone' => 'Celular', 'message' => 'Mensaje'];
		?>
		<div class="form-fields-manager">
			<?php foreach ($all_fields as $id => $label) : 
				$is_enabled = isset($options['fields'][$id]['enabled']) && $options['fields'][$id]['enabled'] == '1';
				$is_required = isset($options['fields'][$id]['required']) && $options['fields'][$id]['required'] == '1';
			?>
			<div class="form-field-row">
				<strong class="field-label"><?php echo esc_html($label); ?></strong>
				<div class="field-controls">
					<label><input type="checkbox" name="waleads_form_settings[fields][<?php echo $id; ?>][enabled]" value="1" <?php checked($is_enabled); ?>> Activo</label>
					<label class="required-control" style="<?php echo $is_enabled ? '' : 'display:none;'; ?>"><input type="checkbox" name="waleads_form_settings[fields][<?php echo $id; ?>][required]" value="1" <?php checked($is_required); ?>> Requerido</label>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

    public function render_questions_repeater() {
        $options = get_option('waleads_form_settings'); $questions = isset($options['questions']) && is_array($options['questions']) ? $options['questions'] : array();
        ?>
        <div id="questions-repeater-container">
            <?php if ( ! empty( $questions ) ) : foreach ( $questions as $index => $question ) : ?>
            <div class="question-row"><input type="text" class="regular-text" name="waleads_form_settings[questions][]" value="<?php echo esc_attr($question); ?>" /><button type="button" class="button button-danger remove-question-row">Eliminar</button></div>
            <?php endforeach; endif; ?>
        </div><button type="button" class="button button-primary add-question-row">Añadir Pregunta</button>
        <script type="text/html" id="tmpl-question-row"><div class="question-row"><input type="text" class="regular-text" name="waleads_form_settings[questions][]" value="" /><button type="button" class="button button-danger remove-question-row">Eliminar</button></div></script>
        <?php
    }

    public function render_schedule_manager() {
        $options = get_option('waleads_design_settings');
        $days = ['monday' => 'Lunes', 'tuesday' => 'Martes', 'wednesday' => 'Miércoles', 'thursday' => 'Jueves', 'friday' => 'Viernes', 'saturday' => 'Sábado', 'sunday' => 'Domingo'];
        ?>
        <table class="form-table waleads-schedule-table">
            <tbody>
                <?php foreach ($days as $day_key => $day_name) : 
                    $is_enabled = isset($options['schedule'][$day_key]['enabled']) && $options['schedule'][$day_key]['enabled'] == '1';
                    $start_time = $options['schedule'][$day_key]['start'] ?? '09:00';
                    $end_time = $options['schedule'][$day_key]['end'] ?? '17:00';
                ?>
                <tr>
                    <th scope="row">
                        <label for="schedule_<?php echo $day_key; ?>_enabled">
                            <input type="checkbox" id="schedule_<?php echo $day_key; ?>_enabled" name="waleads_design_settings[schedule][<?php echo $day_key; ?>][enabled]" value="1" <?php checked($is_enabled); ?>>
                            <?php echo $day_name; ?>
                        </label>
                    </th>
                    <td>
                        <div class="time-range" style="<?php echo $is_enabled ? '' : 'display:none;'; ?>">
                            <input type="time" name="waleads_design_settings[schedule][<?php echo $day_key; ?>][start]" value="<?php echo esc_attr($start_time); ?>">
                            <span>-</span>
                            <input type="time" name="waleads_design_settings[schedule][<?php echo $day_key; ?>][end]" value="<?php echo esc_attr($end_time); ?>">
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

	public function render_field_html( $args ) {
		$option_name = $args['option_name']; $id = $args['id']; $options = get_option($option_name);
		$value = isset($options[$id]) ? $options[$id] : ($args['default'] ?? '');
        $type = $args['type'] ?? 'text';
        $wrapper_id = isset($args['wrapper_id']) ? ' id="' . esc_attr($args['wrapper_id']) . '"' : '';
        if ($wrapper_id) { echo '<div' . $wrapper_id . '>'; }
		switch ( $type ) {
			case 'checkbox': echo '<label><input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" value="1" ' . checked( 1, $value, false ) . ' /> ' . ($args['description'] ?? '') . '</label>'; break;
			case 'multicheckbox': foreach ($args['options'] as $key => $label) { $checked = isset($value[$key]) && $value[$key] ? 'checked' : ''; echo '<label style="margin-right: 15px;"><input type="checkbox" name="' . esc_attr($option_name) . '[' . esc_attr($id) . '][' . esc_attr($key) . ']" value="1" ' . $checked . '> ' . esc_html($label) . '</label>'; } break;
			case 'text': case 'number': $placeholder = isset($args['placeholder']) ? $args['placeholder'] : ''; $step = (isset($args['step'])) ? ' step="' . esc_attr($args['step']) . '"' : ''; echo '<input type="' . esc_attr($type) . '" id="' . esc_attr($id) . '" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" value="' . esc_attr( $value ) . '" class="regular-text" placeholder="' . esc_attr($placeholder) . '"' . $step . '/>'; break;
			case 'password': echo '<input type="password" id="' . esc_attr($id) . '" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" value="" class="regular-text" placeholder="' . esc_attr($args['placeholder'] ?? '') . '"/>'; break;
            case 'textarea': $placeholder = isset($args['placeholder']) ? $args['placeholder'] : ''; echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" rows="4" class="large-text" placeholder="' . esc_attr($placeholder) . '">' . esc_textarea( $value ) . '</textarea>'; break;
			case 'radio': echo '<fieldset ' . $wrapper_id . '>'; foreach ( $args['options'] as $key => $label ) { echo '<label style="margin-right: 15px;"><input type="radio" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" value="' . esc_attr( $key ) . '" ' . checked( $value, $key, false ) . '> ' . esc_html( $label ) . '</label>'; } echo '</fieldset>'; break;
			case 'select': echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']">'; foreach ( $args['options'] as $key => $label ) { echo '<option value="' . esc_attr( $key ) . '" ' . selected( $value, $key, false ) . '>' . esc_html( $label ) . '</option>'; } echo '</select>'; break;
            case 'color': echo '<div class="waleads-color-picker-container"><input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" value="' . esc_attr( $value ) . '" class="waleads-color-picker" data-default-color="' . esc_attr($args['default'] ?? '#000000') . '"><div class="waleads-color-swatch" style="background-color: '.esc_attr($value).'"></div></div>'; break;
            case 'image_uploader': echo '<div class="image-uploader-wrapper"><input type="hidden" name="' . esc_attr($option_name) . '[' . esc_attr($id) . ']" value="' . esc_attr($value) . '" class="image-url"><div class="image-preview">' . (!empty($value) ? '<img src="' . esc_url($value) . '" style="max-width:150px;height:auto;margin-bottom:10px;">' : '') . '</div><button type="button" class="button upload-image-button">Seleccionar Imagen</button> <button type="button" class="button remove-image-button" style="' . (empty($value) ? 'display:none;' : '') . '">Quitar</button></div>'; break;
        }
		if ( isset( $args['description'] ) && ! in_array($type, ['checkbox', 'multicheckbox']) ) { echo '<p class="description">' . wp_kses_post( $args['description'] ) . '</p>'; }
        if ($wrapper_id) { echo '</div>'; }
	}

	public function sanitize_general_settings( $input ) {
        $sanitized_input = get_option('waleads_general_settings', []);
        $sanitized_input['enable_plugin'] = isset( $input['enable_plugin'] ) ? '1' : '0';
        return $sanitized_input;
    }

    public function sanitize_channels_settings( $input ) {
        $sanitized_input = get_option('waleads_channels_settings', []);
        $sanitized_input['contact_mode'] = isset( $input['contact_mode'] ) && in_array($input['contact_mode'], ['single_agent', 'multi_agent']) ? $input['contact_mode'] : 'single_agent';
        $sanitized_input['multi_agent_display_mode'] = isset( $input['multi_agent_display_mode'] ) && in_array($input['multi_agent_display_mode'], ['random', 'list']) ? $input['multi_agent_display_mode'] : 'random';
        if ( isset( $input['default_message'] ) ) { $sanitized_input['default_message'] = sanitize_textarea_field( $input['default_message'] ); }
        if ( isset( $input['agent_name'] ) ) { $sanitized_input['agent_name'] = sanitize_text_field( $input['agent_name'] ); }
        if ( isset( $input['agent_number'] ) ) { $sanitized_input['agent_number'] = preg_replace('/[^0-9]/', '', $input['agent_number']); }
        if ( isset( $input['agents'] ) && is_array( $input['agents'] ) ) {
            $sanitized_input['agents'] = [];
            foreach ( $input['agents'] as $agent ) { if ( ! empty( $agent['name'] ) && ! empty( $agent['number'] ) ) { $sanitized_input['agents'][] = ['name' => sanitize_text_field($agent['name']), 'title' => sanitize_text_field($agent['title']), 'number' => preg_replace('/[^0-9]/', '', $agent['number'])]; } }
        }
        $sanitized_input['enable_call_button'] = isset( $input['enable_call_button'] ) ? '1' : '0';
        if ( isset( $input['call_button_number'] ) ) { $sanitized_input['call_button_number'] = sanitize_text_field( $input['call_button_number'] ); }
        return $sanitized_input;
    }

	public function sanitize_design_settings( $input ) {
        $sanitized_input = get_option('waleads_design_settings', []);
        if(isset($input['bg_color'])) { $sanitized_input['bg_color'] = sanitize_hex_color($input['bg_color']); }
        if(isset($input['icon_choice'])) { $sanitized_input['icon_choice'] = sanitize_key($input['icon_choice']); }
        if(isset($input['button_text'])) { $sanitized_input['button_text'] = sanitize_text_field($input['button_text']); }
        $sanitized_input['hide_text_on_mobile'] = isset( $input['hide_text_on_mobile'] ) ? '1' : '0';
        if(isset($input['call_button_color'])) { $sanitized_input['call_button_color'] = sanitize_hex_color($input['call_button_color']); }
        if(isset($input['position_x'])) { $sanitized_input['position_x'] = absint($input['position_x']); }
        if(isset($input['position_y'])) { $sanitized_input['position_y'] = absint($input['position_y']); }
        if(isset($input['delay_seconds'])) { $sanitized_input['delay_seconds'] = floatval($input['delay_seconds']); }
        if(isset($input['entry_animation'])) { $sanitized_input['entry_animation'] = sanitize_key($input['entry_animation']); }
        $sanitized_input['show_on_devices']['desktop'] = isset($input['show_on_devices']['desktop']) ? '1' : '0';
        $sanitized_input['show_on_devices']['mobile'] = isset($input['show_on_devices']['mobile']) ? '1' : '0';
        $sanitized_input['enable_cta_bubble'] = isset($input['enable_cta_bubble']) ? '1' : '0';
        if(isset($input['cta_bubble_text'])) { $sanitized_input['cta_bubble_text'] = sanitize_text_field($input['cta_bubble_text']); }
        if(isset($input['cta_bubble_bg_color'])) { $sanitized_input['cta_bubble_bg_color'] = sanitize_hex_color($input['cta_bubble_bg_color']); }
        if(isset($input['cta_bubble_text_color'])) { $sanitized_input['cta_bubble_text_color'] = sanitize_hex_color($input['cta_bubble_text_color']); }
        if(isset($input['cta_entry_animation'])) { $sanitized_input['cta_entry_animation'] = sanitize_key($input['cta_entry_animation']); }
        $sanitized_input['enable_schedule'] = isset($input['enable_schedule']) ? '1' : '0';
        if (isset($input['schedule']) && is_array($input['schedule'])) { foreach ($input['schedule'] as $day => $times) { $sanitized_input['schedule'][sanitize_key($day)]['enabled'] = isset($times['enabled']) ? '1' : '0'; $sanitized_input['schedule'][sanitize_key($day)]['start'] = sanitize_text_field($times['start']); $sanitized_input['schedule'][sanitize_key($day)]['end'] = sanitize_text_field($times['end']); } }
        return $sanitized_input;
    }

    public function sanitize_form_settings( $input ) {
        $sanitized_input = get_option('waleads_form_settings', []);
        $sanitized_input['enable_lead_form'] = isset( $input['enable_lead_form'] ) ? '1' : '0';
        if ( isset( $input['form_label_color'] ) ) { $sanitized_input['form_label_color'] = sanitize_hex_color( $input['form_label_color'] ); }
        $sanitized_input['enable_questions'] = isset( $input['enable_questions'] ) ? '1' : '0';
        if ( isset( $input['questions_label'] ) ) { $sanitized_input['questions_label'] = sanitize_text_field($input['questions_label']); }
        if ( isset( $input['fields'] ) && is_array( $input['fields'] ) ) { foreach ($input['fields'] as $field_id => $field_data) { $sanitized_input['fields'][sanitize_key($field_id)]['enabled'] = isset($field_data['enabled']) ? '1' : '0'; $sanitized_input['fields'][sanitize_key($field_id)]['required'] = isset($field_data['required']) ? '1' : '0'; } }
        if ( isset( $input['questions'] ) && is_array( $input['questions'] ) ) { 
            $sanitized_input['questions'] = [];
            foreach ( $input['questions'] as $question ) { if ( ! empty( $question ) ) { $sanitized_input['questions'][] = sanitize_text_field( $question ); } } 
        }
        return $sanitized_input;
    }
	
    public function sanitize_management_settings( $input ) {
        $sanitized_input = get_option('waleads_management_settings', []);
        $sanitized_input['enable_notifications'] = isset( $input['enable_notifications'] ) ? '1' : '0';
        if ( isset( $input['notification_logo'] ) ) { $sanitized_input['notification_logo'] = esc_url_raw( $input['notification_logo'] ); }
        if ( isset( $input['notification_country_code'] ) ) { $sanitized_input['notification_country_code'] = preg_replace('/[^0-9]/', '', $input['notification_country_code']); }
        if ( isset( $input['recipient_email'] ) ) {
            $emails_raw = explode( ',', $input['recipient_email'] );
            $sanitized_emails = [];
            foreach( $emails_raw as $email ) {
                $trimmed_email = trim( $email );
                if ( is_email( $trimmed_email ) ) { $sanitized_emails[] = $trimmed_email; }
            }
            $sanitized_input['recipient_email'] = implode( ', ', $sanitized_emails );
        }
        if ( isset( $input['email_subject'] ) ) { $sanitized_input['email_subject'] = sanitize_text_field( $input['email_subject'] ); }
        return $sanitized_input;
    }

    public function sanitize_integrations_settings($input) {
        $sanitized_input = get_option('waleads_integrations_settings', []);
        $sanitized_input['enable_gtm'] = isset($input['enable_gtm']) ? '1' : '0';
        if ( isset( $input['gtm_click_event'] ) ) { $sanitized_input['gtm_click_event'] = sanitize_text_field( $input['gtm_click_event'] ); }
        if ( isset( $input['gtm_lead_event'] ) ) { $sanitized_input['gtm_lead_event'] = sanitize_text_field( $input['gtm_lead_event'] ); }
        $sanitized_input['provider'] = isset($input['provider']) ? sanitize_key($input['provider']) : 'none';
        if ( isset( $input['mc_api_key'] ) ) { $sanitized_input['mc_api_key'] = sanitize_text_field( $input['mc_api_key'] ); }
        if ( isset( $input['mc_server_prefix'] ) ) { $sanitized_input['mc_server_prefix'] = sanitize_text_field( $input['mc_server_prefix'] ); }
        if ( isset( $input['mc_audience_id'] ) ) { $sanitized_input['mc_audience_id'] = sanitize_text_field( $input['mc_audience_id'] ); }
        if ( isset( $input['brevo_api_key'] ) ) { $sanitized_input['brevo_api_key'] = sanitize_text_field( $input['brevo_api_key'] ); }
        if ( isset( $input['brevo_list_id'] ) ) { $sanitized_input['brevo_list_id'] = absint( $input['brevo_list_id'] ); }
        return $sanitized_input;
    }
}
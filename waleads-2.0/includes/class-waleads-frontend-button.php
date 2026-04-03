<?php
if ( ! defined( 'WPINC' ) ) { die; }

class Waleads_Frontend_Button {
	private $general_settings, $channels_settings, $design_settings, $form_settings;

	public function __construct() {
		$this->general_settings = get_option( 'waleads_general_settings' );
        $this->channels_settings = get_option( 'waleads_channels_settings' );
		$this->design_settings = get_option( 'waleads_design_settings' );
        $this->form_settings = get_option( 'waleads_form_settings' );

		if ( ! empty( $this->general_settings['enable_plugin'] ) ) {
			add_action( 'wp_footer', array( $this, 'render_frontend_elements' ) );
		}
	}

	public function render_frontend_elements() {
		if ( ! $this->is_visible() ) { return; }

		$animation_class = 'animate-' . ($this->design_settings['entry_animation'] ?? 'none');
        $pos_x = $this->design_settings['position_x'] ?? '20';
		$pos_y = $this->design_settings['position_y'] ?? '20';
        $inline_styles = "position:fixed!important;z-index:2147483647;right:{$pos_x}px;bottom:{$pos_y}px;";
		
		echo '<div class="waleads-widget-container ' . esc_attr($animation_class) . '" style="' . esc_attr($inline_styles) . '">';
		
        if ( !empty($this->channels_settings['enable_call_button']) ) {
            $this->render_multi_button_system();
        } else {
            $this->render_single_button_system();
        }

		echo '</div>';
		
        if ( ! empty( $this->form_settings['enable_lead_form'] ) ) { $this->render_lead_form_modal(); }
        if ( ($this->channels_settings['contact_mode'] ?? 'single_agent') === 'multi_agent' && ($this->channels_settings['multi_agent_display_mode'] ?? 'random') === 'list') { $this->render_agent_selection_modal(); }

		$this->render_all_styles_inline();
	}

    private function is_visible() {
		$show_on = $this->design_settings['show_on_devices'] ?? ['desktop' => '1', 'mobile' => '1'];
		if ( (wp_is_mobile() && empty( $show_on['mobile'] )) || (!wp_is_mobile() && empty( $show_on['desktop'] )) ) { return false; }
        if ( ! empty( $this->design_settings['enable_schedule'] ) ) {
            $schedule = $this->design_settings['schedule'] ?? [];
            $timezone_string = wp_timezone_string() ? wp_timezone_string() : 'UTC';
            $timezone = new DateTimeZone($timezone_string);
            $current_datetime = new DateTime('now', $timezone);
            $current_day = strtolower($current_datetime->format('l'));
            $current_time = $current_datetime->format('H:i');
            if ( empty( $schedule[$current_day]['enabled'] ) ) { return false; }
            $start_time = $schedule[$current_day]['start'] ?? '00:00';
            $end_time = $schedule[$current_day]['end'] ?? '23:59';
            if ( $current_time < $start_time || $current_time > $end_time ) { return false; }
        }
        return true;
    }

    private function render_single_button_system() {
		$whatsapp_url = '#'; $contact_mode = $this->channels_settings['contact_mode'] ?? 'single_agent'; $message = urlencode( $this->channels_settings['default_message'] ?? '' );
        if ($contact_mode === 'single_agent') {
            $phone_number = $this->channels_settings['agent_number'] ?? '';
            $whatsapp_url = "https://wa.me/{$phone_number}?text={$message}";
        } elseif ($contact_mode === 'multi_agent' && ($this->channels_settings['multi_agent_display_mode'] ?? 'random') === 'random' && !empty($this->channels_settings['agents'])) {
            $agents = $this->channels_settings['agents']; $random_agent = $agents[array_rand($agents)]; $phone_number = $random_agent['number'] ?? '';
            $whatsapp_url = "https://wa.me/{$phone_number}?text={$message}";
        }
		$icon_choice = $this->design_settings['icon_choice'] ?? 'whatsapp'; $icon_class = 'dashicons-whatsapp';
		switch ($icon_choice) { case 'chat': $icon_class = 'dashicons-format-chat'; break; case 'phone': $icon_class = 'dashicons-phone'; break; case 'plus': $icon_class = 'dashicons-plus-alt'; break; }
		$icon_html = '<span class="dashicons ' . $icon_class . '"></span>';
        $button_text = esc_html( $this->design_settings['button_text'] ?? '' );
        $hide_text_mobile_class = !empty($this->design_settings['hide_text_on_mobile']) ? ' waleads-hide-text-mobile' : '';
        $form_enabled_attr = ! empty( $this->form_settings['enable_lead_form'] ) ? 'data-form-enabled="true"' : '';
        $agent_list_enabled_attr = (($this->channels_settings['contact_mode'] ?? '') === 'multi_agent' && ($this->channels_settings['multi_agent_display_mode'] ?? '') === 'list') ? 'data-agent-list-enabled="true"' : '';
		?>
        <div class="waleads-main-button-wrapper">
            <?php $this->render_cta_bubble_html(); ?>
            <a href="<?php echo esc_url( $whatsapp_url ); ?>" class="waleads-button<?php echo esc_attr($hide_text_mobile_class); ?>" target="_blank" rel="noopener noreferrer" <?php echo $form_enabled_attr; echo $agent_list_enabled_attr; ?>>
                <?php echo $icon_html; ?>
                <?php if ( ! empty( $button_text ) ) : ?><span class="waleads-button-text"><?php echo $button_text; ?></span><?php endif; ?>
            </a>
        </div>
		<?php
    }

    private function render_multi_button_system() {
        ?>
        <div class="waleads-main-button-wrapper">
            <?php $this->render_cta_bubble_html(); ?>
            <div class="waleads-child-buttons">
                <?php $call_number = $this->channels_settings['call_button_number'] ?? ''; ?>
                <a href="tel:<?php echo esc_attr($call_number); ?>" class="waleads-child-button waleads-call-button" aria-label="Llamar ahora">
                    <span class="dashicons dashicons-phone"></span>
                </a>
                <?php
                    $whatsapp_url = '#'; $contact_mode = $this->channels_settings['contact_mode'] ?? 'single_agent'; $message = urlencode( $this->channels_settings['default_message'] ?? '' );
                    if ($contact_mode === 'single_agent') {
                        $phone_number = $this->channels_settings['agent_number'] ?? '';
                        $whatsapp_url = "https://wa.me/{$phone_number}?text={$message}";
                    } elseif ($contact_mode === 'multi_agent' && !empty($this->channels_settings['agents'])) {
                        $agents = $this->channels_settings['agents'];
                        $random_agent = $agents[array_rand($agents)];
                        $phone_number = $random_agent['number'] ?? '';
                        $whatsapp_url = "https://wa.me/{$phone_number}?text={$message}";
                    }
                    $form_enabled_attr = ! empty( $this->form_settings['enable_lead_form'] ) ? 'data-form-enabled="true"' : '';
                    $agent_list_enabled_attr = (($this->channels_settings['contact_mode'] ?? '') === 'multi_agent' && ($this->channels_settings['multi_agent_display_mode'] ?? '') === 'list') ? 'data-agent-list-enabled="true"' : '';
                ?>
                <a href="<?php echo esc_url($whatsapp_url); ?>" class="waleads-child-button waleads-whatsapp-action" <?php echo $form_enabled_attr; echo $agent_list_enabled_attr; ?> aria-label="Chatear por WhatsApp" target="_blank" rel="noopener noreferrer">
                    <span class="dashicons dashicons-whatsapp"></span>
                </a>
            </div>
            <?php $this->render_parent_button_html(); ?>
        </div>
        <?php
    }

	private function render_parent_button_html() {
		$icon_choice = $this->design_settings['icon_choice'] ?? 'plus';
        $button_text = esc_html( $this->design_settings['button_text'] ?? '' );
        $hide_text_mobile_class = !empty($this->design_settings['hide_text_on_mobile']) ? ' waleads-hide-text-mobile' : '';
		$icon_class = 'dashicons-plus-alt';
		switch ($icon_choice) { 
            case 'chat': $icon_class = 'dashicons-format-chat'; break;
            case 'phone': $icon_class = 'dashicons-phone'; break;
            case 'whatsapp': $icon_class = 'dashicons-whatsapp'; break;
        }
		?>
		<button type="button" class="waleads-parent-button<?php echo esc_attr($hide_text_mobile_class); ?>" aria-label="Abrir opciones de contacto">
			<span class="dashicons <?php echo $icon_class; ?>"></span>
            <?php if ( ! empty( $button_text ) ) : ?><span class="waleads-button-text"><?php echo $button_text; ?></span><?php endif; ?>
		</button>
		<?php
	}

    private function render_cta_bubble_html() {
        if ( empty($this->design_settings['enable_cta_bubble']) ) { return; }
        $text = $this->design_settings['cta_bubble_text'] ?? '¿Necesitas ayuda?';
        $animation = $this->design_settings['cta_entry_animation'] ?? 'none';
        ?>
        <div class="waleads-cta-bubble cta-animate-<?php echo esc_attr($animation); ?>">
            <button type="button" class="waleads-cta-close" aria-label="Cerrar notificación">&times;</button>
            <?php echo esc_html($text); ?>
            <div class="waleads-cta-arrow"></div>
        </div>
        <?php
    }

    private function render_lead_form_modal() {
        $fields = $this->form_settings['fields'] ?? [];
        $all_fields_labels = ['name' => 'Nombre', 'city' => 'Ciudad', 'email' => 'Correo Electrónico', 'phone' => 'Celular', 'message' => 'Mensaje'];
        ?>
        <div class="waleads-modal-overlay waleads-lead-form-modal"><div class="waleads-modal-content"><button class="waleads-modal-close" aria-label="Cerrar formulario">&times;</button><h3>Contacto Rápido</h3><p>Por favor, déjanos tus datos para continuar.</p>
                <form id="waleads-lead-form">
                    <?php foreach ($all_fields_labels as $id => $label) : if ( ! empty( $fields[$id]['enabled'] ) ) : $is_required = ! empty( $fields[$id]['required'] ); ?>
                        <div class="form-group">
                            <label for="waleads-<?php echo esc_attr($id); ?>"><?php echo esc_html($label); echo $is_required ? ' <span class="required">*</span>' : ''; ?></label>
                            <?php if ($id === 'message') : ?><textarea id="waleads-<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($id); ?>" <?php if ($is_required) echo 'required'; ?>></textarea>
                            <?php else : $input_type = ($id === 'email') ? 'email' : 'text'; ?><input type="<?php echo esc_attr($input_type); ?>" id="waleads-<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($id); ?>" <?php if ($is_required) echo 'required'; ?>>
                            <?php endif; ?>
                        </div>
                    <?php endif; endforeach; ?>
					<?php if ( ! empty( $this->form_settings['enable_questions'] ) && ! empty( $this->form_settings['questions'] ) ) : ?>
						<div class="form-group">
							<label for="waleads-preselected-question"><?php echo esc_html( $this->form_settings['questions_label'] ?? '¿En qué podemos ayudarte?' ); ?></label>
							<select id="waleads-preselected-question" name="preselected_question"><option value="">-- Selecciona una opción --</option><?php foreach( $this->form_settings['questions'] as $question ) : ?><option value="<?php echo esc_attr( $question ); ?>"><?php echo esc_html( $question ); ?></option><?php endforeach; ?></select>
						</div>
					<?php endif; ?>
                    <div class="form-group"><button type="submit" class="waleads-form-submit">Chatear ahora</button></div>
                </form>
        </div></div>
        <?php
    }

    private function render_agent_selection_modal() {
        $agents = $this->channels_settings['agents'] ?? []; if (empty($agents)) return;
        ?>
        <div class="waleads-modal-overlay waleads-agent-list-modal"><div class="waleads-modal-content"><button class="waleads-modal-close" aria-label="Cerrar selección de agente">&times;</button><h3>Elige un Agente</h3><p>Selecciona con quién deseas comunicarte.</p><div class="waleads-agents-list">
            <?php $message = urlencode( $this->channels_settings['default_message'] ?? '' ); foreach ($agents as $agent) : if (empty($agent['number'])) continue; $agent_url = "https://wa.me/" . esc_attr($agent['number']) . "?text=" . $message; ?>
            <a href="<?php echo esc_url($agent_url); ?>" target="_blank" rel="noopener noreferrer" class="waleads-agent-item"><span class="waleads-agent-name"><?php echo esc_html($agent['name']); ?></span><span class="waleads-agent-title"><?php echo esc_html($agent['title']); ?></span></a>
            <?php endforeach; ?>
        </div></div></div>
        <?php
    }

	private function render_all_styles_inline() {
		$static_css = "
            .waleads-widget-container{display:flex;flex-direction:column;align-items:flex-end;visibility:hidden;opacity:0;transition:opacity .5s,visibility .5s}
            .waleads-widget-container.is-visible{visibility:visible!important;opacity:1!important}
            .waleads-main-button-wrapper{position:relative;display:flex;flex-direction:column;align-items:flex-end}
            .waleads-cta-bubble{position:relative;padding:10px 15px;border-radius:8px;margin-bottom:12px;box-shadow:0 4px 12px rgba(0,0,0,.2);max-width:250px;font-size:15px;line-height:1.4;visibility:hidden;opacity:0;transition:opacity .4s,visibility .4s,transform .3s;padding-right:35px}
            .waleads-cta-close{position:absolute;top:0;right:0;background:0 0;border:none;font-size:22px;cursor:pointer;color:inherit;opacity:.7;padding:8px;line-height:1}
            .waleads-cta-close:hover{opacity:1}
            .waleads-cta-bubble.is-visible{visibility:visible!important;opacity:1!important}
            .waleads-cta-arrow{position:absolute;bottom:-10px;right:20px;width:0;height:0;border-left:10px solid transparent;border-right:10px solid transparent;border-top:10px solid}
            .waleads-widget-container.is-open .waleads-cta-bubble,.waleads-cta-bubble.is-hiding{opacity:0!important;visibility:hidden!important;transform:translateY(10px);transition-duration:.2s}
            .waleads-button,.waleads-parent-button{width:auto;height:60px;min-width:60px;border-radius:30px;color:#fff!important;border:none;cursor:pointer;display:flex!important;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,.2);transition:transform .3s ease-in-out,box-shadow .2s ease-in-out;padding:0 22px;gap:8px;text-decoration:none!important}
            .waleads-button:hover,.waleads-parent-button:hover{transform:scale(1.05)}
            .waleads-button .dashicons,.waleads-parent-button .dashicons{font-size:30px;height:30px;width:30px;transition:transform .3s cubic-bezier(.4,0,.2,1)}
            .waleads-button .waleads-button-text,.waleads-parent-button .waleads-button-text{font-weight:700;font-size:16px}
            .waleads-widget-container.is-open .waleads-parent-button .dashicons{transform:rotate(135deg)}
            .waleads-child-buttons{display:flex;flex-direction:column-reverse;align-items:flex-end;gap:12px;margin-bottom:15px;opacity:0;visibility:hidden;transform:translateY(10px);transition:all .3s cubic-bezier(.4,0,.2,1);position:absolute;bottom:100%;right:0}
            .waleads-widget-container.is-open .waleads-child-buttons{opacity:1;visibility:visible;transform:translateY(0)}
            .waleads-child-button{width:52px;height:52px;border-radius:50%;color:#fff!important;display:flex!important;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.2);text-decoration:none!important;transition:transform .2s}
            .waleads-child-button:hover{transform:scale(1.15)}
            .waleads-child-button .dashicons{font-size:26px;height:26px;width:26px}
            @media screen and (max-width: 782px){.waleads-button.waleads-hide-text-mobile .waleads-button-text,.waleads-parent-button.waleads-hide-text-mobile .waleads-button-text{display:none!important}.waleads-button.waleads-hide-text-mobile,.waleads-parent-button.waleads-hide-text-mobile{padding:0!important;width:60px!important;height:60px!important;min-width:60px;border-radius:50%}}
            .waleads-modal-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background-color:rgba(0,0,0,.7);z-index:99999999;display:none;justify-content:center;align-items:center;padding:20px;box-sizing:border-box;-webkit-backdrop-filter:blur(5px);backdrop-filter:blur(5px)}
            .waleads-modal-overlay.is-visible{display:flex}
            .waleads-modal-content{background-color:#fff;padding:30px;border-radius:8px;max-width:400px;width:100%;position:relative;box-shadow:0 5px 20px rgba(0,0,0,.3);text-align:left}
            .waleads-modal-close{position:absolute;top:10px;right:15px;background:0 0;border:none;font-size:28px;line-height:1;cursor:pointer;color:#888;padding:5px}
            .waleads-modal-content h3{margin-top:0;margin-bottom:10px;font-size:22px;color:#111}
            .waleads-modal-content p{margin-top:0;margin-bottom:20px;font-size:15px;color:#555;line-height:1.5}
            .waleads-modal-content .form-group{margin-bottom:15px}
            .waleads-modal-content label{display:block;margin-bottom:5px;font-weight:700;font-size:14px}
            .waleads-modal-content .required{color:red}
            .waleads-modal-content input[type=text],.waleads-modal-content input[type=email],.waleads-modal-content textarea,.waleads-modal-content select{width:100%;padding:10px;border:1px solid #ccc;border-radius:4px;box-sizing:border-box;font-size:16px}
            .waleads-form-submit{width:100%;padding:12px;border:none;border-radius:4px;color:#fff;font-size:16px;font-weight:700;cursor:pointer;transition:background-color .2s}
            .waleads-agents-list{margin-top:20px;display:flex;flex-direction:column;gap:10px;max-height:60vh;overflow-y:auto}
            .waleads-agent-item{display:block;padding:15px;border:1px solid #eee;border-radius:6px;text-decoration:none;color:#333;transition:background-color .2s,border-color .2s}
            .waleads-agent-item:hover{background-color:#f7f7f7;border-color:#ccc}
            .waleads-agent-item .waleads-agent-name{font-weight:700;display:block;font-size:16px}
            .waleads-agent-item .waleads-agent-title{font-size:14px;color:#666}
        ";
		
        $main_bg_color = $this->design_settings['bg_color'] ?? '#25D366';
        $call_bg_color = $this->design_settings['call_button_color'] ?? '#0073aa';
        $cta_bg_color = $this->design_settings['cta_bubble_bg_color'] ?? '#3d4a54'; $cta_text_color = $this->design_settings['cta_bubble_text_color'] ?? '#ffffff';
        $form_label_color = $this->form_settings['form_label_color'] ?? '#1d2327';
		
		$dynamic_css = "
			.waleads-button, .waleads-parent-button { background-color: {$main_bg_color}; }
            .waleads-whatsapp-action { background-color: {$main_bg_color}; }
            .waleads-call-button { background-color: {$call_bg_color}; }
            .waleads-cta-bubble { background-color: {$cta_bg_color}; color: {$cta_text_color}; }
            .waleads-cta-arrow { border-top-color: {$cta_bg_color}; }
            .waleads-modal-content .form-group label { color: {$form_label_color}; }
            .waleads-form-submit { background-color: {$main_bg_color}; }
            .waleads-form-submit:hover { background-color: color-mix(in srgb, {$main_bg_color} 85%, black); }
		";
		echo '<style id="waleads-inline-styles">' . preg_replace('/\s\s+/', ' ', str_replace("\n", "", $static_css)) . preg_replace('/\s\s+/', ' ', $dynamic_css) . '</style>';
	}
}
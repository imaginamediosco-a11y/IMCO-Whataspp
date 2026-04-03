<?php
/**
 * Gestiona todas las peticiones AJAX del plugin.
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

class Waleads_Ajax_Handler {

    public function __construct() {
        add_action( 'wp_ajax_waleads_submit_lead', array( $this, 'handle_lead_submission' ) );
        add_action( 'wp_ajax_nopriv_waleads_submit_lead', array( $this, 'handle_lead_submission' ) );
    }

    public function handle_lead_submission() {
        check_ajax_referer( 'waleads_form_nonce', 'nonce' );

        $lead_data = array();
        $lead_data['name']    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
        $lead_data['city']    = isset( $_POST['city'] ) ? sanitize_text_field( $_POST['city'] ) : '';
        $lead_data['email']   = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
        $lead_data['phone']   = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
        $message_content      = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';
        $preselected_question = isset($_POST['preselected_question']) ? sanitize_text_field($_POST['preselected_question']) : '';
        if ( ! empty( $preselected_question ) && $preselected_question !== '-- Selecciona una opción --' ) {
            $message_content = "Pregunta seleccionada: " . $preselected_question . "\n\n" . $message_content;
        }
        $lead_data['message'] = $message_content;
        $lead_data['submitted_at'] = current_time( 'mysql' );

        global $wpdb;
        $table_name = $wpdb->prefix . 'waleads_leads';
        $success = $wpdb->insert( $table_name, $lead_data );

        if ( $success ) {
            $this->send_lead_notification_email( $lead_data );
            Waleads_Api_Integrations::sync_lead( $lead_data );
        }

        if ( $success ) {
            wp_send_json_success( array( 'message' => 'Lead guardado correctamente.' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Error al guardar el lead en la base de datos.' ) );
        }
    }

    private function send_lead_notification_email( $lead_data ) {
        $settings = get_option('waleads_management_settings');
        if ( empty( $settings['enable_notifications'] ) ) { return; }

        $recipients_str = ! empty( $settings['recipient_email'] ) ? $settings['recipient_email'] : get_option('admin_email');
        if ( empty( $recipients_str ) ) { return; }
        
        $to = array_map('trim', explode(',', $recipients_str));
        $subject = ! empty( $settings['email_subject'] ) ? $settings['email_subject'] : 'Nuevo Lead Recibido desde tu Sitio Web';
        $logo_url = $settings['notification_logo'] ?? '';
        
        $body = '<html><body style="font-family: Arial, sans-serif; color: #333;">';
        
        if ( ! empty($logo_url) ) {
            $body .= '<div style="text-align: center; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #eee;">';
            $body .= '<img src="' . esc_url($logo_url) . '" alt="Logo de la Empresa" style="max-width: 180px; height: auto;">';
            $body .= '</div>';
        }

        $body .= '<h2 style="color: #1d2327;">¡Has recibido un nuevo lead!</h2>';
        $body .= '<p>Estos son los detalles del contacto:</p>';
        $body .= '<table style="width: 100%; border-collapse: collapse; text-align: left;">';
        
        if ( ! empty( $lead_data['name'] ) ) $body .= '<tr><th style="padding: 8px; border: 1px solid #ddd; background: #f2f2f2; width: 30%;">Nombre:</th><td style="padding: 8px; border: 1px solid #ddd;">' . esc_html($lead_data['name']) . '</td></tr>';
        if ( ! empty( $lead_data['city'] ) ) $body .= '<tr><th style="padding: 8px; border: 1px solid #ddd; background: #f2f2f2;">Ciudad:</th><td style="padding: 8px; border: 1px solid #ddd;">' . esc_html($lead_data['city']) . '</td></tr>';
        if ( ! empty( $lead_data['email'] ) ) $body .= '<tr><th style="padding: 8px; border: 1px solid #ddd; background: #f2f2f2;">Correo Electrónico:</th><td style="padding: 8px; border: 1px solid #ddd;">' . esc_html($lead_data['email']) . '</td></tr>';
        
        if ( ! empty( $lead_data['phone'] ) ) {
            $country_code = $settings['notification_country_code'] ?? '';
            $phone_number = preg_replace('/[^0-9]/', '', $lead_data['phone']);
            $full_phone_number = $phone_number;
            if ( ! empty( $country_code ) && strpos( $phone_number, $country_code ) !== 0 ) {
                $full_phone_number = $country_code . $phone_number;
            }
            $customer_name = $lead_data['name'] ?? '';
            $prefill_message = urlencode("Hola " . $customer_name);
            $whatsapp_link = "https://wa.me/{$full_phone_number}?text={$prefill_message}";
            $body .= '<tr><th style="padding: 8px; border: 1px solid #ddd; background: #f2f2f2;">Celular:</th><td style="padding: 8px; border: 1px solid #ddd;"><a href="' . esc_url($whatsapp_link) . '" target="_blank">' . esc_html($lead_data['phone']) . '</a></td></tr>';
        }

        if ( ! empty( $lead_data['message'] ) ) $body .= '<tr><th style="padding: 8px; border: 1px solid #ddd; background: #f2f2f2;">Mensaje:</th><td style="padding: 8px; border: 1px solid #ddd;">' . nl2br(esc_html($lead_data['message'])) . '</td></tr>';
        
        $body .= '</table>';
        $body .= '<p style="margin-top: 20px; font-size: 12px; color: #777;">Este correo fue enviado automáticamente por el plugin Waleads desde tu sitio ' . get_bloginfo('name') . '.</p>';
        $body .= '</body></html>';
        
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
        
        wp_mail( $to, $subject, $body, $headers );
    }
}
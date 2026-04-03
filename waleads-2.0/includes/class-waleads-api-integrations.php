<?php
/**
 * Gestiona las integraciones con APIs de terceros como Mailchimp y Brevo (Sendinblue).
 */
if ( ! defined( 'WPINC' ) ) {
	die;
}

class Waleads_Api_Integrations {

    /**
     * Punto de entrada principal para sincronizar un nuevo lead. Es estático para no necesitar instanciar la clase.
     * @param array $lead_data Datos del lead (name, email, phone, etc.).
     */
    public static function sync_lead( $lead_data ) {
        $settings = get_option('waleads_integrations_settings');
        $provider = $settings['provider'] ?? 'none';

        switch ($provider) {
            case 'mailchimp':
                self::sync_to_mailchimp($lead_data, $settings);
                break;
            case 'brevo':
                self::sync_to_brevo($lead_data, $settings);
                break;
        }
    }

    /**
     * Sincroniza el lead con la API de Mailchimp.
     */
    private static function sync_to_mailchimp($lead_data, $settings) {
        $api_key = $settings['mc_api_key'] ?? '';
        $server_prefix = $settings['mc_server_prefix'] ?? '';
        $audience_id = $settings['mc_audience_id'] ?? '';
        $email = $lead_data['email'] ?? '';

        // Validar que tengamos todos los datos necesarios y un email válido.
        if ( empty($api_key) || empty($server_prefix) || empty($audience_id) || ! is_email($email) ) {
            return;
        }

        $url = "https://{$server_prefix}.api.mailchimp.com/3.0/lists/{$audience_id}/members/";
        
        // El cuerpo de la petición debe estar en formato JSON.
        $body = json_encode([
            'email_address' => $email,
            'status'        => 'subscribed', // Suscribe al contacto directamente.
            'merge_fields'  => [
                'FNAME' => $lead_data['name'] ?? '', // Mailchimp usa FNAME y LNAME para el nombre.
                'PHONE' => $lead_data['phone'] ?? ''
            ]
        ]);

        $args = [
            'method' => 'POST',
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode('user:' . $api_key),
                'Content-Type'  => 'application/json'
            ],
            'body' => $body,
            'timeout' => 15, // Tiempo de espera para la respuesta.
        ];

        // wp_remote_post envía la petición en segundo plano.
        wp_remote_post($url, $args);
    }

    /**
     * Sincroniza el lead con la API de Brevo (Sendinblue).
     */
    private static function sync_to_brevo($lead_data, $settings) {
        $api_key = $settings['brevo_api_key'] ?? '';
        $list_id = $settings['brevo_list_id'] ?? 0;
        $email = $lead_data['email'] ?? '';

        if ( empty($api_key) || empty($list_id) || ! is_email($email) ) {
            return;
        }

        $url = "https://api.brevo.com/v3/contacts";

        $body = json_encode([
            'email' => $email,
            'listIds' => [(int)$list_id], // Brevo espera un array de IDs de lista.
            'attributes' => [
                'NOMBRE' => $lead_data['name'] ?? '', // Asumiendo que tienes un atributo 'NOMBRE' en Brevo.
                'SMS'    => $lead_data['phone'] ?? ''  // Asumiendo que tienes un atributo 'SMS' para el celular.
            ]
        ]);

        $args = [
            'method' => 'POST',
            'headers' => [
                'api-key'      => $api_key,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            'body' => $body,
            'timeout' => 15,
        ];
        
        wp_remote_post($url, $args);
    }
}
<?php
/**
 * OpenAI API Client
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/includes
 */

class OpenAI_Client {

	private $api_key;
	private $model;
	private $max_tokens;
	private $temperature;

	public function __construct() {
		$options = get_option( 'ai_meta_generator_settings' );
		$this->api_key     = isset( $options['api_key'] ) ? $options['api_key'] : '';
		$this->model       = isset( $options['model'] ) ? $options['model'] : 'gpt-3.5-turbo';
		$this->max_tokens  = isset( $options['max_tokens'] ) ? intval( $options['max_tokens'] ) : 150;
		$this->temperature = isset( $options['temperature'] ) ? floatval( $options['temperature'] ) : 0.7;
	}

	public function generate_completion( $prompt ) {
		if ( empty( $this->api_key ) ) {
			return new WP_Error( 'missing_api_key', __( 'Please provide an OpenAI API key in the settings.', 'ai-meta-generator' ) );
		}

		$url = 'https://api.openai.com/v1/chat/completions';

		$body = array(
			'model'       => $this->model,
			'messages'    => array(
				array(
					'role'    => 'user',
					'content' => $prompt
				)
			),
			'max_tokens'  => $this->max_tokens,
			'temperature' => $this->temperature,
		);

		$args = array(
			'body'    => wp_json_encode( $body ),
			'headers' => array(
				'Content-Type'  => 'application/json',
				'Authorization' => 'Bearer ' . $this->api_key,
			),
			'timeout' => 30,
		);

		$response = wp_remote_post( $url, $args );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( 200 !== $response_code ) {
			$error_message = isset( $response_body['error']['message'] ) ? $response_body['error']['message'] : __( 'Unknown API error.', 'ai-meta-generator' );
			return new WP_Error( 'api_error', $error_message );
		}

		return isset( $response_body['choices'][0]['message']['content'] ) ? trim( $response_body['choices'][0]['message']['content'] ) : '';
	}
}

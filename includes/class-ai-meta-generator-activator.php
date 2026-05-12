<?php
/**
 * Fired during plugin activation
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/includes
 */

class AI_Meta_Generator_Activator {

	public static function activate() {
        // Default settings
        $default_settings = array(
            'model'       => 'gpt-3.5-turbo',
            'max_tokens'  => 150,
            'temperature' => 0.7
        );
        
        if ( ! get_option( 'ai_meta_generator_settings' ) ) {
            update_option( 'ai_meta_generator_settings', $default_settings );
        }
	}
}

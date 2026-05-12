<?php
/**
 * Define the internationalization functionality
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/includes
 */

class AI_Meta_Generator_I18n {

	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'ai-meta-generator',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);
	}
}

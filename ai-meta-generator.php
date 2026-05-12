<?php
/**
 * The plugin bootstrap file
 *
 * @link              https://antigravity.ai
 * @since             1.0.0
 * @package           AI_Meta_Generator
 *
 * @wordpress-plugin
 * Plugin Name:       AI Meta Title & Description Generator
 * Plugin URI:        https://example.com/ai-meta-generator
 * Description:       Generate SEO-friendly meta titles and descriptions using OpenAI API.
 * Version:           1.0.0
 * Author:            Payel Dev
 * Author URI:        https://antigravity.ai
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ai-meta-generator
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 */
define( 'AI_META_GENERATOR_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 */
function activate_ai_meta_generator() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-ai-meta-generator-activator.php';
	AI_Meta_Generator_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_ai_meta_generator() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-ai-meta-generator-deactivator.php';
	AI_Meta_Generator_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ai_meta_generator' );
register_deactivation_hook( __FILE__, 'deactivate_ai_meta_generator' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-ai-meta-generator.php';

/**
 * Begins execution of the plugin.
 */
function run_ai_meta_generator() {
	$plugin = new AI_Meta_Generator();
	$plugin->run();
}
run_ai_meta_generator();

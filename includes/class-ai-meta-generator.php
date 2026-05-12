<?php
/**
 * The file that defines the core plugin class
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/includes
 */

class AI_Meta_Generator {

	protected $loader;
	protected $plugin_name;
	protected $version;

	public function __construct() {
		if ( defined( 'AI_META_GENERATOR_VERSION' ) ) {
			$this->version = AI_META_GENERATOR_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'ai-meta-generator';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
	}

	private function load_dependencies() {
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-ai-meta-generator-loader.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-ai-meta-generator-i18n.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-ai-meta-generator-admin.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-openai-client.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-groq-client.php';

		$this->loader = new AI_Meta_Generator_Loader();
	}

	private function set_locale() {
		$plugin_i18n = new AI_Meta_Generator_I18n();
		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	private function define_admin_hooks() {
		$plugin_admin = new AI_Meta_Generator_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_plugin_admin_menu' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
		$this->loader->add_action( 'add_meta_boxes', $plugin_admin, 'add_ai_meta_box' );
		$this->loader->add_action( 'save_post', $plugin_admin, 'save_post_meta' );

		// AJAX handlers
		$this->loader->add_action( 'wp_ajax_generate_ai_meta', $plugin_admin, 'ajax_generate_ai_meta' );
		$this->loader->add_action( 'wp_ajax_test_groq_connection', $plugin_admin, 'ajax_test_groq_connection' );
	}

	public function run() {
		$this->loader->run();
	}

	public function get_plugin_name() {
		return $this->plugin_name;
	}

	public function get_loader() {
		return $this->loader;
	}

	public function get_version() {
		return $this->version;
	}
}

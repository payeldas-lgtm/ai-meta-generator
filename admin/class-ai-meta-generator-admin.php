<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/admin
 */

class AI_Meta_Generator_Admin {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . '../assets/css/ai-meta-generator-admin.css', array(), $this->version, 'all' );
	}

	public function enqueue_scripts( $hook ) {
		$is_settings_page = ( isset( $_GET['page'] ) && $_GET['page'] === $this->plugin_name );

		if ( 'post.php' != $hook && 'post-new.php' != $hook && ! $is_settings_page ) {
			return;
		}
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . '../assets/js/ai-meta-generator-admin.js', array( 'jquery' ), $this->version, false );
		
		wp_localize_script( $this->plugin_name, 'aiMetaGenerator', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'ai_meta_generator_nonce' ),
		) );
	}

	public function add_plugin_admin_menu() {
		add_menu_page(
			'AI Meta Generator Settings',
			'AI Meta Generator',
			'manage_options',
			$this->plugin_name,
			array( $this, 'display_plugin_setup_page' ),
			'dashicons-chart-line'
		);
	}

	public function register_settings() {
		register_setting( 'ai_meta_generator_settings', 'ai_meta_generator_settings' );

		add_settings_section(
			'general_settings',
			'General AI Settings',
			null,
			$this->plugin_name
		);

		add_settings_field(
			'api_provider',
			'AI Provider',
			array( $this, 'api_provider_callback' ),
			$this->plugin_name,
			'general_settings'
		);

		add_settings_field(
			'max_tokens',
			'Max Tokens',
			array( $this, 'max_tokens_callback' ),
			$this->plugin_name,
			'general_settings'
		);

		add_settings_field(
			'temperature',
			'Temperature',
			array( $this, 'temperature_callback' ),
			$this->plugin_name,
			'general_settings'
		);

		add_settings_section(
			'openai_settings',
			'OpenAI Settings',
			null,
			$this->plugin_name
		);

		add_settings_field(
			'api_key',
			'OpenAI API Key',
			array( $this, 'api_key_callback' ),
			$this->plugin_name,
			'openai_settings'
		);

		add_settings_field(
			'model',
			'OpenAI Model',
			array( $this, 'model_callback' ),
			$this->plugin_name,
			'openai_settings'
		);

		add_settings_section(
			'groq_settings',
			'Groq Settings',
			null,
			$this->plugin_name
		);

		add_settings_field(
			'groq_api_key',
			'Groq API Key',
			array( $this, 'groq_api_key_callback' ),
			$this->plugin_name,
			'groq_settings'
		);

		add_settings_field(
			'groq_model',
			'Groq Model',
			array( $this, 'groq_model_callback' ),
			$this->plugin_name,
			'groq_settings'
		);
	}

	public function api_provider_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		$provider = isset( $options['api_provider'] ) ? $options['api_provider'] : 'openai';
		?>
		<select name="ai_meta_generator_settings[api_provider]">
			<option value="openai" <?php selected( $provider, 'openai' ); ?>>OpenAI</option>
			<option value="groq" <?php selected( $provider, 'groq' ); ?>>Groq</option>
		</select>
		<?php
	}

	public function api_key_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		$val = isset( $options['api_key'] ) ? esc_attr( $options['api_key'] ) : '';
		echo '<div class="ai-api-input-group">';
		echo '<input type="password" id="openai_api_key" name="ai_meta_generator_settings[api_key]" value="' . $val . '" class="regular-text" placeholder="Enter OpenAI API Key">';
		echo '<button type="button" class="button toggle-password" data-target="openai_api_key">Show</button>';
		echo '</div>';
	}



	public function groq_api_key_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		$val = isset( $options['groq_api_key'] ) ? esc_attr( $options['groq_api_key'] ) : '';
		echo '<div class="ai-api-input-group">';
		echo '<input type="password" id="groq_api_key" name="ai_meta_generator_settings[groq_api_key]" value="' . $val . '" class="regular-text" placeholder="Enter Groq API Key">';
		echo '<button type="button" class="button toggle-password" data-target="groq_api_key">Show</button>';
		echo '<button type="button" class="button test-groq-btn" style="margin-left:10px;">Test Connection</button>';
		echo '<span class="spinner groq-test-spinner"></span>';
		echo '</div>';
		echo '<div id="groq-test-results" style="margin-top:5px;"></div>';
	}

	public function groq_model_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		$model = isset( $options['groq_model'] ) ? $options['groq_model'] : 'llama3-8b-8192';
		?>
		<select name="ai_meta_generator_settings[groq_model]">
			<option value="llama-3.3-70b-versatile" <?php selected( $model, 'llama-3.3-70b-versatile' ); ?>>Llama 3.3 70B Versatile</option>
			<option value="llama-3.1-8b-instant" <?php selected( $model, 'llama-3.1-8b-instant' ); ?>>Llama 3.1 8B Instant</option>
			<option value="openai/gpt-oss-20b" <?php selected( $model, 'openai/gpt-oss-20b' ); ?>>GPT OSS 20B</option>
			<option value="openai/gpt-oss-120b" <?php selected( $model, 'openai/gpt-oss-120b' ); ?>>GPT OSS 120B</option>
			<option value="mistral-saba-24b" <?php selected( $model, 'mistral-saba-24b' ); ?>>Mistral Saba 24B</option>
		</select>
		<?php
	}



	public function model_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		$model = isset( $options['model'] ) ? $options['model'] : 'gpt-3.5-turbo';
		?>
		<select name="ai_meta_generator_settings[model]">
			<option value="gpt-3.5-turbo" <?php selected( $model, 'gpt-3.5-turbo' ); ?>>GPT-3.5 Turbo</option>
			<option value="gpt-4" <?php selected( $model, 'gpt-4' ); ?>>GPT-4</option>
			<option value="gpt-4o" <?php selected( $model, 'gpt-4o' ); ?>>GPT-4o</option>
		</select>
		<?php
	}

	public function max_tokens_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		echo '<input type="number" name="ai_meta_generator_settings[max_tokens]" value="' . ( isset( $options['max_tokens'] ) ? intval( $options['max_tokens'] ) : 150 ) . '" class="small-text">';
	}

	public function temperature_callback() {
		$options = get_option( 'ai_meta_generator_settings' );
		echo '<input type="number" step="0.1" min="0" max="1" name="ai_meta_generator_settings[temperature]" value="' . ( isset( $options['temperature'] ) ? floatval( $options['temperature'] ) : 0.7 ) . '" class="small-text">';
	}

	public function display_plugin_setup_page() {
		include_once plugin_dir_path( __FILE__ ) . 'partials/ai-meta-generator-admin-display.php';
	}

	public function add_ai_meta_box() {
		$screens = array( 'post', 'page' );
		foreach ( $screens as $screen ) {
			add_meta_box(
				'ai_meta_box',
				'AI SEO Meta Assistant',
				array( $this, 'display_ai_meta_box' ),
				$screen,
				'normal',
				'high'
			);
		}
	}

	public function display_ai_meta_box( $post ) {
		$meta_title = get_post_meta( $post->ID, '_ai_meta_title', true );
		$meta_desc = get_post_meta( $post->ID, '_ai_meta_description', true );
		include_once plugin_dir_path( __FILE__ ) . 'partials/ai-meta-generator-metabox-display.php';
	}

	public function save_post_meta( $post_id ) {
		if ( ! isset( $_POST['ai_meta_generator_metabox_nonce'] ) || ! wp_verify_nonce( $_POST['ai_meta_generator_metabox_nonce'], 'save_ai_meta_data' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( isset( $_POST['ai_meta_title'] ) ) {
			update_post_meta( $post_id, '_ai_meta_title', sanitize_text_field( $_POST['ai_meta_title'] ) );
		}
		if ( isset( $_POST['ai_meta_description'] ) ) {
			update_post_meta( $post_id, '_ai_meta_description', sanitize_textarea_field( $_POST['ai_meta_description'] ) );
		}
	}

	public function ajax_generate_ai_meta() {
		check_ajax_referer( 'ai_meta_generator_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$post_id = intval( $_POST['post_id'] );
		$type = sanitize_text_field( $_POST['type'] ); // 'title', 'description', or 'both'
		
		$post = get_post( $post_id );
		if ( ! $post ) {
			wp_send_json_error( 'Invalid post' );
		}

		$content = wp_strip_all_tags( $post->post_content );
		$title = $post->post_title;

		$options = get_option( 'ai_meta_generator_settings' );
		$provider = isset( $options['api_provider'] ) ? $options['api_provider'] : 'openai';

		if ( 'groq' === $provider ) {
			$ai_client = new Groq_Client();
		} else {
			$ai_client = new OpenAI_Client();
		}

		$results = array();

		if ( 'title' === $type || 'both' === $type ) {
			$prompt = "Generate an SEO-optimized meta title under 60 characters for the following blog content. Content Title: $title. Content: " . substr( $content, 0, 1000 );
			$results['title'] = $ai_client->generate_completion( $prompt );
			if ( is_wp_error( $results['title'] ) ) {
				wp_send_json_error( $results['title']->get_error_message() );
			}
		}

		if ( 'description' === $type || 'both' === $type ) {
			$prompt = "Generate an engaging SEO meta description under 160 characters for the following blog content. Content Title: $title. Content: " . substr( $content, 0, 1000 );
			$results['description'] = $ai_client->generate_completion( $prompt );
			if ( is_wp_error( $results['description'] ) ) {
				wp_send_json_error( $results['description']->get_error_message() );
			}
		}

		wp_send_json_success( $results );
	}

	public function ajax_test_groq_connection() {
		check_ajax_referer( 'ai_meta_generator_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$api_key = sanitize_text_field( $_POST['api_key'] );
		
		if ( empty( $api_key ) ) {
			wp_send_json_error( 'Please enter an API key to test.' );
		}

		$groq = new Groq_Client( $api_key );
		$result = $groq->test_connection();

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}

		wp_send_json_success( 'Connection successful!' );
	}
}

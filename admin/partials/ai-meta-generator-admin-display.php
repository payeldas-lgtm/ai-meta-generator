<?php
/**
 * Provide a admin area view for the plugin
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/admin/partials
 */
?>

<div class="wrap ai-meta-generator-settings">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
    <p class="description">Configure your OpenAI API settings to enable AI-powered SEO meta generation.</p>

	<form method="post" action="options.php">
		<?php
		settings_fields( 'ai_meta_generator_settings' );
		do_settings_sections( 'ai-meta-generator' );
		submit_button();
		?>
	</form>

    <div class="ai-meta-usage-guide" style="margin-top: 40px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; border-radius: 4px;">
        <h3>Quick Guide</h3>
        <ol>
            <li>Get your API key from <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Dashboard</a>.</li>
            <li>Paste the key above and save settings.</li>
            <li>Go to any Post or Page editor.</li>
            <li>Look for the <strong>AI SEO Meta Assistant</strong> box.</li>
            <li>Click <strong>Generate</strong> to get AI-powered suggestions!</li>
        </ol>
    </div>
</div>

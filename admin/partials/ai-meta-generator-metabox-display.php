<?php
/**
 * Provide a admin area view for the metabox
 *
 * @since      1.0.0
 * @package    AI_Meta_Generator
 * @subpackage AI_Meta_Generator/admin/partials
 */
?>

<div class="ai-meta-generator-metabox">
	<?php wp_nonce_field( 'save_ai_meta_data', 'ai_meta_generator_metabox_nonce' ); ?>

	<div class="ai-meta-field-group">
		<label for="ai_meta_title"><strong>Meta Title</strong></label>
		<div class="ai-meta-input-wrapper">
			<input type="text" id="ai_meta_title" name="ai_meta_title" value="<?php echo esc_attr( $meta_title ); ?>" class="large-text" maxlength="60">
			<span class="char-counter" data-for="ai_meta_title">0 / 60</span>
		</div>
		<button type="button" class="button ai-gen-btn" data-type="title">Generate Title</button>
	</div>

	<div class="ai-meta-field-group" style="margin-top: 20px;">
		<label for="ai_meta_description"><strong>Meta Description</strong></label>
		<div class="ai-meta-input-wrapper">
			<textarea id="ai_meta_description" name="ai_meta_description" rows="3" class="large-text" maxlength="160"><?php echo esc_textarea( $meta_desc ); ?></textarea>
			<span class="char-counter" data-for="ai_meta_description">0 / 160</span>
		</div>
		<button type="button" class="button ai-gen-btn" data-type="description">Generate Description</button>
	</div>

	<div class="ai-meta-actions" style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
		<button type="button" class="button button-primary ai-gen-btn" data-type="both">Generate Both</button>
		<span class="spinner ai-loader"></span>
	</div>

    <div id="ai-meta-status-msg" style="margin-top: 10px;"></div>
</div>

<input type="hidden" id="ai_meta_post_id" value="<?php echo get_the_ID(); ?>">

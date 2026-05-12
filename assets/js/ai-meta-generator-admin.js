(function($) {
    'use strict';

    $(function() {
        // Character counter logic
        function updateCharCounter(target) {
            var $input = $(target);
            var max = $input.attr('maxlength');
            var len = $input.val().length;
            var $counter = $('.char-counter[data-for="' + $input.attr('id') + '"]');
            $counter.text(len + ' / ' + max);
            
            if (len > max) {
                $counter.css('color', '#d63638');
            } else {
                $counter.css('color', '#666');
            }
        }

        $('#ai_meta_title, #ai_meta_description').on('input', function() {
            updateCharCounter(this);
        });

        // Initialize counters
        $('#ai_meta_title, #ai_meta_description').each(function() {
            updateCharCounter(this);
        });

        // AJAX Generation
        $('.ai-gen-btn').on('click', function(e) {
            e.preventDefault();
            
            var $btn = $(this);
            var type = $btn.data('type');
            var postID = $('#ai_meta_post_id').val();
            var $loader = $('.ai-loader');
            var $msg = $('#ai-meta-status-msg');

            // Show loading state
            $btn.prop('disabled', true);
            $loader.addClass('is-active');
            $msg.html('<span class="description">Generating AI suggestion...</span>');

            $.ajax({
                url: aiMetaGenerator.ajax_url,
                type: 'POST',
                data: {
                    action: 'generate_ai_meta',
                    nonce: aiMetaGenerator.nonce,
                    post_id: postID,
                    type: type
                },
                success: function(response) {
                    $loader.removeClass('is-active');
                    $btn.prop('disabled', false);

                    if (response.success) {
                        if (response.data.title) {
                            $('#ai_meta_title').val(response.data.title).trigger('input');
                        }
                        if (response.data.description) {
                            $('#ai_meta_description').val(response.data.description).trigger('input');
                        }
                        $msg.html('<span class="ai-status-success">Generated successfully!</span>');
                        setTimeout(function() { $msg.fadeOut(); }, 3000);
                    } else {
                        $msg.html('<span class="ai-status-error">Error: ' + response.data + '</span>');
                    }
                },
                error: function() {
                    $loader.removeClass('is-active');
                    $btn.prop('disabled', false);
                    $msg.html('<span class="ai-status-error">Something went wrong. Please try again.</span>');
                }
            });
        });

        // Toggle Password Visibility
        $('.toggle-password').on('click', function() {
            var targetId = $(this).data('target');
            var $input = $('#' + targetId);
            var type = $input.attr('type') === 'password' ? 'text' : 'password';
            $input.attr('type', type);
            $(this).text(type === 'password' ? 'Show' : 'Hide');
        });

        // Test Groq Connection
        $('.test-groq-btn').on('click', function() {
            var $btn = $(this);
            var apiKey = $('#groq_api_key').val();
            var $spinner = $('.groq-test-spinner');
            var $results = $('#groq-test-results');

            $btn.prop('disabled', true);
            $spinner.addClass('is-active');
            $results.html('<span class="description">Testing connection...</span>');

            $.ajax({
                url: aiMetaGenerator.ajax_url,
                type: 'POST',
                data: {
                    action: 'test_groq_connection',
                    nonce: aiMetaGenerator.nonce,
                    api_key: apiKey
                },
                success: function(response) {
                    $spinner.removeClass('is-active');
                    $btn.prop('disabled', false);

                    if (response.success) {
                        $results.html('<span class="test-success">' + response.data + '</span>');
                    } else {
                        $results.html('<span class="test-error">Error: ' + response.data + '</span>');
                    }
                },
                error: function() {
                    $spinner.removeClass('is-active');
                    $btn.prop('disabled', false);
                    $results.html('<span class="test-error">Network error. Please check your internet connection.</span>');
                }
            });
        });
    });

})(jQuery);

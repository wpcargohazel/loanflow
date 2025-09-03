<?php

class Loan_Meta {
    public static function init() {
        add_action('add_meta_boxes', [self::class, 'add_meta']);
        add_action('save_post', [self::class, 'save_meta']);
    }

    public static function add_meta() {
        add_meta_box('loan_details', 'Loan Details', [self::class, 'render_meta'], 'loan_application');
    }

    public static function render_meta($post) {
        $amount = get_post_meta($post->ID, '_loan_amount', true);
        echo '<label>Amount:</label><input type="number" name="loan_amount" value="' . esc_attr($amount) . '" />';
    }

    public static function save_meta($post_id) {
        if (isset($_POST['loan_amount'])) {
            update_post_meta($post_id, '_loan_amount', sanitize_text_field($_POST['loan_amount']));
        }
    }
}
<?php
defined('ABSPATH') || exit;

class Loan_Dashboard {
    public static function init() {
        add_shortcode('loan_client_dashboard', [self::class, 'render_dashboard']);
    }

    public static function render_dashboard() {
        if (!is_user_logged_in()) return '<p>Please log in to view your loans.</p>';

        $user_id = get_current_user_id();
        $args = [
            'post_type' => 'loan_application',
            'author' => $user_id,
            'posts_per_page' => -1,
        ];
        $loans = get_posts($args);
        ob_start();
        echo '<div class="loan-dashboard">';
        foreach ($loans as $loan) {
            $amount = get_post_meta($loan->ID, '_loan_amount', true);
            echo "<div><strong>{$loan->post_title}</strong> - ₱{$amount}</div>";
        }
        echo '</div>';
        return ob_get_clean();
    }
}
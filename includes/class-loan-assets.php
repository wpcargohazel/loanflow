<?php
class Loan_Assets {
    public static function init() {
        add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);
    }

    public static function enqueue_assets() {
        // Only enqueue on pages where dashboard or loan forms are used
        if (is_page() || is_singular('loan_application')) {
            wp_enqueue_style(
                'loanflow-dashboard',
                plugin_dir_url(__FILE__) . '../assets/css/loanflow-dashboard.css',
                [],
                '1.0'
            );

            // Optional: enqueue JS if needed later
            // wp_enqueue_script(
            //     'loanflow-scripts',
            //     plugin_dir_url(__FILE__) . '../assets/js/loanflow-scripts.js',
            //     ['jquery'],
            //     '1.0',
            //     true
            // );
        }
    }
}
Loan_Assets::init();
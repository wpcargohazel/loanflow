<?php

class Loan_Shortcodes {
    public static function init() {
        add_shortcode('loan_application_form', [self::class, 'render_form']);
    }

    public static function render_form() {
        ob_start();
        include plugin_dir_path(__FILE__) . '../templates/loan-application-form.php';
        return ob_get_clean();
    }
}
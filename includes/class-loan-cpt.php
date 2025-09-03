<?php

class Loan_CPT {
    public static function register() {
        register_post_type('loan_application', [
            'label' => 'Loan Applications',
            'public' => false,
            'show_ui' => true,
            'supports' => ['title', 'editor', 'custom-fields'],
            'capability_type' => 'post',
            'menu_icon' => 'dashicons-money',
        ]);
    }
}
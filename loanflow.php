<?php
/**
 * Plugin Name: LoanFlow Manager
 * Description: Modular loan management system with client dashboards, repayment tracking, and branded workflows.
 * Version: 1.0
 * Author: FS CodeConnect
 */

defined('ABSPATH') || exit;

require_once plugin_dir_path(__FILE__) . 'includes/class-loan-cpt.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-loan-meta.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-loan-dashboard.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-loan-notifications.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-loan-shortcodes.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-loan-assets.php';


function loanflow_manager_init() {
    Loan_CPT::register();
    Loan_Meta::init();
    Loan_Dashboard::init();
    Loan_Notifications::init();
    Loan_Shortcodes::init();
}

add_action('init', 'loanflow_manager_init');
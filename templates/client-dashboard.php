<?php
if (!is_user_logged_in()) {
    echo '<p>Please log in to view your loan dashboard.</p>';
    return;
}

$user_id = get_current_user_id();
$args = [
    'post_type' => 'loan_application',
    'author' => $user_id,
    'posts_per_page' => -1,
];
$loans = get_posts($args);

if (empty($loans)) {
    echo '<p>No loan applications found.</p>';
    return;
}
?>

<div class="loan-dashboard">
    <h2>Your Loan Applications</h2>
    <?php foreach ($loans as $loan): 
        $amount = get_post_meta($loan->ID, '_loan_amount', true);
        $status = get_post_status($loan->ID);
        $status_class = 'loan-status-' . $status;
        $pdf_url = add_query_arg('generate_loan_pdf', $loan->ID, site_url());
    ?>
        <div class="loan-card <?php echo esc_attr($status_class); ?>">
            <h3><?php echo esc_html($loan->post_title); ?></h3>
            <p><strong>Amount:</strong> ₱<?php echo number_format($amount, 2); ?></p>
            <p><strong>Status:</strong> <?php echo ucfirst($status); ?></p>
            <a href="<?php echo esc_url($pdf_url); ?>" class="button">Download Agreement PDF</a>
        </div>
    <?php endforeach; ?>
</div>
<form method="post">
    <input type="text" name="loan_title" placeholder="Loan Title" required />
    <input type="number" name="loan_amount" placeholder="Amount" required />
    <button type="submit"><?php esc_html_e('Apply', 'loanflow'); ?></button>
</form>
<?php
class Loan_Notifications {
    public static function init() {
        add_action('transition_post_status', [self::class, 'send_notification'], 10, 3);
    }

    public static function send_notification($new_status, $old_status, $post) {
        if ($post->post_type !== 'loan_application') return;
        if ($new_status === 'publish' && $old_status !== 'publish') {
            $user = get_userdata($post->post_author);
            wp_mail($user->user_email, 'Loan Approved', 'Your loan has been approved.');
        }
    }
}
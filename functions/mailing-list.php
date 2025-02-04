<?php
// Register AJAX endpoint for mailing list
add_action('init', function() {
    add_rewrite_rule(
        'api/mailing-list/?$',
        'index.php?mailing_list_endpoint=1',
        'top'
    );
});

add_filter('query_vars', function($query_vars) {
    $query_vars[] = 'mailing_list_endpoint';
    return $query_vars;
});

add_action('template_redirect', function() {
    if (get_query_var('mailing_list_endpoint')) {
        handle_mailing_list_submission();
        exit;
    }
});

function handle_mailing_list_submission() {
    header('Content-Type: text/html');
    
    // Basic request validation
    if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['email'])) {
        http_response_code(400);
        return;
    }

    // Honeypot check
    if (!empty($_POST['website'])) {
        // Bot detected - silently fail
        echo '<div class="connect__mailing-list-message connect__mailing-list-message--success">Thank you for subscribing!</div>';
        return;
    }

    $subscriber_email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    // Email validation
    if (!filter_var($subscriber_email, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="connect__mailing-list-message connect__mailing-list-message--error">Please enter a valid email address.</div>';
        return;
    }

    $mailing_list = get_field('mailing_list', 'option');
    $to = $mailing_list['email_to'];
    $subject = $mailing_list['email_subject'];
    $subject .= ' ' . $subscriber_email;
    $message = $mailing_list['email_body'];
    $message .= "\n\n";
    $message .= "Email address:\n" . $subscriber_email;

    $headers = "From: " . $subscriber_email;

    $success_message = $mailing_list['success_message'];
    $error_message = $mailing_list['error_message'];

    if (mail($to, $subject, $message, $headers)) {
        echo '<div class="connect__mailing-list-message connect__mailing-list-message--success">' . $success_message . '</div>';
    } else {
        echo '<div class="connect__mailing-list-message connect__mailing-list-message--error">' . $error_message . '</div>';
    }
}

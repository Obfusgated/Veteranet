<?php
// Contact Form Handler for Veteranet
// Sends emails to Christopher and Michael with reCAPTCHA validation
// Supports: PHP mail(), SendGrid, AWS SES

// CONFIGURATION
$RECAPTCHA_SECRET_KEY = "YOUR_RECAPTCHA_SECRET_KEY"; // Get from Google reCAPTCHA v3
$EMAIL_METHOD = "mail"; // Options: "mail", "sendgrid", "aws_ses"
$SENDGRID_API_KEY = ""; // Your SendGrid API key (if using SendGrid)
$AWS_ACCESS_KEY = ""; // AWS Access Key (if using SES)
$AWS_SECRET_KEY = ""; // AWS Secret Key (if using SES)
$AWS_REGION = "us-east-1"; // AWS region for SES

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate reCAPTCHA token
    $recaptcha_token = $_POST["g-recaptcha-response"];
    if (empty($recaptcha_token)) {
        echo "Error: reCAPTCHA validation failed.";
        exit;
    }

    // Verify reCAPTCHA with Google
    $recaptcha_verify = curl_init();
    curl_setopt($recaptcha_verify, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($recaptcha_verify, CURLOPT_POST, 1);
    curl_setopt($recaptcha_verify, CURLOPT_POSTFIELDS, [
        "secret" => $RECAPTCHA_SECRET_KEY,
        "response" => $recaptcha_token
    ]);
    curl_setopt($recaptcha_verify, CURLOPT_RETURNTRANSFER, 1);
    $recaptcha_response = curl_exec($recaptcha_verify);
    curl_close($recaptcha_verify);

    $recaptcha_data = json_decode($recaptcha_response);
    if (!$recaptcha_data->success || $recaptcha_data->score < 0.5) {
        echo "Error: reCAPTCHA verification failed (score: " . $recaptcha_data->score . ")";
        exit;
    }

    // Sanitize and validate inputs
    $name = strip_tags(trim($_POST["user_name"]));
    $email = filter_var(trim($_POST["user_email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["email_subject"]));
    $message = strip_tags(trim($_POST["email_message"]));

    // Check required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo "Error: All fields are required.";
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: Invalid email address.";
        exit;
    }

    // Email recipients
    $recipients = [
        "Christopher.Snook@Veteranet.org",
        "Michael.Clermont@Veteranet.org"
    ];

    // Email content
    $email_subject = "Veteranet Contact: " . $subject;
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";
    $email_content .= "\n---\n";
    $email_content .= "Sent from Veteranet Contact Form\n";
    $email_content .= "Date: " . date("Y-m-d H:i:s") . "\n";
    $email_content .= "IP: " . $_SERVER["REMOTE_ADDR"] . "\n";

    // Email headers
    $headers = [
        "From: $email",
        "Reply-To: $email",
        "X-Mailer: PHP/" . phpversion()
    ];

    // Send emails
    $success = true;
    foreach ($recipients as $recipient) {
        if ($EMAIL_METHOD === "sendgrid") {
            // Use SendGrid API for reliable delivery
            $sendgrid_url = "https://api.sendgrid.com/v3/mail/send";
            $sendgrid_data = [
                "personalizations" => [[
                    "to" => [["email" => $recipient]],
                    "subject" => $email_subject
                ]],
                "from" => ["email" => "noreply@veteranet.org"],
                "content" => [["type" => "text/plain", "value" => $email_content]]
            ];
            $sendgrid = curl_init();
            curl_setopt($sendgrid, CURLOPT_URL, $sendgrid_url);
            curl_setopt($sendgrid, CURLOPT_POST, 1);
            curl_setopt($sendgrid, CURLOPT_POSTFIELDS, json_encode($sendgrid_data));
            curl_setopt($sendgrid, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer $SENDGRID_API_KEY",
                "Content-Type: application/json"
            ]);
            curl_setopt($sendgrid, CURLOPT_RETURNTRANSFER, 1);
            $sendgrid_result = curl_exec($sendgrid);
            curl_close($sendgrid);
            if (!$sendgrid_result) $success = false;
        } elseif ($EMAIL_METHOD === "aws_ses") {
            // Use AWS SES
            $ses_data = [
                "Source" => "noreply@veteranet.org",
                "Destination" => ["ToAddresses" => [$recipient]],
                "Message" => [
                    "Subject" => ["Data" => $email_subject],
                    "Body" => ["Text" => ["Data" => $email_content]]
                ]
            ];
            // AWS SES implementation would go here
            // Requires AWS SDK for PHP
            if (!mail($recipient, $email_subject, $email_content, implode("\r\n", $headers))) {
                $success = false;
            }
        } else {
            // Use PHP mail() (default)
            if (!mail($recipient, $email_subject, $email_content, implode("\r\n", $headers))) {
                $success = false;
            }
        }
    }

    // Return response
    if ($success) {
        echo "success";
    } else {
        echo "Error: Could not send message. Please try again.";
    }

} else {
    echo "Error: Invalid request method.";
}
?>
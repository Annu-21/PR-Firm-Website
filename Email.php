<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // Set a recipient email address
    $recipient = "annusetu91@gmail.com";

    // Set the email subject
    $subject = "New message from website contact form";

    // Build the email content
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // Build the email headers
    $email_headers = "From: noreply@gmail.com\r\n"; $email_headers .= "Reply-To: $email";

    // Send the email
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        // Redirect to a success page or display a success message
        header("Location: thank_you.html");
    } else {
        // Redirect to an error page or display an error message
        header("Location: error.html");
    }
} else {
    // Not a POST request, so set a 403 (Forbidden) response code
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>
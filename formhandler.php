<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $name = htmlspecialchars(trim($_POST['name']));
    $visitor_email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate email
    if (!filter_var($visitor_email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // Set email details
    $email_from = ''; // Website email
    $email_subject = 'New Form Submission: ' . $subject;
    $email_body = "User Name: $name\n" .
                  "User Email: $visitor_email\n" .
                  "Subject: $subject\n" .
                  "User Message: $message\n";

    $to = 'hoopshealthy@gmail.com'; // Receiving email
    $headers = "From: $email_from\r\n" .
               "Reply-To: $visitor_email\r\n" .
               "X-Mailer: PHP/" . phpversion();

    // Send email
    if (mail($to, $email_subject, $email_body, $headers)) {
        // Redirect to a thank-you page or the form page
        header("Location: contact.html");
        exit;
    } else {
        echo "Failed to send email. Please try again later.";
    }
} else {
    // If the form is not submitted, redirect to the form page
    header("Location: contact.html");
    exit;
}
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and receive input data to prevent XSS attacks
    $name    = htmlspecialchars($_POST['name']);
    $phone   = htmlspecialchars($_POST['phone']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Destination email address
    $to = "advocate.rohit3087@gmail.com"; 
    $subject = "New Case Inquiry: $name";

    // Structure the email body content
    $body = "You have received a new inquiry from your website:\n\n";
    $body .= "Client Name: $name\n";
    $body .= "Contact Number: $phone\n";
    $body .= "Email Address: $email\n\n";
    $body .= "Case/Requirement Details:\n$message\n";

    // Set email headers
    $headers = "From: yyjcplgroupindustries@gmail.com\r\n"; 
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Attempt to send the email
    if (mail($to, $subject, $body, $headers)) {
        // Redirect back to home page with success status
        header("Location: index.html?mail=sent#contactForm");
        exit();
    } else {
        // Display error if server fails to process the request
        echo "Error: Message could not be sent. Please check server configuration.";
    }
} else {
    // Prevent direct browser access to the script
    echo "Direct access is not allowed.";
}
?>
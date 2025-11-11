<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // ✅ Replace with your real email address
  $receiving_email_address = "guruganesh005@gmail.com";

  // Sanitize and collect form data
  $name = htmlspecialchars(trim($_POST['name']));
  $email = htmlspecialchars(trim($_POST['email']));
  $subject = htmlspecialchars(trim($_POST['subject']));
  $message = htmlspecialchars(trim($_POST['message']));

  // Validate form fields
  if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo "Please fill out all fields.";
    exit;
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.";
    exit;
  }

  // Compose email
  $to = $receiving_email_address;
  $email_subject = "New message from your website: $subject";
  $email_body = "You have received a new message from your contact form.\n\n";
  $email_body .= "Name: $name\n";
  $email_body .= "Email: $email\n";
  $email_body .= "Subject: $subject\n";
  $email_body .= "Message:\n$message\n";

  // Email headers
  $headers = "From: $name <$email>\r\n";
  $headers .= "Reply-To: $email\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

  // Send email
  if (mail($to, $email_subject, $email_body, $headers)) {
    echo "OK"; // used by JavaScript (AJAX) to show success
  } else {
    echo "Failed to send message. Please try again later.";
  }

} else {
  echo "Invalid request method.";
}
?>

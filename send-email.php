<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address.";
        exit;
    }

    $to = "acelik@shelfund.com";
    $subject = "New Contact Form Submission";

    $body = "
    <html>
    <head>
      <title>Contact Form Submission</title>
      <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .email-container { max-width: 600px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; }
        h2 { color: #333; }
        p { color: #555; line-height: 1.5; }
        .label { font-weight: bold; color: #333; }
        .message-box { background: #f0f0f0; padding: 10px; border-radius: 5px; }
      </style>
    </head>
    <body>
      <div class='email-container'>
        <h2>New Contact Form Submission</h2>
        <p><span class='label'>Name:</span> {$name}</p>
        <p><span class='label'>Email:</span> {$email}</p>
        <p><span class='label'>Message:</span></p>
        <div class='message-box'>{$message}</div>
      </div>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: {$name} <{$email}>\r\n";
    $headers .= "Reply-To: {$email}\r\n";

    if(mail($to, $subject, $body, $headers)){
        echo "Thank you! Your message has been sent.";
    } else {
        echo "Oops! Something went wrong, please try again later.";
    }
}
?>

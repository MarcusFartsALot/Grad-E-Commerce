<?php
include '_base.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$message = '';

if (is_post() && isset($_POST['send_reset'])) {
    $gmail = req('gmail');
    $stm = $conn->prepare("SELECT * FROM users WHERE gmail = ?");
    $stm->execute([$gmail]);
    $user = $stm->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(20));
        $conn->prepare("UPDATE users SET reset_token=? WHERE user_id=?")
            ->execute([$token, $user['user_id']]);

        // send email
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'alextanchunhao@gmail.com';
        $mail->Password = 'henahtmkovhjjgrf';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('alextanchunhao@gmail.com', 'Reset Password');
        $mail->addAddress($gmail);

        $reset_link = "http://localhost/PHPASS/app/reset_password.php?token=" . $token;
        $mail->isHTML(true);
        $mail->Subject = "Reset Password";
        $mail->Body = "Click to reset your password: <a href='$reset_link'>$reset_link</a>";

        $mail->send();
        $message = "Reset link sent to your email.";
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/forgot_reset.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Forgot Password</h2>
            <p>Enter your email to receive a password reset link.</p>
            <?php if($message) echo "<p class='message'>$message</p>"; ?>
            <form method="post">
                <input type="email" name="gmail" placeholder="Enter your email" required>
                <button type="submit" name="send_reset">Send Reset Link</button>
            </form>
            <p><a href="login_form.php">Back to login</a></p>
        </div>
    </div>
</body>
</html>

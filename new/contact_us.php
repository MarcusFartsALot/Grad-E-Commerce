<?php
require '_base.php';
if (is_post()) {
    $to = "yongss-wm22@student.tarc.edu.my";
    $user_email = test_input(post('_user_email'));
    $subject = test_input(post('_subject'));
    $user_message = test_input(post('_message'));
    $message = "User Email: " . $user_email . "\n\nMessage:\n" . $user_message;
    $headers = "From: your_email@gmail.com";

    $status_msg = "";

    if (mail($to, $subject, $message, $headers)) {
        $status = "success";
        $status_msg = "Email sent successfully!";
    } else {
        $status = "error";
        $status_msg = "Failed to send email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="./assets/css/contact_us.css">
</head>

<?php include 'components/header.php'; ?>

<body>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

    </head>

    <div id="whole">
        <div id="contact_us_div">
            <div id="contact_container">


                <div id="contact_form">
                    <h1>Contact Us</h1>
                    <p>We appreciate your interest in our services.
                        For any inquiries, feedback, or support requests,
                        please complete the contact form below.
                        Our team is committed to responding promptly and ensuring
                        that your experience with us is seamless and efficient.
                    </p>
                    <form method="post">
                        Your Email: <?php html_text('_user_email'); ?>
                        Subject: <?php html_text('_subject'); ?>
                        Message:
                        <textarea id="_message" name="_message"></textarea>
                        <button type="submit">Send</button>
                        <?php if (!empty($status_msg)) : ?>
                            <div class="<?= $status ?>">
                                <?= $status_msg ?>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>


                <div id="contact_map">
                    <h2>Our Store Location</h2>
                    <div style="position:relative; width:100%; height:0; padding-bottom:56.25%;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.5378121733747!2d101.72398217611583!3d3.2152551967599208!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc3843bfb6a031%3A0x2dc5e067aae3ab84!2sTunku%20Abdul%20Rahman%20University%20of%20Management%20and%20Technology%20(TAR%20UMT)!5e0!3m2!1sen!2smy!4v1763288049318!5m2!1sen!2smy"
                            style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<?php include 'components/footer.php'; ?>

</html>
<style>
    body {
        background-color: #111;
        color: #eee;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }

    #whole {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        height: 100vh;
    }

    #contact_us_div {
        background-color: #1c1c1c;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
        padding: 40px;
        width: 100%;
        max-width: 1200px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }


    #contact_container {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
    }


    #contact_form,
    #contact_map {
        flex: 1 1 400px;
    }

    #contact_map iframe {
        width: 100%;
        height: 100%;
        min-height: 400px;
        border-radius: 8px;
    }


    #contact_us_div p {
        font-size: 15px;
        line-height: 1.6;
        color: #ccc;
        margin-bottom: 20px;
    }

    #contact_us_div form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    #contact_us_div input[type="text"],
    #contact_us_div textarea {
        background-color: #222;
        border: 1px solid #333;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        color: #eee;
        width: 100%;
        box-sizing: border-box;
        resize: vertical;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    #contact_us_div input[type="text"]:focus,
    #contact_us_div textarea:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 8px #0d6efd44;
    }

    textarea#_message {
        height: 200px;
        min-height: 150px;
        max-height: 400px;
        resize: none;
    }


    #contact_us_div button {
        background-color: #0d6efd;
        border: none;
        border-radius: 8px;
        color: #fff;
        font-size: 16px;
        padding: 14px;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
    }

    #contact_us_div button:hover {
        background-color: #084cdf;
        transform: translateY(-2px);
    }

    .success {
        background: #d4f8d4;
        color: #0a7a0a;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        border: 1px solid #7fdc7f;
    }

    .error {
        background: #ffd6d6;
        color: #b30000;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        border: 1px solid #ff9b9b;
    }
</style>
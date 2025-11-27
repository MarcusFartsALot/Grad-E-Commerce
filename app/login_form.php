<?php
include_once '_base.php';

if (is_post() && isset($_POST['login'])) {
    $gmail = req('gmail');
    $password = req('password');

    // Validate email
    if ($gmail == '') {
        $_err['gmail'] = 'Required';
    } elseif (!is_email($gmail)) {
        $_err['gmail'] = 'Invalid email';
    }

    // Validate password
    if ($password == '') {
        $_err['password'] = 'Required';
    }

    // Attempt login if no validation errors
    if (!$_err) {
        $stm = $conn->prepare("SELECT * FROM users WHERE gmail = ?");
        $stm->execute([$gmail]);
        $user = $stm->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_email'] = $user['gmail'];
            $_SESSION['name'] = $user['full_name'] ?? $user['username'];
            $_SESSION['user_role'] = strtolower($user['role']);
            $_SESSION['profile_image'] = $user['profile_image'] ?? 'default.jpg';

            temp('info', "Welcome, $_SESSION[name]");

            // Redirect based on role
            switch ($_SESSION['user_role']) {
                case 'admin':
                    redirect(BASE_URL . 'user/employees_home.php');
                    break;
                case 'customer':
                    redirect(BASE_URL . 'home.php');
                    break;
                default:
                    $_err['password'] = 'Unauthorized role access';
            }
        } else {
            $_err['password'] = 'Email or password not matched';
        }
    }
}

// ----------------------------------------------------------------------------
// SIGNUP
if (is_post() && isset($_POST['signup'])) {
    $gmail = req('gmail');
    $password = req('password');

    if ($gmail == '') {
        $_err['gmail'] = 'Required';
    } elseif (!is_email($gmail)) {
        $_err['gmail'] = 'Invalid email';
    } else {
        // Check if user exists
        $stm = $conn->prepare("SELECT * FROM users WHERE gmail = ?");
        $stm->execute([$gmail]);
        if ($stm->fetch()) {
            $_err['gmail'] = 'Email already registered';
        }
    }

    if ($password == '') {
        $_err['password'] = 'Required';
    }

    if (!$_err) {
        // Hash password and insert user
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stm = $conn->prepare("INSERT INTO users (gmail, password, role) VALUES (?, ?, 'customer')");
        $stm->execute([$gmail, $hashed]);
        temp('info', 'Account created successfully');
        redirect(BASE_URL . 'login_form.php');
    }
}

// ----------------------------------------------------------------------------

$_title = 'Login';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/login.css">
    <script src="js/login.js" defer></script>
</head>

<body>
    <div class="blur-bg-overlay"></div>
    <div class="login-form">
        <a class="close-btn" href="<?= BASE_URL ?>home.php"><i class="fa-solid fa-xmark"></i></a>

        <!-- LOGIN FORM -->
        <div class="form-box login">
            <div class="form-details">
                <h2>Welcome Back</h2>
                <p>Please log in using your personal information to stay connected with us.</p>
            </div>

            <div class="form-content">
                <h2>LOGIN</h2>

                <!-- Show error if login failed -->
                <?php if (!empty($error_msg)): ?>
                    <p class="error-msg" style="color:red;"><?= $error_msg ?></p>
                <?php endif; ?>

                <form method="post">
                    <div class="input-field">
                        <?= html_text('gmail', 'required') ?>
                        <label>Email</label>
                        <?= err('gmail') ?>
                    </div>

                    <div class="input-field">
                        <?= html_password('password', 'required') ?>
                        <label>Password</label>
                        <?= err('password') ?>
                    </div>

                    <a href="forgot_password.php" class="forgot-pass-link">Forgot password?</a>
                    <button type="submit" name="login">Log In</button>
                </form>

                <div class="bottom-link">
                    Don't have an account?
                    <a href="#" id="signup-link">Signup</a>
                </div>
            </div>
        </div>

        <!-- SIGNUP FORM -->
        <div class="form-box signup">
            <div class="form-details">
                <h2>Create Account</h2>
                <p>To become a part of our community, please sign up using your personal information.</p>
            </div>

            <div class="form-content">
                <h2>SIGNUP</h2>
                <form method="post">
                    <div class="input-field">
                        <?= html_text('gmail', 'required') ?>
                        <label>Enter your email</label>
                        <?= err('gmail') ?>
                    </div>

                    <div class="input-field">
                        <?= html_password('password', 'required') ?>
                        <label>Create password</label>
                        <?= err('password') ?>
                    </div>

                    <div class="policy-text">
                        <input type="checkbox" id="policy" required>
                        <label for="policy">
                            I agree to the
                            <a href="#" class="option">Terms & Conditions</a>
                        </label>
                    </div>

                    <button type="submit" name="signup">Sign Up</button>
                </form>

                <div class="bottom-link">
                    Already have an account?
                    <a href="#" id="login-link">Login</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
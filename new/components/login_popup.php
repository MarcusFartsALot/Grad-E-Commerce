<?php
$error_msg = "";

// Handle login form submission safely
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['gmail'], $_POST['password'])) {
    $gmail = trim($_POST['gmail']);
    $password = trim($_POST['password']);

    // Fetch user by Gmail
    $stmt = $conn->prepare("SELECT * FROM users WHERE gmail = ?");
    $stmt->execute([$gmail]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify user credentials
    if ($user && password_verify($password, $user['password'])) {

        // Save user info to session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_email'] = $user['gmail'];
        $_SESSION['name'] = $user['full_name'] ?? $user['username'];
        $_SESSION['user_role'] = strtolower($user['role']); // unified key name
        $_SESSION['profile_image'] = $user['profile_image'] ?? 'default.jpg';

        // Redirect based on user role
        switch ($_SESSION['user_role']) {
            case 'admin':
            case 'manager':
            case 'staff':
                header("Location: shared/employees_home.php");
                exit;
            case 'customer':
                header("Location: home.php");
                exit;
            default:
                $error_msg = "Unauthorized role access.";
        }
    } else {
        $error_msg = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Login</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="js/login.js" defer></script>
</head>

<body>
    <div class="blur-bg-overlay"></div>
    <div class="form-popup">
        <span class="close-btn material-symbols-rounded"><i class="fa-solid fa-xmark"></i></span>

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

                <form method="POST">
                    <div class="input-field">
                        <input type="email" name="gmail" required>
                        <label>Email</label>
                    </div>

                    <div class="input-field">
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>

                    <a href="#" class="forgot-pass-link">Forgot password?</a>
                    <button type="submit">Log In</button>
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
                <form action="signup.php" method="POST">
                    <div class="input-field">
                        <input type="email" name="gmail" required>
                        <label>Enter your email</label>
                    </div>

                    <div class="input-field">
                        <input type="password" name="password" required>
                        <label>Create password</label>
                    </div>

                    <div class="policy-text">
                        <input type="checkbox" id="policy" required>
                        <label for="policy">
                            I agree to the
                            <a href="#" class="option">Terms & Conditions</a>
                        </label>
                    </div>

                    <button type="submit">Sign Up</button>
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
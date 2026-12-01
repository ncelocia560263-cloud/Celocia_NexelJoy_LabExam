
<?php
include 'db.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check required fields
    if (empty($full_name) || empty($email) ||
        empty($password) || empty($confirm_password)) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

   } elseif (strlen($password) < 8) {
    $message = "Password must be at least 8 characters.";
    $messageType = "error";
    } elseif (!preg_match('/[A-Z]/', $password)) {
    $message = "Password must contain at least one uppercase letter.";
    $messageType = "error";
    } elseif (!preg_match('/[a-z]/', $password)) {
    $message = "Password must contain at least one lowercase letter.";
    $messageType = "error";
    } elseif (!preg_match('/[0-9]/', $password)) {
    $message = "Password must contain at least one number.";
    $messageType = "error";
    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $messageType = "error";

    } else {

        // Check if email already exists
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "Email is already registered.";
            $messageType = "error";

        } else {

            // Securely hash the password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $full_name,
                $email,
                $hashed_password
            );

            if ($stmt->execute()) {
                $message = "Registration successful! You can now log in.";
                $messageType = "success";
            } else {
                $message = "Something went wrong. Please try again.";
                $messageType = "error";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tala | Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">

    <!-- LEFT SIDE -->
    <div class="brand-panel">

        <div class="brand">
            <span class="brand-star">✦</span>
            <span>Tala</span>
        </div>

        <div class="constellation">
            <svg viewBox="0 0 440 360">
                <polyline points="40,270 110,200 190,225 235,130 330,105 385,40"
                    fill="none" stroke="#6f79c4" stroke-width="1.5"/>
                <line x1="190" y1="225" x2="295" y2="285"
                    stroke="#6f79c4" stroke-width="1.5"/>

                <g fill="white" font-size="27">
                    <text x="29" y="279">✦</text>
                    <text x="99" y="209">✦</text>
                    <text x="179" y="234">✦</text>
                    <text x="224" y="139">✦</text>
                    <text x="319" y="114">✦</text>
                    <text x="285" y="294">✦</text>
                </g>

                <text x="350" y="60" fill="#f2c14e"
                    font-size="55">✦</text>
            </svg>
        </div>

        <div class="brand-message">
            <h1>Start with one star.</h1>
            <p>Set up your Tala account in under a minute.</p>
        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="form-panel">

        <div class="form-content">

            <h2>Create account</h2>
            <p class="subtitle">All fields are required.</p>

            <?php if (!empty($message)): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name"
                        name="full_name"
                        placeholder="Nexel P. Celocia"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email"
                        name="email"
                        placeholder="name@example.com"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-box">
                        <input type="password" id="password"
                            name="password"
                            placeholder="Create a password"
                            minlength="8" required>

                        <button type="button"
                            class="show-password"
                            onclick="togglePassword('password', this)">
                            Show
                        </button>
                    </div>
                </div>

                <div class="password-rules">
                    <span>☆ &nbsp;8 or more characters</span>
                    <span>☆ &nbsp;One uppercase letter</span>
                    <span>☆ &nbsp;One lowercase letter</span>
                    <span>☆ &nbsp;One number</span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        Confirm password
                    </label>

                    <div class="password-box">
                        <input type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Type it again"
                            required>

                        <button type="button"
                            class="show-password"
                            onclick="togglePassword('confirm_password', this)">
                            Show
                        </button>
                    </div>
                </div>

                <button type="submit" class="primary-button">
                    Create account
                </button>

            </form>

            <p class="switch-link">
                Already have an account?
                <a href="login.php">Log in</a>
            </p>

        </div>

    </div>

</div>

<script>
function togglePassword(id, button) {
    const field = document.getElementById(id);

    if (field.type === "password") {
        field.type = "text";
        button.textContent = "Hide";
    } else {
        field.type = "password";
        button.textContent = "Show";
    }
}
</script>

</body>
</html>


<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, full_name, email, password
             FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];

                header("Location: dashboard.php");
                exit();

            } else {
                $message = "Incorrect email or password.";
            }

        } else {
            $message = "Incorrect email or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tala | Log In</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="auth-container">

    <!-- LEFT BRAND PANEL -->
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
            <h1>Welcome back.</h1>
            <p>Your account is right where you left it.</p>
        </div>

    </div>

    <!-- RIGHT LOGIN PANEL -->
    <div class="form-panel">

        <div class="form-content">

            <h2>Log in</h2>

            <p class="subtitle">
                Enter your email and password to continue.
            </p>

            <?php if (!empty($message)): ?>
                <div class="message error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="email">Email address</label>

                    <input type="email"
                        id="email"
                        name="email"
                        placeholder="name@example.com"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-box">

                        <input type="password"
                            id="password"
                            name="password"
                            placeholder="Your password"
                            required>

                        <button type="button"
                            class="show-password"
                            onclick="togglePassword('password', this)">
                            Show
                        </button>

                    </div>
                </div>

                <button type="submit" class="primary-button">
                    Log in
                </button>

            </form>

            <p class="switch-link">
                New to Tala?
                <a href="register.php">Create an account</a>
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


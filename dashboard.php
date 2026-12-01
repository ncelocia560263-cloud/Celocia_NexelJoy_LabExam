
<?php
session_start();

// Prevent users from accessing the dashboard without logging in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tala | Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="form-content">
        <h2>Welcome to Tala!</h2>

        <p>
            Hello,
            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
        </p>

        <p>You are successfully logged in.</p>

        <a href="logout.php">Log out</a>
    </div>

</body>
</html>

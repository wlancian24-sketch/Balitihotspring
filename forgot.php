<?php
session_start();

$users_file = "users.json";
if (file_exists($users_file)) {
    $users = json_decode(file_get_contents($users_file), true);
} else {
    $users = [];
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);

    $found = false;
    foreach ($users as &$user) {
        if ($user['username'] === $username) {
            $found = true;
            // Reset password to "newpassword123" (you can let user choose instead)
            $user['password'] = password_hash("newpassword123", PASSWORD_DEFAULT);
            file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT));
            $message = "Password has been reset to <b>newpassword123</b>. Please log in and change it.";
            break;
        }
    }

    if (!$found) {
        $message = "Username not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Forgot Account</h2>
    <?php if ($message): ?>
        <div class="info"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Enter your username:</label>
            <input type="text" name="username" required>
        </div>
        <button type="submit" class="btn">Reset Password</button>
    </form>
    <p style="margin-top:15px;"><a href="index.php">Back to Login</a></p>
</div>
</body>
</html>
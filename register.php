<?php
session_start();

$users_file = "users.json";
$users = [];
if (file_exists($users_file)) {
    $json_data = file_get_contents($users_file);
    $users = json_decode($json_data, true);
    if (!is_array($users)) $users = [];
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $store_plain = isset($_POST['store_plain']) ? true : false; // checkbox

    if ($username === '' || $password === '') {
        $error = "Username and password are required.";
    } else {
        // Check duplicate
        $exists = false;
        foreach ($users as $u) {
            if (isset($u['username']) && $u['username'] === $username) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "Username already exists.";
        } else {
            // Create user record
            $new_user = [
                'username' => $username,
                // hashed password for authentication
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            // ONLY add plain_password field if requested (insecure)
            if ($store_plain) {
                $new_user['plain_password'] = $password;
            }

            $users[] = $new_user;
            file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);
            $success = "User '{$username}' created successfully.";
            // optionally redirect to login
            // header("Location: index.php");
            // exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width:420px; margin:40px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 8px 20px rgba(0,0,0,0.08); }
        .form-group { margin-bottom:12px; }
        label { display:block; margin-bottom:6px; }
        input[type="text"], input[type="password"] { width:100%; padding:8px; border-radius:6px; border:1px solid #ccc; }
        .btn { background:#007bff; color:white; padding:8px 12px; border:none; border-radius:6px; cursor:pointer; }
        .note { font-size:13px; color:#555; margin-top:8px; }
        .danger { color:#a00; }
        .success { color:#0a7; }
    </style>
</head>
<body>
<div class="container">
    <h2>Create Account</h2>

    <?php if ($error): ?>
        <div class="danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label><input type="checkbox" name="store_plain"> Store plain password (admin can view it) <span class="danger"> — insecure</span></label>
        </div>

        <button type="submit" class="btn">Create</button>
    </form>

    <p class="note">If you check <strong>Store plain password</strong>, the password will be saved in plain text inside <code>users.json</code> and visible to anyone who can access that file or the admin dashboard. This is not recommended for production.</p>

    <p style="margin-top:12px;"><a href="index.php">Back to Login</a></p>
</div>
</body>
</html>

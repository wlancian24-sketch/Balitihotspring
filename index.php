<?php
session_start();

// 🔹 Handle logout request
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

$users_file = "users.json";
if (file_exists($users_file)) {
    $users = json_decode(file_get_contents($users_file), true);
} else {
    $users = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $found = false;
    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            $found = true;
            break;
        }
    }

    if ($found) {
        $_SESSION['logged_in'] = true;
        $_SESSION['role'] = "user";
        $_SESSION['username'] = $username;

        foreach ($users as $index => $userData) {
            if ($userData['username'] === $username) {
                $_SESSION['user_id'] = $index + 1;
                break;
            }
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $error_message = "Invalid username or password.";
    }
}

$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login | Baliti Hot Spring Resort</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: url("baliti.webp") no-repeat center center fixed;
            background-size: cover;
            font-family: "Poppins", sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        /* 🌟 Glowing Title 🌟 */
        .title {
            font-size: 60px;
            font-weight: 900;
            text-transform: uppercase;
            text-align: center;
            color: #00eaff;
            text-shadow:
                0 0 5px #00eaff,
                0 0 10px #00eaff,
                0 0 20px #00eaff,
                0 0 40px #00b3ff,
                0 0 80px #0099ff,
                0 0 90px #0077ff;
            animation: glowPulse 2s ease-in-out infinite alternate;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        @keyframes glowPulse {
            0% {
                text-shadow:
                    0 0 5px #00eaff,
                    0 0 10px #00eaff,
                    0 0 20px #00eaff,
                    0 0 40px #00b3ff,
                    0 0 80px #0099ff,
                    0 0 90px #0077ff;
            }
            100% {
                text-shadow:
                    0 0 10px #80f7ff,
                    0 0 20px #80f7ff,
                    0 0 40px #80f7ff,
                    0 0 80px #00eaff,
                    0 0 100px #00c3ff,
                    0 0 120px #0077ff;
            }
        }

        .container {
            background: rgba(255,255,255,0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
            backdrop-filter: blur(6px);
        }

        .login-form h2 {
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0077ff;
            box-shadow: 0 0 8px rgba(0,119,255,0.4);
            outline: none;
        }

        .btn {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #1d4ed8;
            transform: scale(1.03);
        }

        .forgot-link, .admin-link {
            margin-top: 10px;
        }

        .forgot-link a, .admin-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: bold;
        }

        .forgot-link a:hover, .admin-link a:hover {
            text-decoration: underline;
        }

        .logout-btn {
            background-color: #dc2626;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .logout-btn:hover {
            background-color: #b91c1c;
        }

        footer.developer {
            position: absolute;
            bottom: 10px;
            color: white;
            text-shadow: 0 0 5px #00eaff;
        }

        footer.developer a {
            color: #00eaff;
            text-decoration: none;
        }

        footer.developer a:hover {
            text-decoration: underline;
        }

        .glow-title {
  text-align: center;
  font-size: 60px;
  font-weight: 900;
  color: #00e5ff;
  text-shadow:
    0 0 10px #00e5ff,
    0 0 20px #00e5ff,
    0 0 30px #00e5ff,
    0 0 40px #ff4500,
    0 0 70px #ff4500,
    0 0 80px #ff4500,
    0 0 100px #ff4500;
  animation: steamGlow 3s ease-in-out infinite alternate;
  letter-spacing: 3px;
  margin-bottom: 25px;
}

/* 🔥 Hot water steam-like animation */
@keyframes steamGlow {
  0% {
    text-shadow:
      0 0 10px #00e5ff,
      0 0 20px #00e5ff,
      0 0 30px #00e5ff,
      0 0 40px #ff6a00,
      0 0 70px #ff6a00;
    transform: scale(1);
  }
  100% {
    text-shadow:
      0 0 15px #66ffff,
      0 0 25px #66ffff,
      0 0 35px #ff7b00,
      0 0 80px #ff7b00,
      0 0 120px #ff7b00;
    transform: scale(1.03);
  }
}
    </style>
</head>
<body>

    <h1 class="glow-title">BALITI HOT SPRING RESORT</h1>

    <div class="container">
        <?php if (!$is_logged_in): ?>
            <div class="login-form">
                <h2>User Login</h2>
             
                <?php if (isset($error_message)): ?>
                    <div class="error" style="color:red; margin-bottom:10px;"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <form action="index.php" method="POST">
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>

                <div class="forgot-link">
                    <a href="forgot.php">Forgot Account?</a>
                </div>

                <p style="margin-top:15px;">Don't have an account?</p>
                <a href="register.php" class="btn" style="margin-top:10px;">Create Account</a>

                <div class="admin-link" style="margin-top:15px;">
                    <a href="admin_login.php">Admin Login</a>
                </div>
            </div>
        <?php else: ?>
            <div class="welcome-section">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p>You are logged in as <b>User</b>.</p>
                <a href="index.php?logout=1" class="logout-btn">Logout</a>
            </div>
        <?php endif; ?>
    </div>

    <footer class="developer">
        Developed by <a href="https://www.facebook.com/galaJuan24" target="_blank">Wencel B. Lancian</a>
    </footer>
</body>
</html>
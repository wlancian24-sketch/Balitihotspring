<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);

        echo "<script>alert('✅ Message sent successfully!'); window.location='contact.php';</script>";
        exit;
    } else {
        echo "<script>alert('⚠️ Please fill out all fields.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Baliti Hot Spring</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: url("baliti.webp") no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 40px;
            margin: 0;
        }

        .contact-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(6px);
            width: 90%;
            max-width: 600px;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1 {
            color: #1e3a8a;
            margin-bottom: 1.5rem;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        input, textarea {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            width: 100%;
        }

        textarea {
            resize: none;
            height: 120px;
        }

        button {
            background: #1e3a8a;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover {
            background: #153e75;
        }

        .back-btn {
            display: inline-block;
            margin-top: 1.5rem;
            background: #4b5563;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: #374151;
        }

        footer {
            margin-top: 20px;
            color: #333;
            font-size: 14px;
        }

        a {
            color: #1e3a8a;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <h1>Contact Us</h1>
        <p>We’d love to hear from you! Please fill out the form below:</p>

        <form method="post" action="contact.php">
            <input name="name" required placeholder="Full name">
            <input name="email" type="email" required placeholder="Email address">
            <textarea name="message" required placeholder="Your message"></textarea>
            <button type="submit">Send Message</button>
        </form>

        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <footer>
        Developed by <a href="https://www.facebook.com/galaJuan24" target="_blank">Wencel B. Lancian</a>
    </footer>
</body>
</html>

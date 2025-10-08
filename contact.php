<?php
session_start();
require 'db_connect.php';

$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? '';

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO contact_messages (user_id, name, email, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $email, $message]);

    echo "<script>alert('✅ Message sent successfully!'); window.location='contact.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact | Baliti Hot Spring Resort</title>
<link rel="stylesheet" href="style.css">
<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }

body {
  background: none;
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 0;
}

/* Navbar */
nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #1e3a8a;
  padding: 12px 25px;
  color: white;
  width: 100%;
  position: fixed;
  top: 0;
  left: 0;
}

nav .logo a {
  color: white;
  text-decoration: none;
  font-size: 22px;
  font-weight: bold;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 20px;
}

.nav-links a {
  color: white;
  text-decoration: none;
  font-weight: bold;
}

.nav-right {
  display: flex;
  gap: 10px;
}

.account-btn, .logout-btn {
  padding: 8px 12px;
  border-radius: 6px;
  text-decoration: none;
  color: white;
  font-weight: bold;
}

.account-btn { background-color: #2563eb; }
.logout-btn { background-color: #dc2626; }

.account-btn:hover { background-color: #1d4ed8; }
.logout-btn:hover { background-color: #b91c1c; }

/* Background */
.background {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  grid-template-rows: repeat(2, 1fr);
  gap: 5px;
  z-index: -1;
  padding: 10px;
}

.background img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 10px;
  filter: brightness(0.85);
  transition: transform 0.3s ease;
}

.background img:hover {
  transform: scale(1.05);
}

/* Contact Section */
.contact-wrapper {
  margin-top: 120px;
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  width: 90%;
  max-width: 800px;
}

h1 {
  text-align: center;
  color: #1e3a8a;
}

form {
  display: flex;
  flex-direction: column;
  gap: 15px;
  margin-top: 20px;
}

input, textarea {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  width: 100%;
}

textarea {
  resize: vertical;
  min-height: 100px;
}

button {
  background: #2563eb;
  color: white;
  padding: 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}

button:hover {
  background: #1d4ed8;
}

/* Replies */
.message-container {
  margin-top: 30px;
}

.reply-box {
  background: #f3f4f6;
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 15px;
  border-left: 5px solid #2563eb;
}

.reply-box h3 {
  color: #1e3a8a;
  margin-top: 0;
}

.admin-reply {
  background: #e0f2fe;
  border-left: 4px solid #2563eb;
  padding: 10px;
  border-radius: 6px;
  margin-top: 10px;
}

.new-reply {
  color: red;
  font-weight: bold;
  margin-left: 5px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="logo"><a href="#">BalitiHotSpring</a></div>
  <ul class="nav-links">
    <li><a href="dashboard.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-right">
    <a href="my_account.php" class="account-btn">My Account</a>
    <a href="index.php?logout=1" class="logout-btn">Logout</a>
  </div>
</nav>

<!-- BACKGROUND IMAGES -->
<div class="background">
  <img src="mainit4.jpg" alt="Mainit 4">
  <img src="mainit3.jpg" alt="Mainit 3">
</div>

<!-- CONTACT SECTION -->
<div class="contact-wrapper">
  <h1>Contact Us</h1>
  <form method="POST">
    <input name="name" placeholder="Full Name" required>
    <input name="email" type="email" placeholder="Email" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>

  <div class="message-container">
    <h2>Your Messages & Admin Replies</h2>
    <?php
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        $messages = $stmt->fetchAll();

        if ($messages) {
            foreach ($messages as $msg) {
                echo "<div class='reply-box'>";
                echo "<h3>Your Message:</h3>";
                echo "<p>" . htmlspecialchars($msg['message']) . "</p>";

                if (!empty($msg['reply'])) {
                    echo "<div class='admin-reply'>";
                    echo "<b>Admin Reply:</b> " . htmlspecialchars($msg['reply']);
                    if ($msg['user_seen'] == 0) {
                        echo " <span class='new-reply'>(NEW)</span>";
                    }
                    echo "</div>";

                    // Mark as seen
                    if ($msg['user_seen'] == 0) {
                        $pdo->prepare("UPDATE contact_messages SET user_seen = 1 WHERE id = ?")->execute([$msg['id']]);
                    }
                } else {
                    echo "<p style='color:gray;'><i>No reply yet.</i></p>";
                }

                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center;'>No messages yet.</p>";
        }
    } else {
        echo "<p style='text-align:center;'>Please log in to see your messages.</p>";
    }
    ?>
  </div>

  <!-- Back Button -->
  <div style="text-align:center; margin-top:20px;">
    <a href="dashboard.php" class="back-btn" style="background:#2563eb; padding:10px 16px; color:white; text-decoration:none; border-radius:8px;">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>

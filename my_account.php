<?php
session_start();
require 'db_connect.php'; // connect to your database

// Ensure user is logged in
if (!isset($_SESSION['username']) && !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_identifier = $_SESSION['user_id'] ?? $_SESSION['username'];

// Fetch user's bookings
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? OR name = ? ORDER BY id DESC");
$stmt->execute([$user_identifier, $user_identifier]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Account</title>
<link rel="stylesheet" href="style.css">
<style>
    * { box-sizing: border-box; font-family: Arial, sans-serif; }

body {
  background: none;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

/* Navbar styling same as dashboard */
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

.booking-wrapper {
  display: flex;
  flex-direction: column;
  gap: 30px;
  align-items: center;
  padding: 25px;
  margin-top: 100px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  background: white;
  width: 90%;
  max-width: 1000px;
}

/* Booking history table */
table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}

th, td {
  border-bottom: 1px solid #ddd;
  padding: 10px;
}

th {
  background-color: #2563eb;
  color: white;
}

.status {
  font-weight: bold;
  border-radius: 5px;
  padding: 5px 8px;
  display: inline-block;
}

.status.Pending { background-color: #facc15; color: #000; }
.status.Accepted { background-color: #16a34a; color: #fff; }
.status.Declined { background-color: #dc2626; color: #fff; }

/* Background same as dashboard */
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

/* Back to dashboard button */
.back-btn {
  padding: 10px 16px;
  background-color: #2563eb;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  text-decoration: none;
  font-weight: bold;
}

.back-btn:hover {
  background-color: #1d4ed8;
}
</style>
</head>
<body>

<div class="page-wrapper">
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
</div>

<div class="background">
  <img src="mainit4.jpg" alt="Mainit 4">
  <img src="mainit3.jpg" alt="Mainit 3">
</div>

<div class="booking-wrapper">
  <h2>My Booking History</h2>

  <?php if (count($bookings) > 0): ?>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Tour Type</th>
        <th>Guests</th>
        <th>Total (₱)</th>
        <th>Payment Method</th>
        <th>Payment Status</th>
        <th>Booking Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($bookings as $index => $b): ?>
      <tr>
        <td><?= $index + 1 ?></td>
        <td><?= htmlspecialchars($b['tour_type']) ?></td>
        <td><?= htmlspecialchars($b['guests']) ?></td>
        <td><?= htmlspecialchars($b['total']) ?></td>
        <td><?= htmlspecialchars($b['payment_method']) ?></td>
        <td><?= htmlspecialchars($b['payment_status'] ?? 'Pending') ?></td>
        <td><span class="status <?= htmlspecialchars($b['status']) ?>"><?= htmlspecialchars($b['status'] ?? 'Pending') ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p style="text-align:center; color:#333;">You don’t have any bookings yet.</p>
  <?php endif; ?>

  <!-- ✅ Back to Dashboard Button -->
  <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>

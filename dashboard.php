<?php
session_start();
require 'db_connect.php'; // connect to your database

// Always define user_id first to avoid undefined variable warnings
$user_id = $_SESSION['user_id'] ?? ($_SESSION['username'] ?? null);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // TOUR BOOKING
    if (isset($_POST['book'])) {
        $name = $_POST['name'] ?? $_SESSION['username'];
        $tourType = $_POST['tourType'];
        $guests = $_POST['guests'];
        $total = $_POST['total'];
        $payment_method = $_POST['payment_method'];

        if ($user_id) {
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, name, tour_type, guests, total, payment_method, payment_status)
                                   VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->execute([$user_id, $name, $tourType, $guests, $total, $payment_method]);

            echo "<script>alert('✅ Booking submitted successfully! Payment is pending if paying via GCash.');</script>";
        } else {
            echo "<script>alert('⚠️ Error: No user logged in.');</script>";
        }
    }

    // ROOM BOOKING
    if (isset($_POST['book_room'])) {
        $room_id = $_POST['room_id'];
        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'];
        $room_total = $_POST['total'];
        $room_payment = $_POST['payment_method'] ?? 'Cash';

        if ($user_id && $room_id) {
            $stmt = $pdo->prepare("INSERT INTO room_bookings (user_id, room_id, check_in, check_out, total, payment_method, payment_status, status)
                                   VALUES (?, ?, ?, ?, ?, ?, 'Pending', 'Booked')");
            $stmt->execute([$user_id, $room_id, $check_in, $check_out, $room_total, $room_payment]);

            echo "<script>alert('✅ Room booked successfully!');</script>";
        }
    }
}

// Check for new replies
if ($user_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM contact_messages WHERE user_id = ? AND user_seen = 0 AND reply IS NOT NULL");
    $stmt->execute([$user_id]);
    $newReplies = $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="style.css">
<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }
body { background: none; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
/* Navbar */
.page-wrapper nav {
  width: 100%; background-color: #1e3a8a; color: white; display: flex; justify-content: space-between; align-items: center; padding: 12px 25px; position: fixed; top: 0; left: 0; z-index: 10;
}
nav .logo a { text-decoration: none; color: white; font-weight: bold; font-size: 22px; }
.nav-links { list-style: none; display: flex; gap: 20px; margin: 0; }
.nav-links a { color: white; text-decoration: none; font-weight: bold; }
.nav-right { display: flex; gap: 10px; }
.account-btn, .logout-btn { padding: 8px 12px; border-radius: 6px; text-decoration: none; color: white; font-weight: bold; }
.account-btn { background-color: #2563eb; } .logout-btn { background-color: #dc2626; }
.account-btn:hover { background-color: #1d4ed8; } .logout-btn:hover { background-color: #b91c1c; }
/* Booking and room styles */
.booking-wrapper { display: flex; gap: 30px; align-items: flex-start; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); margin-top: 100px; }
.booking-container, .room-section { background: white; padding: 20px; border-radius: 12px; flex: 1; }
.booking-container h2, .room-section h2 { text-align: center; margin-bottom: 20px; color: #1e3a8a; }
.booking-container label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
.booking-container input, .booking-container select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px; }
.booking-container button, .book-btn { width: 100%; padding: 12px; background-color: #2563eb; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
.booking-container button:hover, .book-btn:hover:not(:disabled) { background-color: #1d4ed8; }
.book-btn:disabled { background-color: #aaa; cursor: not-allowed; }
.room-card { background: #f9f9f9; border-radius: 10px; padding: 15px; margin-bottom: 15px; color: #333; }
.room-container { background: white; padding: 20px; border-radius: 12px; margin-top: 20px; }
.room-container table { width: 100%; border-collapse: collapse; text-align: center; }
.room-container th, .room-container td { border-bottom: 1px solid #ddd; padding: 10px; }
.room-container th { background-color: #2563eb; color: white; }
.available { color: green; font-weight: bold; }
.unavailable { color: red; font-weight: bold; }
/* Background */
.background { position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: grid; grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, 1fr); gap: 5px; z-index: -1; padding: 10px; }
.background img { width: 100%; height: 100%; object-fit: cover; border-radius: 10px; filter: brightness(0.85); transition: transform 0.3s ease; }
.background img:hover { transform: scale(1.05); }
</style>
</head>
<body>

<!-- Navbar -->
<div class="page-wrapper">
<nav>
  <div class="logo"><a href="#">BalitiHotSpring</a></div>
  <ul class="nav-links">
    <li><a href="dashboard.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="service.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-right">
    <a href="my_account.php" class="account-btn">My Account</a>
    <a href="index.php?logout=1" class="logout-btn">Logout</a>
  </div>
</nav>
</div>

<!-- Background -->
<div class="background">
  <img src="mainit4.jpg" alt="Mainit 4">
  <img src="mainit3.jpg" alt="Mainit 3">
  <img src="mainit2.jpg" alt="Mainit 2">
  <img src="mainit1.jpg" alt="Mainit 1">
</div>

<!-- Booking Section -->
<div class="booking-wrapper">

  <!-- TOUR BOOKING -->
  <div class="booking-container">
    <h2>Tour Booking</h2>
    <form action="" method="POST">
      <input type="hidden" name="name" value="<?= htmlspecialchars($_SESSION['username']) ?>">
      <label for="tourType">Select Tour</label>
      <select id="tourType" name="tourType" required>
        <option value="">-- Select Tour --</option>
        <option value="Day Tour" data-price="50">Day Tour - ₱50 per guest</option>
        <option value="Night Tour" data-price="100">Night Tour - ₱100 per guest</option>
      </select>

      <label for="guests">Number of Guests</label>
      <input type="number" id="guests" name="guests" min="1" value="1" required>

      <label>Total (₱)</label>
      <input type="text" id="total" name="total" readonly>

      <label>Payment Method</label>
      <select id="payment_method" name="payment_method" required>
        <option value="">-- Select Payment Method --</option>
        <option value="Cash">Cash</option>
        <option value="GCash">GCash</option>
        <option value="Credit Card">Credit Card</option>
      </select>

      <div id="gcashQR" style="display:none; margin-top:10px;">
        <p>Scan this QR code to pay via GCash:</p>
        <img src="Gcash.jpg" alt="GCash QR Code" style="width:200px;">
      </div>

      <button type="submit" name="book">Confirm Booking</button>
    </form>
  </div>

  <!-- ROOM BOOKING -->
  <div class="booking-container">
    <h2>Room Booking</h2>
    <form action="" method="POST">
      <label for="room">Select Room</label>
      <select id="room" name="room_id" required>
        <option value="">-- Select Room --</option>
        <?php
        $stmt = $pdo->query("SELECT * FROM rooms WHERE status='Available'");
        while ($room = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='{$room['id']}' data-price='{$room['price']}' data-type='{$room['room_type']}'>
                    {$room['room_type']} - ₱{$room['price']} per night
                  </option>";
        }
        ?>
      </select>

      <label>Check-in Date</label>
      <input type="date" name="check_in" id="check_in" required>

      <label>Check-out Date</label>
      <input type="date" name="check_out" id="check_out" required>

      <label>Total (₱)</label>
      <input type="text" id="room_total" name="total" readonly>

      <label>Payment Method</label>
      <select id="room_payment" name="payment_method" required>
        <option value="">-- Select Payment Method --</option>
        <option value="Cash">Cash</option>
        <option value="GCash">GCash</option>
        <option value="Credit Card">Credit Card</option>
      </select>

      <div id="gcashQRRoom" style="display:none; margin-top:10px;">
        <p>Scan this QR code to pay via GCash:</p>
        <img src="Gcash.jpg" alt="GCash QR Code" style="width:200px;">
      </div>

      <button type="submit" name="book_room">Confirm Room Booking</button>
    </form>
  </div>

</div>

<!-- ROOM AVAILABILITY -->
<div class="room-section">
  <h2>Rooms</h2>
  <?php
  $stmt = $pdo->query("SELECT * FROM rooms ORDER BY id ASC");
  $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
  foreach ($rooms as $room): ?>
    <div class="room-card">
      <h3><?= htmlspecialchars($room['room_type']) ?></h3>
      <p>₱<?= htmlspecialchars($room['price']) ?> / night</p>
      <p>Status: <span class="<?= strtolower($room['status']) ?>"><?= htmlspecialchars($room['status']) ?></span></p>
      <button class="book-btn" <?= $room['status'] === 'Booked' ? 'disabled' : '' ?>>
        <?= $room['status'] === 'Booked' ? 'Unavailable' : 'Book Now' ?>
      </button>
    </div>
  <?php endforeach; ?>

  <div class="room-container">
    <h2>Room Availability</h2>
    <table>
      <thead>
        <tr>
          <th>Room Type</th>
          <th>Price (₱)</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rooms as $room): ?>
          <tr>
            <td><?= htmlspecialchars($room['room_type']) ?></td>
            <td><?= htmlspecialchars($room['price']) ?></td>
            <td class="<?= strtolower($room['status']) ?>"><?= htmlspecialchars($room['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// TOUR TOTAL CALCULATION
const tourType = document.getElementById('tourType');
const guests = document.getElementById('guests');
const totalInput = document.getElementById('total');
const payment = document.getElementById('payment_method');
const gcashQR = document.getElementById('gcashQR');

function calculateTotal() {
  const selectedOption = tourType.selectedOptions[0];
  const price = parseFloat(selectedOption.dataset.price || 0);
  const total = price * Number(guests.value);
  totalInput.value = total.toFixed(2);
}
tourType.addEventListener('change', calculateTotal);
guests.addEventListener('input', calculateTotal);
payment.addEventListener('change', () => {
  gcashQR.style.display = payment.value === "GCash" ? "block" : "none";
});

// ROOM TOTAL CALCULATION
const roomSelect = document.getElementById('room');
const checkIn = document.getElementById('check_in');
const checkOut = document.getElementById('check_out');
const roomTotal = document.getElementById('room_total');
const gcashQRRoom = document.getElementById('gcashQRRoom');
const roomPayment = document.getElementById('room_payment');

function calculateRoomTotal() {
  if (!roomSelect.value || !checkIn.value || !checkOut.value) return;
  const price = parseFloat(roomSelect.selectedOptions[0].dataset.price);
  const inDate = new Date(checkIn.value);
  const outDate = new Date(checkOut.value);
  const diffDays = (outDate - inDate) / (1000*60*60*24);
  if (diffDays > 0) roomTotal.value = (diffDays*price).toFixed(2);
  else roomTotal.value = "0.00";
}
roomSelect.addEventListener('change', calculateRoomTotal);
checkIn.addEventListener('change', calculateRoomTotal);
checkOut.addEventListener('change', calculateRoomTotal);
roomPayment.addEventListener('change', () => {
  gcashQRRoom.style.display = roomPayment.value === "GCash" ? "block" : "none";
});
</script>

</body>
</html>

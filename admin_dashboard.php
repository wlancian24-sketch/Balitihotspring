<?php

require_once __DIR__ . '/db_connect.php';

session_start();

// ✅ Only allow access if admin is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

// File path
$users_file = "users.json";

// Load users safely
$users = [];
if (file_exists($users_file)) {
    $json_data = file_get_contents($users_file);
    $users = json_decode($json_data, true);
    if (!is_array($users)) $users = [];
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_login.php");
    exit();
}

// Handle delete user (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $del_username = $_POST['delete_user'];

    // Remove the user from array
    $new_users = [];
    foreach ($users as $u) {
        if (!isset($u['username']) || $u['username'] !== $del_username) {
            $new_users[] = $u;
        }
    }

    // Save back
    file_put_contents($users_file, json_encode($new_users, JSON_PRETTY_PRINT), LOCK_EX);
    $users = $new_users;

    $message = "User '{$del_username}' has been deleted.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: url("baliti.webp") no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .admin-container {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(6px);
            width: 95%;
            max-width: 1000px;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        h1, h2 { text-align:center; margin-bottom:1rem; color:#333; }
        .logout-btn { float:right; background:#dc3545; color:white; padding:8px 14px; text-decoration:none; border-radius:5px; }
        .logout-btn:hover { background:#b02a37; }
        table { width:100%; border-collapse:collapse; margin-top:1rem; }
        table th, table td { border:1px solid #ddd; padding:10px; text-align:center; }
        table th { background:#333; color:#fff; }
        table tr:nth-child(even) { background:#f7f7f7; }
        .add-user-btn { display:inline-block; background:#007bff; color:white; padding:8px 12px; border-radius:6px; text-decoration:none; font-size:14px; margin-top:10px; }
        .add-user-btn:hover { background:#0056b3; }
        .delete-form { display:inline-block; margin:0; }
        .delete-btn { background:#dc3545; color:white; padding:6px 10px; border:none; border-radius:6px; cursor:pointer; }
        .delete-btn:hover { background:#b02a37; }
        .message { padding:8px 12px; background:#e9f7ef; color:#2d6a4f; border-radius:6px; display:inline-block; margin-bottom:10px; }
        .developer { margin-top:20px; text-align:right; color:#333; font-size:14px; }
        .note { font-size:13px; color:#555; margin-bottom:10px; }
        .action-btn {
            padding:5px 10px; border:none; border-radius:5px; cursor:pointer; margin:2px;
        }
        .accept { background:green; color:white; }
        .decline { background:orange; color:white; }
        .delete { background:red; color:white; }
        .accept:hover { background:#0b7a0b; }
        .decline:hover { background:#c78500; }
        .delete:hover { background:#b02a37; }
    </style>
    <script>
        function confirmDelete(username) {
            return confirm("Are you sure you want to delete the account '" + username + "'? This cannot be undone.");
        }
    </script>
</head>
<body>
<div class="admin-container">
    <a href="admin_dashboard.php?logout=1" class="logout-btn">Logout</a>
    <h1>Admin Dashboard</h1>

    <p>Welcome, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>! Here you can manage registered users and bookings.</p>

    <?php if (isset($message)): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="note">
        <strong>Note:</strong> Plain passwords are only visible if saved as <code>plain_password</code>. Hashed passwords cannot be revealed.
    </div>

    <!-- USERS SECTION -->
    <h2>Registered Users</h2>
    <?php if (!empty($users)): ?>
        <table>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Password (visible to admin)</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($users as $index => $user): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><?php echo htmlspecialchars($user['username'] ?? ''); ?></td>
                <td>
                    <?php
                        if (isset($user['plain_password']) && $user['plain_password'] !== '') {
                            echo htmlspecialchars($user['plain_password']);
                        } elseif (isset($user['password'])) {
                            echo "(hashed - cannot reveal)";
                        } else {
                            echo "(no password stored)";
                        }
                    ?>
                </td>
                <td>
                    <form class="delete-form" method="POST" onsubmit="return confirmDelete('<?php echo htmlspecialchars($user['username'] ?? ''); ?>')">
                        <input type="hidden" name="delete_user" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No users found yet.</p>
    <?php endif; ?>

    <a href="register.php" class="add-user-btn">+ Add New User</a>

    <!-- TOUR BOOKINGS SECTION (Day Tours) -->
    <h2>Manage Bookings</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Tour Type</th>
            <th>Guests</th>
            <th>Total (₱)</th>
            <th>Status</th>
            <th>GCash Reference</th>
            <th>Payment Status</th>
            <th>Action</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC");
        while ($booking = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$booking['id']}</td>";
            echo "<td>{$booking['name']}</td>";
            echo "<td>{$booking['tour_type']}</td>";
            echo "<td>{$booking['guests']}</td>";
            echo "<td>{$booking['total']}</td>";
            echo "<td>{$booking['status']}</td>";
            echo "<td>" . htmlspecialchars($booking['gcash_reference'] ?? 'Pending') . "</td>";
            echo "<td>" . htmlspecialchars($booking['payment_status'] ?? 'Pending') . "</td>";
            echo "<td>
                    <form method='POST' action='update_booking_status.php' style='display:inline;'>
                        <input type='hidden' name='id' value='{$booking['id']}'>
                        <button class='action-btn accept' name='status' value='Accepted'>Accept</button>
                        <button class='action-btn decline' name='status' value='Declined'>Decline</button>
                    </form>
                    <form method='POST' action='delete_booking.php' style='display:inline;'>
                        <input type='hidden' name='id' value='{$booking['id']}'>
                        <button class='action-btn delete' onclick=\"return confirm('Delete this booking?')\">Delete</button>
                    </form>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <!-- ROOM BOOKINGS SECTION -->
    <h2>Manage Room Bookings</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Room Type</th>
        <th>Check-In</th>
        <th>Check-Out</th>
        <th>Total (₱)</th>
        <th>Payment Method</th>
        <th>Payment Status</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      <?php
      $stmt = $pdo->query("SELECT * FROM room_bookings ORDER BY id DESC");
      while ($room = $stmt->fetch(PDO::FETCH_ASSOC)) {
          echo "<tr>
            <td>{$room['id']}</td>
            <td>{$room['name']}</td>
            <td>{$room['room_type']}</td>
            <td>{$room['check_in']}</td>
            <td>{$room['check_out']}</td>
            <td>{$room['total']}</td>
            <td>{$room['payment_method']}</td>
            <td>{$room['payment_status']}</td>
            <td>{$room['status']}</td>
            <td>
              <form method='POST' action='update_room_booking_status.php' style='display:inline;'>
                <input type='hidden' name='id' value='{$room['id']}'>
                <button class='action-btn accept' name='status' value='Accepted'>Accept</button>
                <button class='action-btn decline' name='status' value='Declined'>Decline</button>
              </form>
              <form method='POST' action='delete_room_booking.php' style='display:inline;'>
                <input type='hidden' name='id' value='{$room['id']}'>
                <button class='action-btn delete' onclick=\"return confirm('Delete this room booking?')\">Delete</button>
              </form>
            </td>
          </tr>";
      }
      ?>
    </table>

    <!-- ROOM AVAILABILITY SECTION -->
    <h2>Manage Room Availability</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Room Type</th>
        <th>Price (₱)</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      <?php
      $stmt = $pdo->query("SELECT * FROM rooms ORDER BY id ASC");
      while ($room = $stmt->fetch(PDO::FETCH_ASSOC)) {
          $statusColor = ($room['status'] === 'Available') ? 'green' : 'red';
          echo "<tr>";
          echo "<td>{$room['id']}</td>";
          echo "<td>{$room['room_type']}</td>";
          echo "<td>{$room['price']}</td>";
          echo "<td style='color: $statusColor; font-weight: bold;'>{$room['status']}</td>";
          echo "<td>
                  <form method='POST' action='update_room_status.php' style='display:inline;'>
                    <input type='hidden' name='id' value='{$room['id']}'>
                    <button class='action-btn accept' name='status' value='Available'>Set Available</button>
                    <button class='action-btn decline' name='status' value='Booked'>Set Booked</button>
                  </form>
                </td>";
          echo "</tr>";
      }
      ?>
    </table>

</div>

<footer class="developer">
    Developed by <a href="https://www.facebook.com/galaJuan24" target="_blank">Wencel B. Lancian</a>
</footer>
</body>
</html>

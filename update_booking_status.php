<?php
require 'db_connect.php';
session_start();

// ✅ Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// ✅ Make sure form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    // Only allow "Accepted" or "Declined"
    if (!in_array($status, ['Accepted', 'Declined'])) {
        die("Invalid status value!");
    }

    // ✅ Update booking status
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);

    // Redirect back to admin dashboard
    header("Location: admin_dashboard.php");
    exit();
} else {
    echo "Invalid request.";
}
?>

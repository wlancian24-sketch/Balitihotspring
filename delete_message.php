<?php
require 'db_connect.php';
session_start();

// ✅ Only allow access if admin is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== "admin") {
    echo "<script>alert('Unauthorized access!'); window.location='admin_login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo "<script>alert('✅ Message deleted successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('⚠️ Failed to delete message.'); window.location='admin_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('⚠️ Invalid request.'); window.location='admin_dashboard.php';</script>";
}
?>

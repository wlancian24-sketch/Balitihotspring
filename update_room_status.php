<?php
require 'db_connect.php';
session_start();

// Only admins can change room status
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE rooms SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
}

header("Location: admin_dashboard.php");
exit();
?>

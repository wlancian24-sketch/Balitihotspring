<?php
include 'db_connect.php';

$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if (!$id || !$action) {
    header('Location: admin_dashboard.php');
    exit;
}

// Fetch booking first
$stmt = $pdo->prepare("SELECT room_id, payment_status FROM bookings WHERE id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header('Location: admin_dashboard.php');
    exit;
}

$room_id = $booking['room_id'];

// Accept booking
if ($action == 'accept') {
    // Optional: only accept if payment is Paid
    if ($booking['payment_status'] === 'Paid') {
        $stmt = $pdo->prepare("UPDATE bookings SET status='Accepted' WHERE id=?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("UPDATE rooms SET status='Booked' WHERE id=?");
        $stmt->execute([$room_id]);
    } else {
        // Optionally alert admin: payment pending
        echo "<script>alert('Payment is not completed yet.'); window.location='admin_dashboard.php';</script>";
        exit;
    }
}
// Reject booking
elseif ($action == 'reject') {
    $stmt = $pdo->prepare("UPDATE bookings SET status='Rejected' WHERE id=?");
    $stmt->execute([$id]);

    $stmt = $pdo->prepare("UPDATE rooms SET status='Available' WHERE id=?");
    $stmt->execute([$room_id]);
}

header('Location: admin_dashboard.php');
exit;
?>

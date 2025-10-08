<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id']; // message ID
    $email = $_POST['email'];
    $reply_message = trim($_POST['reply_message']);

    if (empty($id) || empty($email) || empty($reply_message)) {
        echo "<script>alert('⚠️ All fields are required!'); window.history.back();</script>";
        exit;
    }

    try {
        // ✅ 1. Update reply in the database
        $stmt = $pdo->prepare("UPDATE contact_messages SET reply = ?, user_seen = 0 WHERE id = ?");
        $stmt->execute([$reply_message, $id]);

        // ✅ 2. Send email reply
        $subject = "Reply from Baliti Hot Spring Resort";
        $headers = "From: Baliti Hot Spring <no-reply@balitihotspring.com>\r\n";
        $headers .= "Reply-To: no-reply@balitihotspring.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($email, $subject, $reply_message, $headers)) {
            echo "<script>alert('✅ Reply sent and saved successfully!'); window.location='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('⚠️ Reply saved, but email could not be sent.'); window.location='admin_dashboard.php';</script>";
        }

    } catch (PDOException $e) {
        echo "<script>alert('❌ Database error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    }
}
?>

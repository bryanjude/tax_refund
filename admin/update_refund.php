<?php
include("config.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $refund_id = (int) $_POST['id'];
    $new_status = $_POST['status'];
    $old_status = $_POST['status'];
    $message = $_POST['message'];
    $user_id = (int) $_POST['user_id'];
    
    // Update refund status
    $stmt = $pdo->prepare("UPDATE refunds SET status = :status WHERE id = :id");
    $stmt->execute(['status' => $new_status, 'status' => $old_status, 'id' => $refund_id]);

    // Insert into activity_log
    $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, refund_id, message, old_status, new_status, created_at) 
                           VALUES (:user_id, :refund_id, :message, :old_status, :new_status, NOW())");
    $stmt->execute([
        'user_id' => $user_id,
        'refund_id' => $refund_id,
        'message' => "Your Refund #$refund_id: $message and is now $new_status",
        'new_status' => "Changed Refund #$refund_id status to $new_status",
        'old_status' => $new_status
    ]);

    // Redirect back to the refunds list page
    header("Location: admin.php?success=1");
    exit;
} else {
    header("Location: admin.php?error=1");
    exit;
}
?>
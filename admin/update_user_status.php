<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) $_POST['id'];
    $new_status = $_POST['statue'];

    // Update user verification status
    $stmt = $pdo->prepare("UPDATE users SET statue = :statue WHERE id = :id");
    $stmt->execute(['statue' => $new_status, 'id' => $user_id]);

    // Redirect back to user list
    header("Location: allusers.php?success=1");
    exit;
} else {
    header("Location: allusers.php?error=1");
    exit;
}




?>
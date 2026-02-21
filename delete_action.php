<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pin_id'])) {
    $pin_id = $_POST['pin_id'];
    $user_id = $_SESSION['user_id'];

    // Get image path to delete file
    $stmt = $pdo->prepare("SELECT image_path FROM pins WHERE id = ? AND user_id = ?");
    $stmt->execute([$pin_id, $user_id]);
    $pin = $stmt->fetch();

    if ($pin) {
        $image_path = $pin['image_path'];

        // Delete from database FIRST
        $stmt_delete = $pdo->prepare("DELETE FROM pins WHERE id = ?");
        if ($stmt_delete->execute([$pin_id])) {
            // Then attempt to delete file from server (fail silently if already missing)
            if (!empty($image_path) && file_exists($image_path)) {
                unlink($image_path);
            }
            $_SESSION['success'] = "Pin deleted successfully.";
        }
        else {
            $_SESSION['error'] = "Failed to delete pin from database.";
        }
    }
    else {
        $_SESSION['error'] = "Pin not found or you do not have permission to delete it.";
    }
}

// Redirect back to profile page
header("Location: profile.php");
exit();
?>

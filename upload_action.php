<?php
session_start();
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($_FILES["image"]["name"])) {
        $_SESSION['error'] = "Title and Image are required.";
        header("Location: upload.php");
        exit();
    }

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

    // Generate a unique file name
    $new_filename = uniqid('pin_', true) . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;

    $uploadOk = 1;
    $file_type = 'image'; // default to image

    // Allow certain file formats
    $allowed_image_types = ['jpg', 'png', 'jpeg', 'gif'];
    $allowed_video_types = ['mp4', 'webm'];

    if (in_array($file_extension, $allowed_image_types)) {
        // Check if image file is an actual image or fake image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            $_SESSION['error'] = "File is not an authentic image.";
            $uploadOk = 0;
        }
    }
    elseif (in_array($file_extension, $allowed_video_types)) {
        $file_type = 'video';
    // Basic MIME type check for video could go here if needed
    }
    else {
        $_SESSION['error'] = "Sorry, only JPG, JPEG, PNG, GIF, MP4 & WEBM files are allowed.";
        $uploadOk = 0;
    }

    // Check file size (e.g., limit to 50MB for videos)
    if ($_FILES["image"]["size"] > 50000000) {
        $_SESSION['error'] = "Sorry, your file is too large (max 50MB).";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        header("Location: upload.php");
        exit();
    // if everything is ok, try to upload file
    }
    else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Insert into DB
            $stmt = $pdo->prepare("INSERT INTO pins (user_id, title, description, image_path, file_type) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $title, $description, $target_file, $file_type])) {
                $_SESSION['success'] = "The file " . htmlspecialchars(basename($_FILES["image"]["name"])) . " has been uploaded.";
                header("Location: index.php");
                exit();
            }
            else {
                $_SESSION['error'] = "Sorry, there was an error saving your pin to the database.";
            }
        }
        else {
            $_SESSION['error'] = "Sorry, there was an error uploading your file.";
        }
    }
}
header("Location: upload.php");
exit();
?>

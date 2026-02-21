<?php
// update_db.php
// Run this script ONCE in your browser to add the file_type column to your existing pins table.

require 'config.php';

try {
    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM pins LIKE 'file_type'");
    if ($stmt->rowCount() > 0) {
        echo "<h1>Status: Already Updated!</h1>";
        echo "<p>The 'file_type' column already exists in the pins table.</p>";
    }
    else {
        // Add the column
        $sql = "ALTER TABLE pins ADD COLUMN file_type ENUM('image', 'video') NOT NULL DEFAULT 'image' AFTER image_path";
        $pdo->exec($sql);
        echo "<h1>Status: Success!</h1>";
        echo "<p>Successfully added 'file_type' column to the 'pins' database table.</p>";
    }

    echo "<br><a href='index.php'>Go back to Home</a>";

}
catch (PDOException $e) {
    echo "<h1>Database Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>

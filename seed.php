<?php
require 'config.php';

// Create a system user if it doesn't exist
$username = 'System';
$email = 'system@pinterestclone.local';
$password = password_hash('systempassword', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
$system_user = $stmt->fetch();

if (!$system_user) {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $password]);
    $user_id = $pdo->lastInsertId();
    echo "Created System user. <br>";
}
else {
    $user_id = $system_user['id'];
    echo "System user already exists. <br>";
}

// Array of random titles and categories for search testing
$titles = [
    'Beautiful Landscape', 'Tech Setup', 'Cute Puppy', 'Abstract Art',
    'Vintage Car', 'Modern Architecture', 'Healthy Breakfast', 'Neon City',
    'Minimalist Workspace', 'Cozy Reading Nook', 'Forest Trail', 'Ocean Waves',
    'Street Photography', 'Coffee Art', 'Mountain Peak'
];

$descriptions = [
    'nature', 'technology', 'animals', 'art', 'cars', 'architecture', 'food',
    'city', 'workspace', 'home', 'nature', 'nature', 'photography', 'food', 'nature'
];

// Insert 45 random images from picsum.photos
echo "Seeding images...<br>";
for ($i = 0; $i < 45; $i++) {
    // Generate slightly different random sizes to make the masonry layout look good
    $width = rand(400, 600);
    $height = rand(500, 900);

    // Picsum random image URL with varying sizes and a specific seed so it doesn't change every load
    $image_url = "https://picsum.photos/seed/" . rand(1, 1000) . "/$width/$height";

    $title = $titles[$i % count($titles)];
    $description = "A beautiful image related to " . $descriptions[$i % count($descriptions)];

    $stmt = $pdo->prepare("INSERT INTO pins (user_id, title, description, image_path) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$user_id, $title, $description, $image_url])) {
        echo "Inserted image: $title <br>";
    }
    else {
        echo "Failed to insert image: $title <br>";
    }
}

echo "<br><strong>Database Seeded Successfully!</strong><br>";
echo "<a href='index.php'>Go back to Home</a>";
?>

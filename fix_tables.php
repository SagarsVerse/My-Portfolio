<?php
require_once 'includes/db.php';

try {
    // Create Videos Table
    $sql_videos = "CREATE TABLE IF NOT EXISTS videos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        video_url VARCHAR(255) NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_videos);
    echo "Videos table created or already exists.\n";

    // Create Sponsored Ads Table
    $sql_ads = "CREATE TABLE IF NOT EXISTS sponsored_ads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ad_title VARCHAR(255) NOT NULL,
        ad_link VARCHAR(255),
        position ENUM('header', 'footer', 'sidebar') NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_ads);
    echo "Sponsored Ads table created or already exists.\n";

    // Self-delete
    unlink(__FILE__);
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
?>
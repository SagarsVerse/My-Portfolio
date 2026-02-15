<?php
require_once 'includes/db.php';

try {
    // Drop then Create sponsored_ads Table to be sure
    $pdo->exec("CREATE TABLE IF NOT EXISTS sponsored_ads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ad_title VARCHAR(255) NOT NULL,
        ad_link VARCHAR(255),
        position ENUM('header', 'footer', 'sidebar') NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create Videos Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS videos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        video_url VARCHAR(255) NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    echo "<h1 style='color: green; font-family: sans-serif;'>✅ SUCCESS: Sponsored Ads & Videos tables have been created!</h1>";
    echo "<p style='font-family: sans-serif;'>You can now return to your <a href='admin/manage-ads.php'>Admin Panel</a>.</p>";
    // unlink(__FILE__); // Commented out so user can verify it ran if they reload
} catch (PDOException $e) {
    echo "<h1 style='color: red; font-family: sans-serif;'>❌ ERROR: " . $e->getMessage() . "</h1>";
}
?>
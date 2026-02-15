<?php
require_once 'includes/db.php';

echo "<h1>System Health Check</h1>";

$tables = [
    'settings' => ['key_name', 'value'],
    'projects' => ['title', 'description', 'image_path'],
    'sponsored_ads' => ['ad_title', 'ad_image', 'ad_link', 'position', 'is_active'],
    'videos' => ['title', 'video_url', 'local_video', 'video_type', 'is_sponsored', 'external_link'],
    'notices' => ['title', 'message', 'is_active', 'target_pages'],
    'skills' => ['name', 'proficiency', 'category'],
    'contact_messages' => ['name', 'email', 'message']
];

foreach ($tables as $table => $columns) {
    echo "<h3>Table: $table</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE $table");
        $existing_columns = [];
        while ($row = $stmt->fetch()) {
            $existing_columns[] = $row['Field'];
        }

        $missing = array_diff($columns, $existing_columns);
        if (empty($missing)) {
            echo "<span style='color:green;'>[OK] All core columns present.</span><br>";
        } else {
            echo "<span style='color:red;'>[MISSING] " . implode(', ', $missing) . "</span><br>";
        }
    } catch (PDOException $e) {
        echo "<span style='color:red;'>[ERROR] Table does not exist!</span><br>";
    }
}

echo "<h3>Directory Checks</h3>";
$dirs = ['uploads', 'uploads/ads', 'uploads/videos', 'uploads/projects', 'assets/css', 'assets/js', 'assets/img'];
foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        echo "<span style='color:green;'>[OK] Directory $dir exists.</span><br>";
    } else {
        echo "<span style='color:red;'>[MISSING] Directory $dir is missing.</span><br>";
    }
}

echo "<h3>Critical Files Check</h3>";
$files = ['index.php', 'includes/header.php', 'includes/footer.php', 'includes/db.php', 'assets/css/main.css', 'admin/dashboard.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<span style='color:green;'>[OK] $file exists.</span><br>";
    } else {
        echo "<span style='color:red;'>[MISSING] $file is missing.</span><br>";
    }
}
?>
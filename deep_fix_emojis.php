<?php
require_once 'includes/db.php';

try {
    // Force everything to utf8mb4
    $pdo->exec("SET NAMES utf8mb4");
    $pdo->exec("ALTER DATABASE protfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Convert tables and columns
    $sql = "ALTER TABLE notices CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            ALTER TABLE notices MODIFY title VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            ALTER TABLE notices MODIFY message TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            ALTER TABLE sponsored_ads CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            ALTER TABLE videos CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            ALTER TABLE projects CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
            ALTER TABLE articles CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";

    $pdo->exec($sql);

    echo "<h1 style='color: green;'>✅ Emoji Support Deep-Fixed!</h1>";
    echo "<p>Your database and connection are now 100% compatible with emojis.</p>";
    echo "<p><a href='admin/manage-notices.php'>Return to Notices</a></p>";

} catch (PDOException $e) {
    echo "<h1 style='color: red;'>❌ Fix Failed</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
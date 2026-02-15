<?php
require_once 'includes/db.php';

try {
    // 1. Force Database Charset
    $pdo->exec("ALTER DATABASE protfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database charset updated.<br>";

    // 2. Force Tables Charset
    $tables = ['notices', 'sponsored_ads', 'videos', 'projects', 'articles', 'settings'];
    foreach ($tables as $table) {
        $pdo->exec("ALTER TABLE $table CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "Table $table converted to utf8mb4.<br>";
    }

    // 3. Verify specifically the 'notices' columns
    $res = $pdo->query("SHOW FULL COLUMNS FROM notices WHERE Field = 'title'")->fetch();
    echo "Notices 'title' Collation: " . $res['Collation'] . "<br>";

    echo "<h3>Charset Migration Complete!</h3>";
    echo "<p>Please try saving the emoji notice again.</p>";

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
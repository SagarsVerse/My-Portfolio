<?php
require_once 'includes/db.php';
$stmt = $pdo->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "Existing Tables: " . implode(", ", $tables);
?>
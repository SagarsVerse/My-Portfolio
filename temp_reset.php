<?php
require_once 'includes/db.php';

$new_email = 'sagardamorconatct@gmail.com';
$new_pass = 'sagaradmin@26';
$hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("UPDATE admin_users SET password = ?, email = ? WHERE username = 'admin'");
        $stmt->execute([$hashed_pass, $new_email]);
        echo "Admin password and email updated successfully.\n";
    } else {
        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password, email) VALUES ('admin', ?, ?)");
        $stmt->execute([$hashed_pass, $new_email]);
        echo "Admin user created successfully with new credentials.\n";
    }

    // Also update the public contact email in settings
    $stmt = $pdo->prepare("UPDATE settings SET config_value = ? WHERE config_key = 'email'");
    $stmt->execute([$new_email]);
    echo "Public contact email in settings updated.\n";

    // Self-delete for security
    unlink(__FILE__);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
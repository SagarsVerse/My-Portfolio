<?php
require_once 'db.php';

session_start();

function get_setting($key)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT config_value FROM settings WHERE config_key = ?");
    $stmt->execute([$key]);
    return $stmt->fetchColumn();
}

function set_setting($key, $value)
{
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO settings (config_key, config_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE config_value = ?");
    return $stmt->execute([$key, $value, $value]);
}

function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    header("Location: $path");
    exit();
}

function is_logged_in()
{
    return isset($_SESSION['admin_id']);
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

// Maintenance Mode Check
$maintenance = get_setting('maintenance_mode');
if ($maintenance === 'on' && !is_logged_in() && basename($_SERVER['PHP_SELF']) !== 'login.php' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false) {
    if (basename($_SERVER['PHP_SELF']) !== 'maintenance.php') {
        header("Location: maintenance.php");
        exit();
    }
}
?>
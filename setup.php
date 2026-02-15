<?php
$host = 'localhost';
$username = 'root';
$password = ''; // Default WAMP password

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read SQL file
    $sql = file_get_contents('database.sql');

    // Execute SQL
    $pdo->exec($sql);

    echo "<div style='font-family: sans-serif; padding: 2rem; background: #ecfdf5; color: #065f46; border: 1px solid #059669; border-radius: 8px; max-width: 600px; margin: 2rem auto;'>
            <h2 style='margin-top:0'>Database Setup Successful!</h2>
            <p>The <b>protfolio_db</b> database and all tables have been created.</p>
            <a href='index.php' style='display: inline-block; background: #059669; color: white; padding: 0.6rem 1.2rem; text-decoration: none; border-radius: 4px; margin-top: 1rem;'>Visit Website</a>
          </div>";

    // Proactively delete setup file after success if user refreshes
    // unlink(__FILE__); 

} catch (PDOException $e) {
    echo "<div style='font-family: sans-serif; padding: 2rem; background: #fef2f2; color: #991b1b; border: 1px solid #dc2626; border-radius: 8px; max-width: 600px; margin: 2rem auto;'>
            <h2 style='margin-top:0'>Setup Failed</h2>
            <p>Error: " . $e->getMessage() . "</p>
            <p>Please check your MySQL credentials in <b>setup.php</b>.</p>
          </div>";
}
?>
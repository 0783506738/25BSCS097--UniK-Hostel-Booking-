<?php
// ============================================================
//  db_connect.php — Standalone Database Connection File
//  Required by the task: separate configuration file
//  for establishing server-side DB connection.
//
//  Usage in any PHP file:
//      require_once __DIR__ . '/db_connect.php';
//      $row = $pdo->query("SELECT ...")->fetch();
// ============================================================

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';            // XAMPP default — change if yours differs
$db_name = 'unik_hostel';

// PDO connection (used by the dynamic loop pages)
try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Friendly error — never expose credentials
    die('
    <div style="font-family:sans-serif;padding:40px;text-align:center;color:#7B1F2E">
      <h2>&#9888; Database Connection Failed</h2>
      <p>Could not connect to <strong>' . htmlspecialchars($db_name) . '</strong>.</p>
      <p style="color:#888;font-size:.9rem">Check your XAMPP MySQL service and credentials in <code>db_connect.php</code>.</p>
      <code style="background:#f3f4f6;padding:8px 14px;border-radius:6px;display:inline-block;margin-top:12px">'
        . htmlspecialchars($e->getMessage()) .
      '</code>
    </div>');
}

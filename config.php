<?php
// =============================================
// StitchEase - Database Configuration
// Change these values to match your hosting
// =============================================
define('DB_HOST', 'sql111.infinityfree.com');
define('DB_USER', 'if0_41264532');
define('DB_PASS', 'nWNLUxW75Pp7oKP');
define('DB_NAME', 'if0_41264532_stitchease');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("<div style='background:#f8d7da;color:#721c24;padding:20px;margin:20px;border-radius:8px;font-family:Arial'>
            <strong>Database Connection Failed!</strong><br>
            Please check your config.php file.<br>
            Error: " . $conn->connect_error . "
        </div>");
    }
    return $conn;
}
session_start();
?>

<?php
// Enable all PHP errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple test
echo "<h2>✅ PHP Error Display is ON</h2>";

// Try database connection
$host = "sqlXXX.epizy.com"; // 🔸 change this to your real SQL host from your hosting panel
$user = "if0_40167407";
$pass = "yQ4DzPArGAkx";
$db = "if0_40167407"; // or if your db name is something like if0_40167407_shop, write full name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<p style='color:red;'>❌ Connection Failed: " . mysqli_connect_error() . "</p>");
} else {
    echo "<p style='color:green;'>✅ Connected Successfully!</p>";
}
?>

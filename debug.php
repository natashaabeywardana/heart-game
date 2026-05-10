<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Page</h1>";

// Test file existence
echo "<h2>File Check:</h2>";
$files = [
    'css/style.css',
    'js/gameManager.js', 
    'js/authManager.js',
    'js/cookieManager.js',
    'js/uiManager.js',
    'js/leaderboardManager.js'
];

foreach ($files as $file) {
    $exists = file_exists($file);
    echo "<p>$file: " . ($exists ? '✅ EXISTS' : '❌ MISSING') . "</p>";
    if ($exists) {
        echo "<p>Size: " . filesize($file) . " bytes</p>";
    }
}

// Test PHP session
echo "<h2>Session Test:</h2>";
session_start();
echo "<p>Session ID: " . session_id() . "</p>";

echo "<h2>PHP Version: " . phpversion() . "</h2>";
?>
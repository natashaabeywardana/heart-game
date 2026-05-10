<?php
header('Content-Type: text/plain');

$scoresFile = 'scores.json';
echo "Checking scores file: " . $scoresFile . "\n";
echo "File exists: " . (file_exists($scoresFile) ? 'YES' : 'NO') . "\n";

if (file_exists($scoresFile)) {
    echo "File size: " . filesize($scoresFile) . " bytes\n";
    echo "File content:\n";
    echo file_get_contents($scoresFile) . "\n";
    echo "Is writable: " . (is_writable($scoresFile) ? 'YES' : 'NO') . "\n";
} else {
    echo "Trying to create file...\n";
    if (file_put_contents($scoresFile, '[]')) {
        echo "File created successfully!\n";
    } else {
        echo "Failed to create file. Check permissions.\n";
    }
}

echo "\nPHP can write to directory: " . (is_writable('.') ? 'YES' : 'NO') . "\n";
?>
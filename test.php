<?php
echo "<h1>File Test</h1>";
echo "<p>CSS exists: " . (file_exists('css/style.css') ? 'YES' : 'NO') . "</p>";
echo "<p>JS exists: " . (file_exists('js/gameManager.js') ? 'YES' : 'NO') . "</p>";

// Test direct file access
echo "<h2>Direct Links:</h2>";
echo "<a href='css/style.css'>style.css</a><br>";
echo "<a href='js/gameManager.js'>gameManager.js</a><br>";
?>

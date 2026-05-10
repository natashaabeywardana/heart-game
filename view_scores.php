<?php
// view_scores.php
$scoresFile = 'scores.json';
if (file_exists($scoresFile)) {
    $content = file_get_contents($scoresFile);
    echo "<pre>" . htmlspecialchars($content) . "</pre>";
} else {
    echo "scores.json doesn't exist!";
}
?>
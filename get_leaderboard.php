<?php
header('Content-Type: application/json');

$scoresFile = 'scores.json';

if (!file_exists($scoresFile)) {
    file_put_contents($scoresFile, '[]');
}

$scoresData = file_get_contents($scoresFile);
$scores = json_decode($scoresData, true);

if (!is_array($scores)) {
    $scores = [];
}

// Ensure all scores have level data and avatar
foreach ($scores as &$score) {
    if (!isset($score['level']) || $score['level'] === null) {
        $score['level'] = 20; // Default to max level
    }
    if (!isset($score['avatar']) || $score['avatar'] === null) {
        $score['avatar'] = '👤'; // Default avatar
    }
}

// Sort by score descending
usort($scores, function($a, $b) {
    return $b['score'] - $a['score'];
});

// Return only top 10 scores
$topScores = array_slice($scores, 0, 10);
echo json_encode($topScores);
?>
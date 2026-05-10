save_score.php <?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$username = $_SESSION['username'];
$score = intval($_POST['score']);
$level = intval($_POST['level'] ?? 20); // Default to 20 if not provided

$scoresFile = 'scores.json';

// Read existing scores
$scores = [];
if (file_exists($scoresFile)) {
    $scoresData = file_get_contents($scoresFile);
    $scores = json_decode($scoresData, true) ?? [];
}

// Check if user already has a score
$userExists = false;
$userIndex = -1;

foreach ($scores as $index => $entry) {
    if ($entry['username'] === $username) {
        $userExists = true;
        $userIndex = $index;
        break;
    }
}

if ($userExists) {
    // Update existing score only if new score is higher
    if ($score > $scores[$userIndex]['score']) {
        $scores[$userIndex]['score'] = $score;
        $scores[$userIndex]['level'] = $level;
        $scores[$userIndex]['date'] = date('Y-m-d H:i:s');
    }
    // Always update avatar
    $scores[$userIndex]['avatar'] = $_SESSION['avatar'] ?? '👤';
} else {
    // Add new score
    $avatar = $_SESSION['avatar'] ?? '👤';
    $scores[] = [
        'username' => $username,
        'score' => $score,
        'level' => $level,
        'date' => date('Y-m-d H:i:s'),
        'avatar' => $avatar
    ];
}

// Sort by score descending
usort($scores, function($a, $b) {
    return $b['score'] - $a['score'];
});

// Save back to file
if (file_put_contents($scoresFile, json_encode($scores, JSON_PRETTY_PRINT))) {
    echo json_encode(['success' => true, 'message' => 'Score saved successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to save score']);
}
?>
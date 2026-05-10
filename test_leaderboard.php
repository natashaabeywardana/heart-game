<?php
header('Content-Type: application/json');

$test_data = [
    ['username' => 'Natasha', 'score' => 300, 'date' => '2025-01-14'],
    ['username' => 'Jo', 'score' => 250, 'date' => '2025-01-14'],
    ['username' => 'user1', 'score' => 200, 'date' => '2025-01-14'],
    ['username' => 'Player2', 'score' => 180, 'date' => '2025-01-14'],
    ['username' => 'Player3', 'score' => 150, 'date' => '2025-01-14']
];

echo json_encode($test_data);
?>

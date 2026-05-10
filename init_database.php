<?php
// init_database.php
$db_file = 'heart_game.db';

try {
    // Create SQLite database
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create scores table
    $pdo->exec("CREATE TABLE IF NOT EXISTS scores (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        score INTEGER NOT NULL,
        level INTEGER NOT NULL,
        date_created DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert some sample data
    $sample_data = [
        ['Natasha', 450, 20],
        ['Jo', 284, 20],
        ['user1', 320, 18],
        ['Demo', 195, 15],
        ['Test', 128, 12],
        ['Player1', 380, 19],
        ['Player2', 275, 17],
        ['Player3', 420, 20]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO scores (username, score, level) VALUES (?, ?, ?)");
    foreach ($sample_data as $data) {
        $stmt->execute($data);
    }
    
    echo "Database initialized successfully with sample data!";
    
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
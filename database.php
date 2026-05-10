<?php
// database.php
class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        $db_file = 'heart_game.db';
        try {
            $this->pdo = new PDO("sqlite:$db_file");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
}
?>
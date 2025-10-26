<?php
/**
 * Koneksi Database menggunakan PDO
 */

class Database {
    private static $instance = null;
    private $pdo;
    
    // Konfigurasi database
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'b2b_db';
    private const DB_USER = 'root';
    private const DB_PASS = 'password';
    private const DB_CHARSET = 'utf8mb4';
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => true
            ];
            
            $this->pdo = new PDO($dsn, self::DB_USER, self::DB_PASS, $options);
            
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage() . " - " . date('Y-m-d H:i:s') . PHP_EOL, 3, 'pdo_error.log');
            throw new PDOException("Database connection failed. Please try again later.");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql . " - " . date('Y-m-d H:i:s') . PHP_EOL, 3, 'pdo_error.log');
            throw new PDOException("Database query failed.");
        }
    }
}

// Fungsi helper untuk mendapatkan koneksi database
function getDBConnection() {
    return Database::getInstance()->getConnection();
}

// Fungsi helper untuk eksekusi query
function executeQuery($sql, $params = []) {
    return Database::getInstance()->query($sql, $params);
}
?>
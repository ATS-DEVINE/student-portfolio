<?php
/**
 * Database Connection File
 * Portfolio Website - Sunand Kumar Gupta
 */

require_once __DIR__ . '/config.php';

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    
    private $dbh;
    private $error;
    private $stmt;
    
    public function __construct() {
        // Set DSN
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;
        
        // Set Options
        $options = array(
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        );
        
        // Create PDO Instance
        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            die('Database Connection Failed: ' . $this->error);
        }
    }
    
    // Prepare Statement
    public function query($query) {
        $this->stmt = $this->dbh->prepare($query);
    }
    
    // Bind Values
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        
        $this->stmt->bindValue($param, $value, $type);
    }
    
    // Execute Statement
    public function execute() {
        return $this->stmt->execute();
    }
    
    // Get Result Set
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll();
    }
    
    // Get Single Record
    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }
    
    // Get Row Count
    public function rowCount() {
        return $this->stmt->rowCount();
    }
    
    // Get Last Insert ID
    public function lastInsertId() {
        return $this->dbh->lastInsertId();
    }
    
    // Sanitize Input
    public function sanitize($input) {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}

// Create Database Instance
$database = new Database();
?>

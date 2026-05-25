<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASS', '');
define('DB_NAME', 'converter_db');

// Create connection
function getDB() {
    try {
        $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    } catch (Exception $e) {
        // If database doesn't exist, create it
        if (strpos($e->getMessage(), 'Unknown database') !== false) {
            $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASS);
            if ($conn->connect_error) {
                die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
            }
            
            $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
            if ($conn->query($sql) === TRUE) {
                $conn->select_db(DB_NAME);
                
                // Create users table
                $tableSql = "CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    fullname VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                
                if ($conn->query($tableSql) === TRUE) {
                    // Create conversion_history table
                    $historySql = "CREATE TABLE IF NOT EXISTS conversion_history (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        user_id INT NOT NULL,
                        category VARCHAR(50) NOT NULL,
                        from_unit VARCHAR(50) NOT NULL,
                        to_unit VARCHAR(50) NOT NULL,
                        input_value DECIMAL(20,10) NOT NULL,
                        result_value DECIMAL(20,10) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                    )";
                    $conn->query($historySql);
                    
                    return $conn;
                } else {
                    die(json_encode(['success' => false, 'message' => 'Error creating table: ' . $conn->error]));
                }
            } else {
                die(json_encode(['success' => false, 'message' => 'Error creating database: ' . $conn->error]));
            }
        }
        die(json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]));
    }
}

// Function to close database connection
function closeDB($conn) {
    if ($conn) {
        $conn->close();
    }
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
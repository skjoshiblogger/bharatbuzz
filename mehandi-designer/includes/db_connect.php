<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Replace with your database username
define('DB_PASS', '');     // Replace with your database password
define('DB_NAME', 'mehandi_designer'); // Replace with your database name

/**
 * Establishes a database connection using PDO and returns the connection object.
 * Uses a static variable to ensure only one connection is made.
 *
 * @return PDO|null The PDO connection object or null on failure (though it dies on failure).
 */
function getPDOConnection() {
    static $pdo = null; // Static variable to hold the connection

    // If the connection hasn't been established yet, create it.
    if ($pdo === null) {
        // DSN (Data Source Name) for MySQL
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Set default fetch mode to associative array
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Disable emulation of prepared statements for security
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // In a production environment, you should log this error to a file
            // and show a generic error message to the user.
            // For development, displaying the error is fine.
            error_log("Database Connection Error: " . $e->getMessage()); // Log error
            die("ERROR: Could not connect to the database. Please try again later."); // User-friendly message
        }
    }

    return $pdo;
}

// Example of how to get the connection:
// $db = getPDOConnection();
// if ($db) {
//     echo "Database connected successfully using getPDOConnection()!";
// }
?>

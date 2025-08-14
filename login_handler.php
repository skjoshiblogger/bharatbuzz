<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        // Basic validation
        if (empty($username) || empty($password)) {
            header("location: index.php?error=Username and password are required");
            exit;
        }

        // Prepare a select statement
        $sql = "SELECT id, name, username, password, role FROM users WHERE username = ? AND status = 'active'";

        if ($stmt = $conn->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("s", $param_username);

            // Set parameters
            $param_username = $username;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Store result
                $stmt->store_result();

                // Check if username exists, if so then verify password
                if ($stmt->num_rows == 1) {
                    // Bind result variables
                    $stmt->bind_result($id, $name, $db_username, $hashed_password, $role);
                    if ($stmt->fetch()) {
                        if (password_verify($password, $hashed_password)) {
                            // Password is correct, so start a new session
                            session_regenerate_id(); // Regenerate session ID for security

                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["name"] = $name;
                            $_SESSION["username"] = $db_username;
                            $_SESSION["role"] = $role;

                            // Redirect user to their respective dashboard
                            if ($role == 'Admin') {
                                header("location: admin/dashboard.php");
                            } elseif ($role == 'Salesman') {
                                header("location: salesman/dashboard.php");
                            } else {
                                // Fallback in case role is not set correctly
                                header("location: index.php?error=User role not recognized");
                            }
                            exit;
                        } else {
                            // Display an error message if password is not valid
                            header("location: index.php?error=Invalid username or password");
                            exit;
                        }
                    }
                } else {
                    // Display an error message if username doesn't exist
                    header("location: index.php?error=Invalid username or password");
                    exit;
                }
            } else {
                header("location: index.php?error=Oops! Something went wrong. Please try again later.");
                exit;
            }

            // Close statement
            $stmt->close();
        }
    } else {
        header("location: index.php?error=Please fill out both fields.");
        exit;
    }

    // Close connection
    $conn->close();
} else {
    // If not a POST request, redirect to login page
    header("location: index.php");
    exit;
}
?>

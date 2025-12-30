<?php
// Database connection parameters
$servername = "localhost";
$username = "iogunsa1";
$password = "Macosasa123!";
$database = "usersDB";

// Create connection
$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data using $_POST
    $fname = $_POST['fName'];
    $lname = $_POST['lName'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password for security
    
    // Debug: Output form data (optional)
     var_dump($fname, $lname, $username, $email, $password);
    
    // Prepare SQL insert statement
    $stmt = $connection->prepare("INSERT INTO users (fname, lname, username, email, password) VALUES (?, ?, ?, ?, ?)");
    
    // Bind parameters to the prepared statement
    $stmt->bind_param("sssss", $fname, $lname, $username, $email, $password);
    
    // Execute the query
    if ($stmt->execute()) {
        echo "Sign up successful!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    // Close prepared statement
    $stmt->close();
}

// Close database connection
$connection->close();


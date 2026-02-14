<?php
/**
 * Database Reset Script
 * This file drops the database and recreates it with sample data
 */

// Include database configuration
require_once "db_config.php";

// Drop database if exists
$sql = "DROP DATABASE IF EXISTS " . DB_NAME;
if (mysqli_query($conn, $sql)) {
    echo "<h2>Database dropped successfully</h2>";
} else {
    echo "<h2>Error dropping database: " . mysqli_error($conn) . "</h2>";
}

// Create database
$sql = "CREATE DATABASE " . DB_NAME;
if (mysqli_query($conn, $sql)) {
    echo "<h2>Database created successfully</h2>";
    
    // Select the database
    mysqli_select_db($conn, DB_NAME);
    
    // Read SQL file
    $sql = file_get_contents('database.sql');
    
    // Execute multi query
    if (mysqli_multi_query($conn, $sql)) {
        echo "<h2>Tables created and sample data inserted successfully!</h2>";
        echo "<p>Please wait for all queries to complete...</p>";
        
        // Process all result sets
        do {
            // Store result set
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_more_results($conn) && mysqli_next_result($conn));
        
        echo "<p>All queries completed.</p>";
        echo "<a href='index.php'>Go to Homepage</a>";
    } else {
        echo "<h2>Error setting up database</h2>";
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<h2>Error creating database: " . mysqli_error($conn) . "</h2>";
}

// Close connection
mysqli_close($conn);
?> 
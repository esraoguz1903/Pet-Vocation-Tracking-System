<?php
/**
 * Database Setup Script
 * This file creates the database tables and inserts sample data
 */

// Include database configuration
require_once "db_config.php";

// Read SQL file
$sql = file_get_contents('database.sql');

// Execute multi query
if (mysqli_multi_query($conn, $sql)) {
    echo "<h2>Database setup completed successfully!</h2>";
    echo "<p>Tables created and sample data inserted.</p>";
    echo "<a href='index.php'>Go to Homepage</a>";
} else {
    echo "<h2>Error setting up database</h2>";
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}

// Close connection
mysqli_close($conn);
?> 
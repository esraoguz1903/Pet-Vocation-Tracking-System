<?php
/**
 * Debug Script
 * This file checks if the database tables and sample data are correctly inserted
 */

// Include required files
require_once "db_config.php";

echo "<h1>Debug Information</h1>";

// Check if owners table exists and has data
$sql = "SELECT * FROM owners";
try {
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $count = mysqli_num_rows($result);
        echo "<h2>Owners Table: Found $count records</h2>";
        
        if ($count > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Name</th><th>Last Name</th><th>Phone</th><th>Email</th></tr>";
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['lastname'] . "</td>";
                echo "<td>" . $row['phone'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        }
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
} catch (Exception $e) {
    echo "<p>Error checking owners table: " . $e->getMessage() . "</p>";
}

// Check if pets table exists and has data
$sql = "SELECT p.*, o.name as owner_name, o.lastname as owner_lastname FROM pets p JOIN owners o ON p.owner_id = o.id";
try {
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $count = mysqli_num_rows($result);
        echo "<h2>Pets Table: Found $count records</h2>";
        
        if ($count > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Name</th><th>Type</th><th>Breed</th><th>Gender</th><th>Birth Date</th><th>Owner</th></tr>";
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['type'] . "</td>";
                echo "<td>" . $row['breed'] . "</td>";
                echo "<td>" . $row['gender'] . "</td>";
                echo "<td>" . $row['birth_date'] . "</td>";
                echo "<td>" . $row['owner_name'] . " " . $row['owner_lastname'] . " (ID: " . $row['owner_id'] . ")</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        }
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
} catch (Exception $e) {
    echo "<p>Error checking pets table: " . $e->getMessage() . "</p>";
}

// Check if vaccinations table exists and has data
$sql = "SELECT v.*, p.name as pet_name FROM vaccinations v JOIN pets p ON v.pet_id = p.id";
try {
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $count = mysqli_num_rows($result);
        echo "<h2>Vaccinations Table: Found $count records</h2>";
        
        if ($count > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Pet</th><th>Vaccine</th><th>App Date</th><th>Repeat Date</th><th>Explanation</th></tr>";
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['pet_name'] . " (ID: " . $row['pet_id'] . ")</td>";
                echo "<td>" . $row['vaccine_name'] . "</td>";
                echo "<td>" . $row['app_date'] . "</td>";
                echo "<td>" . $row['repeat_date'] . "</td>";
                echo "<td>" . $row['explanation'] . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        }
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
} catch (Exception $e) {
    echo "<p>Error checking vaccinations table: " . $e->getMessage() . "</p>";
}

// Close connection
mysqli_close($conn);

echo "<hr>";
echo "<a href='reset_db.php'>Reset Database</a> | ";
echo "<a href='setup.php'>Run Setup</a> | ";
echo "<a href='index.php'>Go to Homepage</a>";
?> 
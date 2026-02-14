<?php
/**
 * Edit Pet Page
 * This page allows users to edit an existing pet's information
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Check if pet ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    setMessage("No pet ID provided", "danger");
    redirect("pets.php");
}

// Get pet ID
$id = $_GET['id'];

// Define variables and initialize with empty values
$name = $type = $breed = $gender = $birth_date = $owner_id = "";
$name_err = $type_err = $gender_err = $owner_id_err = "";

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get hidden input value
    if (empty($_POST["id"])) {
        setMessage("No pet ID provided in form data", "danger");
        redirect("pets.php");
    }
    
    $id = $_POST["id"];
    
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter a name";
    } else {
        $name = sanitize($_POST["name"]);
    }
    
    // Validate type
    if (empty(trim($_POST["type"]))) {
        $type_err = "Please enter a type";
    } else {
        $type = sanitize($_POST["type"]);
    }
    
    // Validate gender
    if (empty($_POST["gender"])) {
        $gender_err = "Please select a gender";
    } else {
        $gender = sanitize($_POST["gender"]);
    }
    
    // Validate owner
    if (empty($_POST["owner_id"])) {
        $owner_id_err = "Please select an owner";
    } else {
        $owner_id = sanitize($_POST["owner_id"]);
    }
    
    // Optional fields
    $breed = !empty($_POST["breed"]) ? sanitize($_POST["breed"]) : NULL;
    $birth_date = !empty($_POST["birth_date"]) ? sanitize($_POST["birth_date"]) : NULL;
    
    // Check input errors before updating the database
    if (empty($name_err) && empty($type_err) && empty($gender_err) && empty($owner_id_err)) {
        
        // Prepare an update statement
        $sql = "UPDATE pets SET name = ?, type = ?, breed = ?, gender = ?, birth_date = ?, owner_id = ? WHERE id = ?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "sssssii", $name, $type, $breed, $gender, $birth_date, $owner_id, $id);
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records updated successfully. Set success message and redirect
                setMessage("Pet information updated successfully", "success");
                redirect("pets.php");
            } else {
                setMessage("Error: " . mysqli_error($conn), "danger");
            }
            
            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
} else {
    // Prepare a select statement
    $sql = "SELECT * FROM pets WHERE id = ?";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) == 1) {
                // Fetch result row as an associative array
                $row = mysqli_fetch_assoc($result);
                
                // Retrieve individual field value
                $name = $row["name"];
                $type = $row["type"];
                $breed = $row["breed"];
                $gender = $row["gender"];
                $birth_date = $row["birth_date"];
                $owner_id = $row["owner_id"];
            } else {
                // No valid ID parameter in URL
                setMessage("No pet found with that ID", "danger");
                redirect("pets.php");
            }
        } else {
            setMessage("Error: " . mysqli_error($conn), "danger");
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    }
}

// Get all owners for dropdown
$sql = "SELECT id, CONCAT(name, ' ', lastname) AS full_name FROM owners ORDER BY lastname, name";
$owners = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> Edit Pet</h2>
    </div>
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id=" . $id); ?>" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="<?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
            <span class="invalid-feedback"><?php echo $name_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Type</label>
            <input type="text" name="type" class="<?php echo (!empty($type_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $type; ?>">
            <span class="invalid-feedback"><?php echo $type_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Breed (Optional)</label>
            <input type="text" name="breed" value="<?php echo $breed; ?>">
        </div>
        
        <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="<?php echo (!empty($gender_err)) ? 'is-invalid' : ''; ?>">
                <option value="">Select Gender</option>
                <option value="Male" <?php echo ($gender == "Male") ? "selected" : ""; ?>>Male</option>
                <option value="Female" <?php echo ($gender == "Female") ? "selected" : ""; ?>>Female</option>
            </select>
            <span class="invalid-feedback"><?php echo $gender_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Birth Date (Optional)</label>
            <input type="date" name="birth_date" value="<?php echo $birth_date; ?>">
        </div>
        
        <div class="form-group">
            <label>Owner</label>
            <select name="owner_id" class="<?php echo (!empty($owner_id_err)) ? 'is-invalid' : ''; ?>">
                <option value="">Select Owner</option>
                <?php while ($owner = mysqli_fetch_assoc($owners)): ?>
                    <option value="<?php echo $owner['id']; ?>" <?php echo ($owner_id == $owner['id']) ? "selected" : ""; ?>>
                        <?php echo $owner['full_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <span class="invalid-feedback"><?php echo $owner_id_err; ?></span>
        </div>
        
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="form-group">
            <input type="submit" class="btn btn-warning" value="Update Pet">
            <a href="pets.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
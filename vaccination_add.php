<?php
/**
 * Add Vaccination Page
 * This page allows users to add a new vaccination record
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Define variables and initialize with empty values
$pet_id = isset($_GET['pet_id']) ? $_GET['pet_id'] : "";
$vaccine_name = $app_date = $repeat_date = $explanation = "";
$pet_id_err = $vaccine_name_err = $app_date_err = "";

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate pet
    if (empty($_POST["pet_id"])) {
        $pet_id_err = "Please select a pet";
    } else {
        $pet_id = sanitize($_POST["pet_id"]);
    }
    
    // Validate vaccine name
    if (empty(trim($_POST["vaccine_name"]))) {
        $vaccine_name_err = "Please enter a vaccine name";
    } else {
        $vaccine_name = sanitize($_POST["vaccine_name"]);
    }
    
    // Validate application date
    if (empty($_POST["app_date"])) {
        $app_date_err = "Please enter the application date";
    } else {
        $app_date = sanitize($_POST["app_date"]);
    }
    
    // Optional fields
    $repeat_date = !empty($_POST["repeat_date"]) ? sanitize($_POST["repeat_date"]) : NULL;
    $explanation = !empty($_POST["explanation"]) ? sanitize($_POST["explanation"]) : NULL;
    
    // Check input errors before inserting into database
    if (empty($pet_id_err) && empty($vaccine_name_err) && empty($app_date_err)) {
        
        // Prepare an insert statement
        $sql = "INSERT INTO vaccinations (pet_id, vaccine_name, app_date, repeat_date, explanation) VALUES (?, ?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "issss", $pet_id, $vaccine_name, $app_date, $repeat_date, $explanation);
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records created successfully. Set success message and redirect
                setMessage("Vaccination record added successfully", "success");
                
                // Redirect to pet view if pet_id was provided in URL, otherwise to vaccinations list
                if (isset($_GET['pet_id'])) {
                    redirect("pet_view.php?id=" . $_GET['pet_id']);
                } else {
                    redirect("vaccinations.php");
                }
            } else {
                setMessage("Error: " . mysqli_error($conn), "danger");
            }
            
            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
}

// Get all pets for dropdown, with owner names
$sql = "SELECT p.id, p.name, p.type, CONCAT(o.name, ' ', o.lastname) AS owner_name 
        FROM pets p 
        JOIN owners o ON p.owner_id = o.id 
        ORDER BY p.name";
$pets = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-syringe"></i> Add New Vaccination</h2>
    </div>
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . (isset($_GET['pet_id']) ? "?pet_id=" . $_GET['pet_id'] : "")); ?>" method="post">
        <div class="form-group">
            <label>Pet</label>
            <select name="pet_id" class="<?php echo (!empty($pet_id_err)) ? 'is-invalid' : ''; ?>">
                <option value="">Select Pet</option>
                <?php while ($pet = mysqli_fetch_assoc($pets)): ?>
                    <option value="<?php echo $pet['id']; ?>" <?php echo ($pet_id == $pet['id']) ? "selected" : ""; ?>>
                        <?php echo $pet['name'] . ' (' . $pet['type'] . ') - Owner: ' . $pet['owner_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <span class="invalid-feedback"><?php echo $pet_id_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Vaccine Name</label>
            <input type="text" name="vaccine_name" class="<?php echo (!empty($vaccine_name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $vaccine_name; ?>">
            <span class="invalid-feedback"><?php echo $vaccine_name_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Application Date</label>
            <input type="date" name="app_date" class="<?php echo (!empty($app_date_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $app_date; ?>">
            <span class="invalid-feedback"><?php echo $app_date_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Next Vaccination Date (Optional)</label>
            <input type="date" name="repeat_date" value="<?php echo $repeat_date; ?>">
            <small>Leave blank if no repeat is needed</small>
        </div>
        
        <div class="form-group">
            <label>Notes (Optional)</label>
            <textarea name="explanation" rows="3"><?php echo $explanation; ?></textarea>
        </div>
        
        <div class="form-group">
            <input type="submit" class="btn btn-success" value="Add Vaccination">
            <a href="<?php echo isset($_GET['pet_id']) ? "pet_view.php?id=" . $_GET['pet_id'] : "vaccinations.php"; ?>" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
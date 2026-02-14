<?php
/**
 * Add Owner Page
 * This page allows users to add a new pet owner to the system
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Define variables and initialize with empty values
$name = $lastname = $phone = $email = "";
$name_err = $lastname_err = $phone_err = $email_err = "";

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter a name";
    } else {
        $name = sanitize($_POST["name"]);
    }
    
    // Validate lastname
    if (empty(trim($_POST["lastname"]))) {
        $lastname_err = "Please enter a last name";
    } else {
        $lastname = sanitize($_POST["lastname"]);
    }
    
    // Validate phone
    if (empty(trim($_POST["phone"]))) {
        $phone_err = "Please enter a phone number";
    } else {
        $phone = sanitize($_POST["phone"]);
    }
    
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter an email address";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address";
    } else {
        $email = sanitize($_POST["email"]);
    }
    
    // Check input errors before inserting into database
    if (empty($name_err) && empty($lastname_err) && empty($phone_err) && empty($email_err)) {
        
        // Prepare an insert statement
        $sql = "INSERT INTO owners (name, lastname, phone, email) VALUES (?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssss", $name, $lastname, $phone, $email);
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records created successfully. Set success message and redirect
                setMessage("Owner added successfully", "success");
                redirect("owners.php");
            } else {
                setMessage("Error: " . mysqli_error($conn), "danger");
            }
            
            // Close statement
            mysqli_stmt_close($stmt);
        }
    }
}

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user-plus"></i> Add New Owner</h2>
    </div>
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="name" class="<?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $name; ?>">
            <span class="invalid-feedback"><?php echo $name_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lastname" class="<?php echo (!empty($lastname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $lastname; ?>">
            <span class="invalid-feedback"><?php echo $lastname_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" class="<?php echo (!empty($phone_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $phone; ?>">
            <span class="invalid-feedback"><?php echo $phone_err; ?></span>
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="<?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
            <span class="invalid-feedback"><?php echo $email_err; ?></span>
        </div>
        
        <div class="form-group">
            <input type="submit" class="btn btn-success" value="Add Owner">
            <a href="owners.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
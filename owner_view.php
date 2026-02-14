<?php
/**
 * View Owner Page
 * This page displays detailed information about a specific pet owner
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Check if owner ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    setMessage("No owner ID provided", "danger");
    redirect("owners.php");
}

// Get owner ID
$id = $_GET['id'];

// Prepare a select statement to get owner details
$sql = "SELECT * FROM owners WHERE id = ?";

if ($stmt = mysqli_prepare($conn, $sql)) {
    // Bind variables to the prepared statement as parameters
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    // Attempt to execute the prepared statement
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 1) {
            // Fetch result row as an associative array
            $owner = mysqli_fetch_assoc($result);
        } else {
            // No valid ID parameter in URL
            setMessage("No owner found with that ID", "danger");
            redirect("owners.php");
        }
    } else {
        setMessage("Error: " . mysqli_error($conn), "danger");
        redirect("owners.php");
    }
    
    // Close statement
    mysqli_stmt_close($stmt);
}

// Get pets owned by this owner
$sql = "SELECT * FROM pets WHERE owner_id = ? ORDER BY name";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$pets = mysqli_stmt_get_result($stmt);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user"></i> Owner Details</h2>
        <div style="float: right; margin-top: -30px;">
            <a href="owner_edit.php?id=<?php echo $owner['id']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="owners.php" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <div style="flex: 1; min-width: 300px;">
            <h3>Personal Information</h3>
            <table>
                <tr>
                    <th>ID:</th>
                    <td><?php echo $owner['id']; ?></td>
                </tr>
                <tr>
                    <th>Name:</th>
                    <td><?php echo $owner['name'] . ' ' . $owner['lastname']; ?></td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td><?php echo $owner['phone']; ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo $owner['email']; ?></td>
                </tr>
                <tr>
                    <th>Registered:</th>
                    <td><?php echo formatDate($owner['created_at']); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-paw"></i> Pets</h2>
        <a href="pet_add.php?owner_id=<?php echo $owner['id']; ?>" class="btn btn-success" style="float: right; margin-top: -30px;">
            <i class="fas fa-plus"></i> Add Pet
        </a>
    </div>
    
    <?php if (mysqli_num_rows($pets) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Breed</th>
                    <th>Gender</th>
                    <th>Birth Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($pet = mysqli_fetch_assoc($pets)): ?>
                    <tr>
                        <td><?php echo $pet['name']; ?></td>
                        <td><?php echo $pet['type']; ?></td>
                        <td><?php echo $pet['breed']; ?></td>
                        <td><?php echo $pet['gender']; ?></td>
                        <td><?php echo formatDate($pet['birth_date']); ?></td>
                        <td>
                            <a href="pet_view.php?id=<?php echo $pet['id']; ?>" class="btn action-btn">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="pet_edit.php?id=<?php echo $pet['id']; ?>" class="btn action-btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="pets.php?delete=<?php echo $pet['id']; ?>" class="btn action-btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this pet?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pets found for this owner. <a href="pet_add.php?owner_id=<?php echo $owner['id']; ?>">Add a new pet</a>.</p>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
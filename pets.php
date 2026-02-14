<?php
/**
 * Pets Page
 * This page displays a list of all pets and provides options to add, edit, or delete pets
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Check if a delete action is requested
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Check if pet has vaccinations before deleting
    $checkSql = "SELECT COUNT(*) as vaccination_count FROM vaccinations WHERE pet_id = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "i", $id);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    $row = mysqli_fetch_assoc($checkResult);
    
    if ($row['vaccination_count'] > 0) {
        // Delete all vaccinations for this pet
        $deleteVaccinationsSql = "DELETE FROM vaccinations WHERE pet_id = ?";
        $deleteVaccinationsStmt = mysqli_prepare($conn, $deleteVaccinationsSql);
        mysqli_stmt_bind_param($deleteVaccinationsStmt, "i", $id);
        mysqli_stmt_execute($deleteVaccinationsStmt);
    }
    
    // Delete the pet
    $deleteSql = "DELETE FROM pets WHERE id = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteSql);
    mysqli_stmt_bind_param($deleteStmt, "i", $id);
    
    if (mysqli_stmt_execute($deleteStmt)) {
        setMessage("Pet deleted successfully", "success");
    } else {
        setMessage("Error deleting pet: " . mysqli_error($conn), "danger");
    }
    
    redirect("pets.php");
}

// Fetch all pets with owner information
$sql = "SELECT p.*, o.name as owner_name, o.lastname as owner_lastname 
        FROM pets p 
        JOIN owners o ON p.owner_id = o.id 
        ORDER BY p.name";
$result = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-paw"></i> Pets</h2>
        <a href="pet_add.php" class="btn btn-success" style="float: right; margin-top: -30px;">
            <i class="fas fa-plus"></i> Add New Pet
        </a>
    </div>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Breed</th>
                    <th>Gender</th>
                    <th>Birth Date</th>
                    <th>Owner</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td><?php echo $row['breed']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo formatDate($row['birth_date']); ?></td>
                        <td>
                            <a href="owner_view.php?id=<?php echo $row['owner_id']; ?>">
                                <?php echo $row['owner_name'] . ' ' . $row['owner_lastname']; ?>
                            </a>
                        </td>
                        <td>
                            <a href="pet_view.php?id=<?php echo $row['id']; ?>" class="btn action-btn">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="pet_edit.php?id=<?php echo $row['id']; ?>" class="btn action-btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="pets.php?delete=<?php echo $row['id']; ?>" class="btn action-btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this pet? This will also delete all vaccination records for this pet.');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pets found. <a href="pet_add.php">Add a new pet</a>.</p>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
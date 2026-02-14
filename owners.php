<?php
/**
 * Owners Page
 * This page displays a list of all pet owners and provides options to add, edit, or delete owners
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Check if a delete action is requested
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Check if owner has pets before deleting
    $checkSql = "SELECT COUNT(*) as pet_count FROM pets WHERE owner_id = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "i", $id);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    $row = mysqli_fetch_assoc($checkResult);
    
    if ($row['pet_count'] > 0) {
        setMessage("Cannot delete owner with associated pets. Please delete the pets first.", "danger");
    } else {
        // Delete the owner
        $deleteSql = "DELETE FROM owners WHERE id = ?";
        $deleteStmt = mysqli_prepare($conn, $deleteSql);
        mysqli_stmt_bind_param($deleteStmt, "i", $id);
        
        if (mysqli_stmt_execute($deleteStmt)) {
            setMessage("Owner deleted successfully", "success");
        } else {
            setMessage("Error deleting owner: " . mysqli_error($conn), "danger");
        }
    }
    
    redirect("owners.php");
}

// Fetch all owners
$sql = "SELECT * FROM owners ORDER BY lastname, name";
$result = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-users"></i> Pet Owners</h2>
        <a href="owner_add.php" class="btn btn-success" style="float: right; margin-top: -30px;">
            <i class="fas fa-user-plus"></i> Add New Owner
        </a>
    </div>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['lastname']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <a href="owner_view.php?id=<?php echo $row['id']; ?>" class="btn action-btn">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="owner_edit.php?id=<?php echo $row['id']; ?>" class="btn action-btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="owners.php?delete=<?php echo $row['id']; ?>" class="btn action-btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this owner?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No owners found. <a href="owner_add.php">Add a new owner</a>.</p>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?>
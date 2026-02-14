<?php
/**
 * Vaccinations Page
 * This page displays a list of all vaccination records and provides options to add, edit, or delete records
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Check if a delete action is requested
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Delete the vaccination record
    $deleteSql = "DELETE FROM vaccinations WHERE id = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteSql);
    mysqli_stmt_bind_param($deleteStmt, "i", $id);
    
    if (mysqli_stmt_execute($deleteStmt)) {
        setMessage("Vaccination record deleted successfully", "success");
    } else {
        setMessage("Error deleting vaccination record: " . mysqli_error($conn), "danger");
    }
    
    redirect("vaccinations.php");
}

// Fetch all vaccination records with pet and owner information
$sql = "SELECT v.*, p.name as pet_name, p.type as pet_type, o.name as owner_name, o.lastname as owner_lastname 
        FROM vaccinations v 
        JOIN pets p ON v.pet_id = p.id 
        JOIN owners o ON p.owner_id = o.id 
        ORDER BY v.app_date DESC";
$result = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-syringe"></i> Vaccination Records</h2>
        <a href="vaccination_add.php" class="btn btn-success" style="float: right; margin-top: -30px;">
            <i class="fas fa-plus"></i> Add New Vaccination
        </a>
    </div>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Pet</th>
                    <th>Type</th>
                    <th>Owner</th>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Next Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php $status = getVaccinationStatus($row['repeat_date']); ?>
                    <tr>
                        <td><?php echo $row['pet_name']; ?></td>
                        <td><?php echo $row['pet_type']; ?></td>
                        <td><?php echo $row['owner_name'] . ' ' . $row['owner_lastname']; ?></td>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo formatDate($row['app_date']); ?></td>
                        <td><?php echo $row['repeat_date'] ? formatDate($row['repeat_date']) : 'N/A'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $status['class']; ?>">
                                <?php echo $status['text']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="vaccination_view.php?id=<?php echo $row['id']; ?>" class="btn action-btn">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="vaccination_edit.php?id=<?php echo $row['id']; ?>" class="btn action-btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="vaccinations.php?delete=<?php echo $row['id']; ?>" class="btn action-btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this vaccination record?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No vaccination records found. <a href="vaccination_add.php">Add a new vaccination record</a>.</p>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
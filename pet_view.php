<?php
/**
 * View Pet Page
 * This page displays detailed information about a specific pet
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

// Prepare a select statement to get pet details with owner information
$sql = "SELECT p.*, o.name as owner_name, o.lastname as owner_lastname, o.id as owner_id 
        FROM pets p 
        JOIN owners o ON p.owner_id = o.id 
        WHERE p.id = ?";

if ($stmt = mysqli_prepare($conn, $sql)) {
    // Bind variables to the prepared statement as parameters
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    // Attempt to execute the prepared statement
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 1) {
            // Fetch result row as an associative array
            $pet = mysqli_fetch_assoc($result);
        } else {
            // No valid ID parameter in URL
            setMessage("No pet found with that ID", "danger");
            redirect("pets.php");
        }
    } else {
        setMessage("Error: " . mysqli_error($conn), "danger");
        redirect("pets.php");
    }
    
    // Close statement
    mysqli_stmt_close($stmt);
}

// Get vaccinations for this pet
$sql = "SELECT * FROM vaccinations WHERE pet_id = ? ORDER BY app_date DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$vaccinations = mysqli_stmt_get_result($stmt);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-paw"></i> Pet Details</h2>
        <div style="float: right; margin-top: -30px;">
            <a href="pet_edit.php?id=<?php echo $pet['id']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="pets.php" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <div style="flex: 1; min-width: 300px;">
            <h3>Basic Information</h3>
            <table>
                <tr>
                    <th>Name:</th>
                    <td><?php echo $pet['name']; ?></td>
                </tr>
                <tr>
                    <th>Type:</th>
                    <td><?php echo $pet['type']; ?></td>
                </tr>
                <tr>
                    <th>Breed:</th>
                    <td><?php echo $pet['breed'] ? $pet['breed'] : 'Not specified'; ?></td>
                </tr>
                <tr>
                    <th>Gender:</th>
                    <td><?php echo $pet['gender']; ?></td>
                </tr>
                <tr>
                    <th>Birth Date:</th>
                    <td><?php echo $pet['birth_date'] ? formatDate($pet['birth_date']) : 'Not specified'; ?></td>
                </tr>
                <tr>
                    <th>Age:</th>
                    <td>
                        <?php 
                        if ($pet['birth_date']) {
                            $birthDate = new DateTime($pet['birth_date']);
                            $today = new DateTime();
                            $diff = $birthDate->diff($today);
                            
                            if ($diff->y > 0) {
                                echo $diff->y . " year" . ($diff->y > 1 ? "s" : "") . " ";
                            }
                            
                            if ($diff->m > 0) {
                                echo $diff->m . " month" . ($diff->m > 1 ? "s" : "");
                            }
                            
                            if ($diff->y == 0 && $diff->m == 0) {
                                echo $diff->d . " day" . ($diff->d > 1 ? "s" : "");
                            }
                        } else {
                            echo 'Unknown';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Owner:</th>
                    <td>
                        <a href="owner_view.php?id=<?php echo $pet['owner_id']; ?>">
                            <?php echo $pet['owner_name'] . ' ' . $pet['owner_lastname']; ?>
                        </a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-syringe"></i> Vaccination History</h2>
        <a href="vaccination_add.php?pet_id=<?php echo $pet['id']; ?>" class="btn btn-success" style="float: right; margin-top: -30px;">
            <i class="fas fa-plus"></i> Add Vaccination
        </a>
    </div>
    
    <?php if (mysqli_num_rows($vaccinations) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Next Date</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($vaccination = mysqli_fetch_assoc($vaccinations)): ?>
                    <?php $status = getVaccinationStatus($vaccination['repeat_date']); ?>
                    <tr>
                        <td><?php echo $vaccination['vaccine_name']; ?></td>
                        <td><?php echo formatDate($vaccination['app_date']); ?></td>
                        <td><?php echo $vaccination['repeat_date'] ? formatDate($vaccination['repeat_date']) : 'N/A'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $status['class']; ?>">
                                <?php echo $status['text']; ?>
                                <?php if ($status['text'] == 'Due Soon' || $status['text'] == 'Overdue'): ?>
                                    <?php echo '(' . abs(daysRemaining($vaccination['repeat_date'])) . ' days ' . ($status['text'] == 'Overdue' ? 'ago' : 'left') . ')'; ?>
                                <?php endif; ?>
                            </span>
                        </td>
                        <td><?php echo $vaccination['explanation'] ? $vaccination['explanation'] : 'No notes'; ?></td>
                        <td>
                            <a href="vaccination_edit.php?id=<?php echo $vaccination['id']; ?>" class="btn action-btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="vaccinations.php?delete=<?php echo $vaccination['id']; ?>" class="btn action-btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this vaccination record?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No vaccination records found for this pet. <a href="vaccination_add.php?pet_id=<?php echo $pet['id']; ?>">Add a new vaccination record</a>.</p>
    <?php endif; ?>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
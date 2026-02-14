<?php
/**
 * View Vaccination Page
 * This page displays detailed information about a specific vaccination record
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Check if vaccination ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    setMessage("No vaccination ID provided", "danger");
    redirect("vaccinations.php");
}

// Get vaccination ID
$id = $_GET['id'];

// Prepare a select statement to get vaccination details with pet and owner information
$sql = "SELECT v.*, p.name as pet_name, p.type as pet_type, p.id as pet_id, 
        o.name as owner_name, o.lastname as owner_lastname, o.id as owner_id 
        FROM vaccinations v 
        JOIN pets p ON v.pet_id = p.id 
        JOIN owners o ON p.owner_id = o.id 
        WHERE v.id = ?";

if ($stmt = mysqli_prepare($conn, $sql)) {
    // Bind variables to the prepared statement as parameters
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    // Attempt to execute the prepared statement
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 1) {
            // Fetch result row as an associative array
            $vaccination = mysqli_fetch_assoc($result);
            
            // Calculate status
            $status = getVaccinationStatus($vaccination['repeat_date']);
        } else {
            // No valid ID parameter in URL
            setMessage("No vaccination record found with that ID", "danger");
            redirect("vaccinations.php");
        }
    } else {
        setMessage("Error: " . mysqli_error($conn), "danger");
        redirect("vaccinations.php");
    }
    
    // Close statement
    mysqli_stmt_close($stmt);
}

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-syringe"></i> Vaccination Details</h2>
        <div style="float: right; margin-top: -30px;">
            <a href="vaccination_edit.php?id=<?php echo $vaccination['id']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="vaccinations.php" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <div style="flex: 1; min-width: 300px;">
            <h3>Vaccination Information</h3>
            <table>
                <tr>
                    <th>Vaccine:</th>
                    <td><?php echo $vaccination['vaccine_name']; ?></td>
                </tr>
                <tr>
                    <th>Application Date:</th>
                    <td><?php echo formatDate($vaccination['app_date']); ?></td>
                </tr>
                <tr>
                    <th>Next Date:</th>
                    <td>
                        <?php 
                        if ($vaccination['repeat_date']) {
                            echo formatDate($vaccination['repeat_date']);
                            $days = daysRemaining($vaccination['repeat_date']);
                            if ($days < 0) {
                                echo " <span class='badge badge-danger'>Overdue by " . abs($days) . " days</span>";
                            } else {
                                echo " <span class='badge badge-" . ($days <= 30 ? "warning" : "success") . "'>" . $days . " days left</span>";
                            }
                        } else {
                            echo "N/A";
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td><span class="badge badge-<?php echo $status['class']; ?>"><?php echo $status['text']; ?></span></td>
                </tr>
                <tr>
                    <th>Notes:</th>
                    <td><?php echo $vaccination['explanation'] ? $vaccination['explanation'] : 'No notes'; ?></td>
                </tr>
            </table>
        </div>
        
        <div style="flex: 1; min-width: 300px;">
            <h3>Pet Information</h3>
            <table>
                <tr>
                    <th>Name:</th>
                    <td>
                        <a href="pet_view.php?id=<?php echo $vaccination['pet_id']; ?>">
                            <?php echo $vaccination['pet_name']; ?>
                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Type:</th>
                    <td><?php echo $vaccination['pet_type']; ?></td>
                </tr>
                <tr>
                    <th>Owner:</th>
                    <td>
                        <a href="owner_view.php?id=<?php echo $vaccination['owner_id']; ?>">
                            <?php echo $vaccination['owner_name'] . ' ' . $vaccination['owner_lastname']; ?>
                        </a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
<?php
/**
 * Home Page
 * This is the main dashboard of the Pet Vaccination Tracking System
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Get statistics
$totalOwners = 0;
$totalPets = 0;
$totalVaccinations = 0;
$upcomingVaccinations = 0;

// Count owners
$sql = "SELECT COUNT(*) as count FROM owners";
$result = mysqli_query($conn, $sql);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $totalOwners = $row['count'];
}

// Count pets
$sql = "SELECT COUNT(*) as count FROM pets";
$result = mysqli_query($conn, $sql);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $totalPets = $row['count'];
}

// Count vaccinations
$sql = "SELECT COUNT(*) as count FROM vaccinations";
$result = mysqli_query($conn, $sql);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $totalVaccinations = $row['count'];
}

// Count upcoming vaccinations (due in the next 30 days)
$sql = "SELECT COUNT(*) as count FROM vaccinations WHERE repeat_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
$result = mysqli_query($conn, $sql);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $upcomingVaccinations = $row['count'];
}

// Get recent vaccinations
$sql = "SELECT v.*, p.name as pet_name, p.type as pet_type 
        FROM vaccinations v 
        JOIN pets p ON v.pet_id = p.id 
        ORDER BY v.app_date DESC 
        LIMIT 5";
$recentVaccinations = mysqli_query($conn, $sql);

// Get upcoming vaccinations
$sql = "SELECT v.*, p.name as pet_name, p.type as pet_type 
        FROM vaccinations v 
        JOIN pets p ON v.pet_id = p.id 
        WHERE v.repeat_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ORDER BY v.repeat_date ASC 
        LIMIT 5";
$upcomingVaccinationsList = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
    </div>
    
    <div class="stats-container">
        <div class="stat-card">
            <h3><i class="fas fa-users"></i> Total Owners</h3>
            <div class="number"><?php echo $totalOwners; ?></div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-paw"></i> Total Pets</h3>
            <div class="number"><?php echo $totalPets; ?></div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-syringe"></i> Total Vaccinations</h3>
            <div class="number"><?php echo $totalVaccinations; ?></div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-calendar-alt"></i> Due Soon</h3>
            <div class="number"><?php echo $upcomingVaccinations; ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-calendar-check"></i> Upcoming Vaccinations</h2>
    </div>
    
    <?php if (mysqli_num_rows($upcomingVaccinationsList) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Pet</th>
                    <th>Type</th>
                    <th>Vaccine</th>
                    <th>Due Date</th>
                    <th>Days Left</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($upcomingVaccinationsList)): ?>
                    <tr>
                        <td><?php echo $row['pet_name']; ?></td>
                        <td><?php echo $row['pet_type']; ?></td>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo formatDate($row['repeat_date']); ?></td>
                        <td><?php echo daysRemaining($row['repeat_date']); ?> days</td>
                        <td>
                            <a href="vaccination_edit.php?id=<?php echo $row['id']; ?>" class="btn action-btn btn-warning">
                                <i class="fas fa-edit"></i> Update
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No upcoming vaccinations in the next 30 days.</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-history"></i> Recent Vaccinations</h2>
    </div>
    
    <?php if (mysqli_num_rows($recentVaccinations) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Pet</th>
                    <th>Type</th>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Next Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($recentVaccinations)): ?>
                    <tr>
                        <td><?php echo $row['pet_name']; ?></td>
                        <td><?php echo $row['pet_type']; ?></td>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo formatDate($row['app_date']); ?></td>
                        <td><?php echo $row['repeat_date'] ? formatDate($row['repeat_date']) : 'N/A'; ?></td>
                        <td>
                            <a href="vaccination_view.php?id=<?php echo $row['id']; ?>" class="btn action-btn">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No vaccinations recorded yet.</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Quick Actions</h2>
    </div>
    
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="owner_add.php" class="btn btn-success">
            <i class="fas fa-user-plus"></i> Add New Owner
        </a>
        <a href="pet_add.php" class="btn btn-success">
            <i class="fas fa-paw"></i> Add New Pet
        </a>
        <a href="vaccination_add.php" class="btn btn-success">
            <i class="fas fa-syringe"></i> Record Vaccination
        </a>
        <a href="reports.php" class="btn">
            <i class="fas fa-chart-bar"></i> View Reports
        </a>
    </div>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
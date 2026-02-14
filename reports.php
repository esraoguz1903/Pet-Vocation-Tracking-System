<?php
/**
 * Reports Page
 * This page displays various reports and statistics about the vaccination system
 */

// Include required files
require_once "db_config.php";
require_once "includes/functions.php";

// Start session
session_start();

// Get statistics
$totalOwners = $totalPets = $totalVaccinations = 0;
$overdueVaccinations = $dueSoonVaccinations = 0;
$petsByType = [];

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

// Count overdue vaccinations
$sql = "SELECT COUNT(*) as count FROM vaccinations WHERE repeat_date < CURDATE()";
$result = mysqli_query($conn, $sql);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $overdueVaccinations = $row['count'];
}

// Count vaccinations due soon (next 30 days)
$sql = "SELECT COUNT(*) as count FROM vaccinations WHERE repeat_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
$result = mysqli_query($conn, $sql);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $dueSoonVaccinations = $row['count'];
}

// Get pets by type
$sql = "SELECT type, COUNT(*) as count FROM pets GROUP BY type ORDER BY count DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $petsByType[$row['type']] = $row['count'];
    }
}

// Get most common vaccines
$sql = "SELECT vaccine_name, COUNT(*) as count FROM vaccinations GROUP BY vaccine_name ORDER BY count DESC LIMIT 5";
$mostCommonVaccines = mysqli_query($conn, $sql);

// Get overdue vaccinations with details
$sql = "SELECT v.*, p.name as pet_name, p.type as pet_type, o.name as owner_name, o.lastname as owner_lastname 
        FROM vaccinations v 
        JOIN pets p ON v.pet_id = p.id 
        JOIN owners o ON p.owner_id = o.id 
        WHERE v.repeat_date < CURDATE() 
        ORDER BY v.repeat_date ASC";
$overdueVaccinationsList = mysqli_query($conn, $sql);

// Include header
include_once "includes/header.php";
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-chart-bar"></i> Vaccination System Reports</h2>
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
            <h3><i class="fas fa-exclamation-triangle"></i> Overdue</h3>
            <div class="number" style="color: var(--danger-color);"><?php echo $overdueVaccinations; ?></div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-clock"></i> Due Soon</h3>
            <div class="number" style="color: var(--warning-color);"><?php echo $dueSoonVaccinations; ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-exclamation-circle"></i> Overdue Vaccinations</h2>
    </div>
    
    <?php if (mysqli_num_rows($overdueVaccinationsList) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Pet</th>
                    <th>Type</th>
                    <th>Owner</th>
                    <th>Vaccine</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($overdueVaccinationsList)): ?>
                    <tr>
                        <td><?php echo $row['pet_name']; ?></td>
                        <td><?php echo $row['pet_type']; ?></td>
                        <td><?php echo $row['owner_name'] . ' ' . $row['owner_lastname']; ?></td>
                        <td><?php echo $row['vaccine_name']; ?></td>
                        <td><?php echo formatDate($row['repeat_date']); ?></td>
                        <td><?php echo abs(daysRemaining($row['repeat_date'])); ?> days</td>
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
        <p>No overdue vaccinations found.</p>
    <?php endif; ?>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <div class="card" style="flex: 1; min-width: 300px;">
        <div class="card-header">
            <h2><i class="fas fa-paw"></i> Pets by Type</h2>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($petsByType as $type => $count): ?>
                    <tr>
                        <td><?php echo $type; ?></td>
                        <td><?php echo $count; ?></td>
                        <td><?php echo round(($count / $totalPets) * 100, 1); ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="card" style="flex: 1; min-width: 300px;">
        <div class="card-header">
            <h2><i class="fas fa-syringe"></i> Most Common Vaccines</h2>
        </div>
        
        <?php if (mysqli_num_rows($mostCommonVaccines) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Vaccine</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($mostCommonVaccines)): ?>
                        <tr>
                            <td><?php echo $row['vaccine_name']; ?></td>
                            <td><?php echo $row['count']; ?></td>
                            <td><?php echo round(($row['count'] / $totalVaccinations) * 100, 1); ?>%</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No vaccination data available.</p>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer
include_once "includes/footer.php";

// Close database connection
mysqli_close($conn);
?> 
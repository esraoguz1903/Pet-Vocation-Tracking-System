<?php
/**
 * Helper Functions
 * This file contains common functions used throughout the application
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Set a flash message to be displayed on the next page load
 * 
 * @param string $message The message to display
 * @param string $type The type of message (success, danger, warning)
 * @return void
 */
function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

/**
 * Redirect to another page
 * 
 * @param string $location The URL to redirect to
 * @return void
 */
function redirect($location) {
    header("Location: $location");
    exit;
}

/**
 * Sanitize user input to prevent XSS attacks
 * 
 * @param string $data The data to sanitize
 * @return string The sanitized data
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Format a date from database format to display format
 * 
 * @param string $date The date in Y-m-d format
 * @param string $format The desired output format (default: d/m/Y)
 * @return string The formatted date
 */
function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '';
    $dateObj = new DateTime($date);
    return $dateObj->format($format);
}

/**
 * Check if a date is in the past
 * 
 * @param string $date The date to check
 * @return bool True if the date is in the past, false otherwise
 */
function isDatePast($date) {
    $today = new DateTime();
    $checkDate = new DateTime($date);
    return $checkDate < $today;
}

/**
 * Calculate days remaining until a given date
 * 
 * @param string $date The target date
 * @return int The number of days remaining (negative if date is in the past)
 */
function daysRemaining($date) {
    if (!$date) return null;
    
    $today = new DateTime();
    $targetDate = new DateTime($date);
    $interval = $today->diff($targetDate);
    
    // Return negative days if date is in the past
    return $targetDate < $today ? -$interval->days : $interval->days;
}

/**
 * Get owner name by ID
 * 
 * @param int $ownerId The owner ID
 * @param mysqli $conn Database connection
 * @return string The owner's full name
 */
function getOwnerName($ownerId, $conn) {
    $sql = "SELECT CONCAT(name, ' ', lastname) as full_name FROM owners WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $ownerId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['full_name'];
    }
    
    return "Unknown Owner";
}

/**
 * Get pet name by ID
 * 
 * @param int $petId The pet ID
 * @param mysqli $conn Database connection
 * @return string The pet's name
 */
function getPetName($petId, $conn) {
    $sql = "SELECT name FROM pets WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $petId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['name'];
    }
    
    return "Unknown Pet";
}

/**
 * Get vaccination status based on repeat date
 * 
 * @param string $repeatDate The vaccination repeat date
 * @return array Status information (class and text)
 */
function getVaccinationStatus($repeatDate) {
    if (!$repeatDate) {
        return ['class' => 'success', 'text' => 'Completed'];
    }
    
    $days = daysRemaining($repeatDate);
    
    if ($days < 0) {
        return ['class' => 'danger', 'text' => 'Overdue'];
    } elseif ($days <= 30) {
        return ['class' => 'warning', 'text' => 'Due Soon'];
    } else {
        return ['class' => 'success', 'text' => 'Up to Date'];
    }
}
?> 
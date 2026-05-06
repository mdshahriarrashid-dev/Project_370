<?php
// ============================================
// Auto-Expire Job Posts
// ============================================
// This script is included on page loads to ensure
// expired jobs get marked automatically.
// It works as a PHP-level fallback in case the
// MySQL Event Scheduler is not enabled.
// ============================================

require_once 'db_connect.php';

function autoExpireJobs($conn) {
    $today = date('Y-m-d');
    $sql = "UPDATE jobs SET status = 'expired' WHERE expiry_date < ? AND status = 'active'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $today);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $affected;
}

// Run auto-expire on include
$expired_count = autoExpireJobs($conn);
?>

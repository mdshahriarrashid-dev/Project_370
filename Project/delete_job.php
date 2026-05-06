<?php
require_once 'db_connect.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: manage_jobs.php"); exit(); }

$stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manage_jobs.php?success=Job deleted successfully.");
} else {
    header("Location: manage_jobs.php?error=Failed to delete job.");
}
$stmt->close();
$conn->close();
?>

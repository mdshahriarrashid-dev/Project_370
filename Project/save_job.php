<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location_area = trim($_POST['location_area'] ?? '');
    $job_type = trim($_POST['job_type'] ?? 'Full-Time');
    $salary = trim($_POST['salary'] ?? '');
    $min_cgpa = floatval($_POST['min_cgpa'] ?? 0);
    $min_age = intval($_POST['min_age'] ?? 18);
    $max_age = intval($_POST['max_age'] ?? 65);
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $posted_by = trim($_POST['posted_by'] ?? '');
    $expiry_date = trim($_POST['expiry_date'] ?? '');

    if (empty($title) || empty($company_name) || empty($description) || empty($location_area) || empty($expiry_date)) {
        header("Location: post_job.php?error=Please fill in all required fields.");
        exit();
    }
    if (strtotime($expiry_date) <= time()) {
        header("Location: post_job.php?error=Expiry date must be in the future.");
        exit();
    }
    if ($min_age > $max_age) {
        header("Location: post_job.php?error=Min age cannot exceed max age.");
        exit();
    }

    $sql = "INSERT INTO jobs (title, company_name, description, location_area, job_type, salary, min_cgpa, min_age, max_age, contact_email, contact_phone, posted_by, expiry_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssdiiisss", $title, $company_name, $description, $location_area, $job_type, $salary, $min_cgpa, $min_age, $max_age, $contact_email, $contact_phone, $posted_by, $expiry_date);

    if ($stmt->execute()) {
        header("Location: view_job.php?id=" . $stmt->insert_id . "&success=Job posted successfully!");
    } else {
        header("Location: post_job.php?error=Failed to post job.");
    }
    $stmt->close();
} else {
    header("Location: post_job.php");
}
$conn->close();
?>

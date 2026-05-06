<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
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
    $status = trim($_POST['status'] ?? 'active');

    if (empty($title) || empty($company_name) || empty($description) || empty($location_area) || empty($expiry_date)) {
        header("Location: edit_job.php?id=$id&error=Please fill required fields.");
        exit();
    }

    $sql = "UPDATE jobs SET title=?, company_name=?, description=?, location_area=?, job_type=?, salary=?, min_cgpa=?, min_age=?, max_age=?, contact_email=?, contact_phone=?, posted_by=?, expiry_date=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssdiiissssi", $title, $company_name, $description, $location_area, $job_type, $salary, $min_cgpa, $min_age, $max_age, $contact_email, $contact_phone, $posted_by, $expiry_date, $status, $id);

    if ($stmt->execute()) {
        header("Location: view_job.php?id=$id&success=Job updated successfully!");
    } else {
        header("Location: edit_job.php?id=$id&error=Update failed.");
    }
    $stmt->close();
} else {
    header("Location: manage_jobs.php");
}
$conn->close();
?>

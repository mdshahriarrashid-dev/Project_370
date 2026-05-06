<?php
require_once 'db_connect.php';
require_once 'auto_expire.php';

$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';
$sql = "SELECT * FROM jobs";
$params = []; $types = "";

if (!empty($filter_status)) {
    $sql .= " WHERE status = ?";
    $params[] = $filter_status;
    $types .= "s";
}
$sql .= " ORDER BY posted_date DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();

// Count by status
$counts = $conn->query("SELECT status, COUNT(*) as cnt FROM jobs GROUP BY status");
$status_counts = ['active'=>0,'expired'=>0,'closed'=>0];
if ($counts) { while ($r = $counts->fetch_assoc()) { $status_counts[$r['status']] = $r['cnt']; } }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - LocalJobs</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo"><span class="logo-icon">&#128188;</span> LocalJobs</a>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Browse Jobs</a>
                <a href="post_job.php" class="nav-link btn-post">+ Post a Job</a>
                <a href="manage_jobs.php" class="nav-link active">Manage Jobs</a>
            </div>
        </div>
    </nav>

    <main class="container page-content">
        <h1 class="page-title">Manage Job Listings</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">&#10004; <?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">&#9888; <?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <!-- Status Tabs -->
        <div class="status-tabs">
            <a href="manage_jobs.php" class="status-tab <?php echo empty($filter_status)?'active':''; ?>">All (<?php echo array_sum($status_counts); ?>)</a>
            <a href="manage_jobs.php?status=active" class="status-tab <?php echo ($filter_status==='active')?'active':''; ?>">Active (<?php echo $status_counts['active']; ?>)</a>
            <a href="manage_jobs.php?status=expired" class="status-tab <?php echo ($filter_status==='expired')?'active':''; ?>">Expired (<?php echo $status_counts['expired']; ?>)</a>
            <a href="manage_jobs.php?status=closed" class="status-tab <?php echo ($filter_status==='closed')?'active':''; ?>">Closed (<?php echo $status_counts['closed']; ?>)</a>
        </div>

        <?php if ($expired_count > 0): ?>
            <div class="alert alert-info">&#9200; <?php echo $expired_count; ?> job(s) were auto-expired just now.</div>
        <?php endif; ?>

        <!-- Jobs Table -->
        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="manage-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($job = $result->fetch_assoc()): ?>
                    <tr class="status-row-<?php echo $job['status']; ?>">
                        <td><?php echo $job['id']; ?></td>
                        <td><a href="view_job.php?id=<?php echo $job['id']; ?>"><?php echo htmlspecialchars($job['title']); ?></a></td>
                        <td><?php echo htmlspecialchars($job['company_name']); ?></td>
                        <td><?php echo htmlspecialchars($job['location_area']); ?></td>
                        <td><?php echo htmlspecialchars($job['job_type']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($job['expiry_date'])); ?></td>
                        <td><span class="status-badge status-<?php echo $job['status']; ?>"><?php echo ucfirst($job['status']); ?></span></td>
                        <td class="action-cell">
                            <a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn-sm btn-edit">Edit</a>
                            <a href="delete_job.php?id=<?php echo $job['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Delete this job?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="no-jobs"><p>No jobs found.</p></div>
        <?php endif; ?>
    </main>
    <footer class="footer"><div class="container"><p>&copy; <?php echo date('Y'); ?> LocalJobs</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php $stmt->close(); $conn->close(); ?>

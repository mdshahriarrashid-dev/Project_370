<?php
require_once 'db_connect.php';
require_once 'auto_expire.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit(); }

$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();
$stmt->close();

if (!$job) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['title']); ?> - LocalJobs</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo"><span class="logo-icon">&#128188;</span> LocalJobs</a>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Browse Jobs</a>
                <a href="post_job.php" class="nav-link btn-post">+ Post a Job</a>
                <a href="manage_jobs.php" class="nav-link">Manage Jobs</a>
            </div>
        </div>
    </nav>

    <main class="container page-content">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">&#10004; <?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <div class="job-detail-card">
            <div class="job-detail-header">
                <div>
                    <h1><?php echo htmlspecialchars($job['title']); ?></h1>
                    <p class="job-company-large"><?php echo htmlspecialchars($job['company_name']); ?></p>
                </div>
                <span class="job-type-badge badge-<?php echo strtolower(str_replace('-','',$job['job_type'])); ?>">
                    <?php echo htmlspecialchars($job['job_type']); ?>
                </span>
            </div>

            <?php if ($job['status'] === 'expired'): ?>
                <div class="alert alert-error">&#9888; This job listing has expired.</div>
            <?php endif; ?>

            <div class="detail-meta-grid">
                <div class="detail-meta-item">
                    <span class="meta-label">&#128205; Location</span>
                    <span class="meta-value"><?php echo htmlspecialchars($job['location_area']); ?></span>
                </div>
                <?php if ($job['salary']): ?>
                <div class="detail-meta-item">
                    <span class="meta-label">&#128176; Salary</span>
                    <span class="meta-value"><?php echo htmlspecialchars($job['salary']); ?></span>
                </div>
                <?php endif; ?>
                <div class="detail-meta-item">
                    <span class="meta-label">&#127891; Min CGPA</span>
                    <span class="meta-value"><?php echo number_format($job['min_cgpa'], 2); ?></span>
                </div>
                <div class="detail-meta-item">
                    <span class="meta-label">&#128100; Age Range</span>
                    <span class="meta-value"><?php echo $job['min_age']; ?> - <?php echo $job['max_age']; ?> years</span>
                </div>
                <div class="detail-meta-item">
                    <span class="meta-label">&#128197; Posted</span>
                    <span class="meta-value"><?php echo date('M d, Y', strtotime($job['posted_date'])); ?></span>
                </div>
                <div class="detail-meta-item">
                    <span class="meta-label">&#9200; Expires</span>
                    <span class="meta-value"><?php echo date('M d, Y', strtotime($job['expiry_date'])); ?></span>
                </div>
            </div>

            <div class="job-description-full">
                <h2>Job Description</h2>
                <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
            </div>

            <?php if ($job['contact_email'] || $job['contact_phone']): ?>
            <div class="contact-section">
                <h2>Contact Information</h2>
                <?php if ($job['contact_email']): ?>
                    <p>&#9993; Email: <a href="mailto:<?php echo htmlspecialchars($job['contact_email']); ?>"><?php echo htmlspecialchars($job['contact_email']); ?></a></p>
                <?php endif; ?>
                <?php if ($job['contact_phone']): ?>
                    <p>&#128222; Phone: <?php echo htmlspecialchars($job['contact_phone']); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($job['posted_by']): ?>
                <p class="posted-by-info">Posted by: <?php echo htmlspecialchars($job['posted_by']); ?></p>
            <?php endif; ?>

            <div class="detail-actions">
                <a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn btn-primary">Edit Job</a>
                <a href="delete_job.php?id=<?php echo $job['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this job?');">Delete Job</a>
                <a href="index.php" class="btn btn-secondary">Back to Listings</a>
            </div>
        </div>
    </main>

    <footer class="footer"><div class="container"><p>&copy; <?php echo date('Y'); ?> LocalJobs</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>

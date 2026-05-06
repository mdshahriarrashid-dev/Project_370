<?php
require_once 'db_connect.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: manage_jobs.php"); exit(); }

$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) { header("Location: manage_jobs.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job - LocalJobs</title>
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
        <div class="form-container">
            <h1 class="page-title">Edit Job Listing</h1>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">&#9888; <?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form action="update_job.php" method="POST" class="job-form">
                <input type="hidden" name="id" value="<?php echo $job['id']; ?>">
                
                <div class="form-group">
                    <label for="title">Job Title <span class="required">*</span></label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($job['title']); ?>">
                </div>
                <div class="form-group">
                    <label for="company_name">Company Name <span class="required">*</span></label>
                    <input type="text" id="company_name" name="company_name" required value="<?php echo htmlspecialchars($job['company_name']); ?>">
                </div>
                <div class="form-group">
                    <label for="description">Job Description <span class="required">*</span></label>
                    <textarea id="description" name="description" rows="6" required><?php echo htmlspecialchars($job['description']); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="location_area">Location / Area <span class="required">*</span></label>
                        <input type="text" id="location_area" name="location_area" required value="<?php echo htmlspecialchars($job['location_area']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="job_type">Job Type</label>
                        <select id="job_type" name="job_type">
                            <?php foreach(['Full-Time','Part-Time','Internship','Contract','Freelance'] as $t): ?>
                                <option value="<?php echo $t; ?>" <?php echo ($job['job_type']===$t)?'selected':''; ?>><?php echo $t; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="salary">Salary</label>
                    <input type="text" id="salary" name="salary" value="<?php echo htmlspecialchars($job['salary']); ?>">
                </div>

                <h3 class="form-section-title">Eligibility Requirements</h3>
                <div class="form-row three-col">
                    <div class="form-group">
                        <label for="min_cgpa">Minimum CGPA</label>
                        <input type="number" id="min_cgpa" name="min_cgpa" step="0.01" min="0" max="4.00" value="<?php echo $job['min_cgpa']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="min_age">Min Age</label>
                        <input type="number" id="min_age" name="min_age" min="16" max="70" value="<?php echo $job['min_age']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="max_age">Max Age</label>
                        <input type="number" id="max_age" name="max_age" min="16" max="70" value="<?php echo $job['max_age']; ?>">
                    </div>
                </div>

                <h3 class="form-section-title">Contact Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_email">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($job['contact_email']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="contact_phone">Contact Phone</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($job['contact_phone']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="posted_by">Posted By</label>
                    <input type="text" id="posted_by" name="posted_by" value="<?php echo htmlspecialchars($job['posted_by']); ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date <span class="required">*</span></label>
                        <input type="date" id="expiry_date" name="expiry_date" required value="<?php echo $job['expiry_date']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo ($job['status']==='active')?'selected':''; ?>>Active</option>
                            <option value="expired" <?php echo ($job['status']==='expired')?'selected':''; ?>>Expired</option>
                            <option value="closed" <?php echo ($job['status']==='closed')?'selected':''; ?>>Closed</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">Update Job</button>
                    <a href="manage_jobs.php" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </main>
    <footer class="footer"><div class="container"><p>&copy; <?php echo date('Y'); ?> LocalJobs</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>

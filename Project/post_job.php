<?php
// ============================================
// Feature 1: Job Posting - Post a New Job Form
// ============================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Local Job Board</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo">
                <span class="logo-icon">&#128188;</span> LocalJobs
            </a>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Browse Jobs</a>
                <a href="post_job.php" class="nav-link active btn-post">+ Post a Job</a>
                <a href="manage_jobs.php" class="nav-link">Manage Jobs</a>
            </div>
        </div>
    </nav>

    <main class="container page-content">
        <div class="form-container">
            <h1 class="page-title">Post a New Job</h1>
            <p class="page-subtitle">Fill in the details below to post a job listing.</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    &#9888; <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="save_job.php" method="POST" class="job-form" id="postJobForm">
                
                <!-- Job Title -->
                <div class="form-group">
                    <label for="title">Job Title <span class="required">*</span></label>
                    <input type="text" id="title" name="title" required 
                           placeholder="e.g. Software Engineer, Marketing Manager">
                </div>

                <!-- Company Name -->
                <div class="form-group">
                    <label for="company_name">Company Name <span class="required">*</span></label>
                    <input type="text" id="company_name" name="company_name" required 
                           placeholder="e.g. Tech Solutions Ltd.">
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Job Description <span class="required">*</span></label>
                    <textarea id="description" name="description" rows="6" required 
                              placeholder="Describe the role, responsibilities, and requirements..."></textarea>
                </div>

                <!-- Two Column Row -->
                <div class="form-row">
                    <!-- Location -->
                    <div class="form-group">
                        <label for="location_area">Location / Area <span class="required">*</span></label>
                        <input type="text" id="location_area" name="location_area" required 
                               placeholder="e.g. Dhanmondi, Gulshan, Mirpur">
                    </div>

                    <!-- Job Type -->
                    <div class="form-group">
                        <label for="job_type">Job Type <span class="required">*</span></label>
                        <select id="job_type" name="job_type" required>
                            <option value="">Select Type</option>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Internship">Internship</option>
                            <option value="Contract">Contract</option>
                            <option value="Freelance">Freelance</option>
                        </select>
                    </div>
                </div>

                <!-- Salary -->
                <div class="form-group">
                    <label for="salary">Salary (Optional)</label>
                    <input type="text" id="salary" name="salary" 
                           placeholder="e.g. 25,000 - 40,000 BDT / month">
                </div>

                <!-- CGPA and Age Requirements -->
                <h3 class="form-section-title">Eligibility Requirements</h3>
                
                <div class="form-row three-col">
                    <!-- Min CGPA -->
                    <div class="form-group">
                        <label for="min_cgpa">Minimum CGPA</label>
                        <input type="number" id="min_cgpa" name="min_cgpa" step="0.01" 
                               min="0" max="4.00" value="0.00" placeholder="e.g. 3.00">
                        <small>Scale of 4.00 (0 = no requirement)</small>
                    </div>

                    <!-- Min Age -->
                    <div class="form-group">
                        <label for="min_age">Minimum Age</label>
                        <input type="number" id="min_age" name="min_age" 
                               min="16" max="70" value="18" placeholder="e.g. 18">
                    </div>

                    <!-- Max Age -->
                    <div class="form-group">
                        <label for="max_age">Maximum Age</label>
                        <input type="number" id="max_age" name="max_age" 
                               min="16" max="70" value="65" placeholder="e.g. 35">
                    </div>
                </div>

                <!-- Contact Info -->
                <h3 class="form-section-title">Contact Information</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_email">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" 
                               placeholder="hr@company.com">
                    </div>
                    <div class="form-group">
                        <label for="contact_phone">Contact Phone</label>
                        <input type="text" id="contact_phone" name="contact_phone" 
                               placeholder="+880 1XXXXXXXXX">
                    </div>
                </div>

                <!-- Posted By -->
                <div class="form-group">
                    <label for="posted_by">Posted By</label>
                    <input type="text" id="posted_by" name="posted_by" 
                           placeholder="Your name or department">
                </div>

                <!-- Expiry Date -->
                <div class="form-group">
                    <label for="expiry_date">Listing Expiry Date <span class="required">*</span></label>
                    <input type="date" id="expiry_date" name="expiry_date" required>
                    <small>Job listing will automatically expire after this date.</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">Publish Job</button>
                    <a href="index.php" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> LocalJobs - Your City Job Board. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

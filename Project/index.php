<?php
require_once 'db_connect.php';
require_once 'auto_expire.php';

// ============================================
// Homepage - Job Listing with Filters
// Feature 2: Location, CGPA, Age based filtering
// Feature 3: Auto-expired jobs are hidden
// ============================================

// Get filter values from GET parameters
$filter_location = isset($_GET['location']) ? trim($_GET['location']) : '';
$filter_cgpa = isset($_GET['cgpa']) ? floatval($_GET['cgpa']) : '';
$filter_age = isset($_GET['age']) ? intval($_GET['age']) : '';
$filter_job_type = isset($_GET['job_type']) ? trim($_GET['job_type']) : '';
$search_keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Build the query with filters
$sql = "SELECT * FROM jobs WHERE status = 'active'";
$params = [];
$types = "";

if (!empty($search_keyword)) {
    $sql .= " AND (title LIKE ? OR company_name LIKE ? OR description LIKE ?)";
    $keyword_param = "%" . $search_keyword . "%";
    $params[] = $keyword_param;
    $params[] = $keyword_param;
    $params[] = $keyword_param;
    $types .= "sss";
}

if (!empty($filter_location)) {
    $sql .= " AND location_area LIKE ?";
    $params[] = "%" . $filter_location . "%";
    $types .= "s";
}

if ($filter_cgpa !== '') {
    $sql .= " AND min_cgpa <= ?";
    $params[] = $filter_cgpa;
    $types .= "d";
}

if ($filter_age !== '') {
    $sql .= " AND min_age <= ? AND max_age >= ?";
    $params[] = $filter_age;
    $params[] = $filter_age;
    $types .= "ii";
}

if (!empty($filter_job_type)) {
    $sql .= " AND job_type = ?";
    $params[] = $filter_job_type;
    $types .= "s";
}

$sql .= " ORDER BY posted_date DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get distinct locations for filter dropdown
$loc_query = "SELECT DISTINCT location_area FROM jobs WHERE status = 'active' ORDER BY location_area";
$loc_result = $conn->query($loc_query);
$locations = [];
if ($loc_result) {
    while ($loc_row = $loc_result->fetch_assoc()) {
        $locations[] = $loc_row['location_area'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Job Board - Find Jobs in Your City</title>
    <meta name="description" content="Find the best local jobs in your city. Filter by location, CGPA, age and more.">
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
                <a href="index.php" class="nav-link active">Browse Jobs</a>
                <a href="post_job.php" class="nav-link btn-post">+ Post a Job</a>
                <a href="manage_jobs.php" class="nav-link">Manage Jobs</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Find Your Dream Job <span class="highlight">Locally</span></h1>
            <p class="hero-subtitle">Discover opportunities right in your city. Filter by location, qualifications, and more.</p>
            
            <!-- Search Bar -->
            <form method="GET" action="index.php" class="search-form">
                <div class="search-bar">
                    <input type="text" name="keyword" placeholder="Search jobs by title, company, or keyword..." 
                           value="<?php echo htmlspecialchars($search_keyword); ?>" class="search-input">
                    <button type="submit" class="search-btn">Search</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container main-content">
        <div class="content-grid">
            
            <!-- Filter Sidebar -->
            <aside class="filter-sidebar">
                <form method="GET" action="index.php" id="filterForm">
                    <h3 class="filter-title">&#128269; Filter Jobs</h3>

                    <!-- Location Filter -->
                    <div class="filter-group">
                        <label for="location">Location / Area</label>
                        <select name="location" id="location" class="filter-select">
                            <option value="">All Locations</option>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?php echo htmlspecialchars($loc); ?>" 
                                    <?php echo ($filter_location === $loc) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($loc); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- CGPA Filter -->
                    <div class="filter-group">
                        <label for="cgpa">Your CGPA</label>
                        <input type="number" name="cgpa" id="cgpa" step="0.01" min="0" max="4.00"
                               placeholder="e.g. 3.50" class="filter-input"
                               value="<?php echo ($filter_cgpa !== '') ? htmlspecialchars($filter_cgpa) : ''; ?>">
                        <small class="filter-hint">Shows jobs matching your CGPA</small>
                    </div>

                    <!-- Age Filter -->
                    <div class="filter-group">
                        <label for="age">Your Age</label>
                        <input type="number" name="age" id="age" min="16" max="70"
                               placeholder="e.g. 25" class="filter-input"
                               value="<?php echo ($filter_age !== '') ? htmlspecialchars($filter_age) : ''; ?>">
                        <small class="filter-hint">Shows jobs within your age range</small>
                    </div>

                    <!-- Job Type Filter -->
                    <div class="filter-group">
                        <label for="job_type">Job Type</label>
                        <select name="job_type" id="job_type" class="filter-select">
                            <option value="">All Types</option>
                            <option value="Full-Time" <?php echo ($filter_job_type === 'Full-Time') ? 'selected' : ''; ?>>Full-Time</option>
                            <option value="Part-Time" <?php echo ($filter_job_type === 'Part-Time') ? 'selected' : ''; ?>>Part-Time</option>
                            <option value="Internship" <?php echo ($filter_job_type === 'Internship') ? 'selected' : ''; ?>>Internship</option>
                            <option value="Contract" <?php echo ($filter_job_type === 'Contract') ? 'selected' : ''; ?>>Contract</option>
                            <option value="Freelance" <?php echo ($filter_job_type === 'Freelance') ? 'selected' : ''; ?>>Freelance</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-filter">Apply Filters</button>
                    <a href="index.php" class="btn btn-clear">Clear All</a>
                </form>
            </aside>

            <!-- Job Listings -->
            <section class="job-listings">
                <div class="listings-header">
                    <h2>Available Jobs</h2>
                    <span class="job-count"><?php echo $result->num_rows; ?> job(s) found</span>
                </div>

                <?php if ($result->num_rows > 0): ?>
                    <?php while ($job = $result->fetch_assoc()): ?>
                        <div class="job-card">
                            <div class="job-card-header">
                                <div>
                                    <h3 class="job-title">
                                        <a href="view_job.php?id=<?php echo $job['id']; ?>">
                                            <?php echo htmlspecialchars($job['title']); ?>
                                        </a>
                                    </h3>
                                    <p class="job-company"><?php echo htmlspecialchars($job['company_name']); ?></p>
                                </div>
                                <span class="job-type-badge badge-<?php echo strtolower(str_replace('-', '', $job['job_type'])); ?>">
                                    <?php echo htmlspecialchars($job['job_type']); ?>
                                </span>
                            </div>
                            
                            <p class="job-description-preview">
                                <?php echo htmlspecialchars(substr($job['description'], 0, 180)) . '...'; ?>
                            </p>
                            
                            <div class="job-meta">
                                <span class="meta-item">&#128205; <?php echo htmlspecialchars($job['location_area']); ?></span>
                                <?php if ($job['salary']): ?>
                                    <span class="meta-item">&#128176; <?php echo htmlspecialchars($job['salary']); ?></span>
                                <?php endif; ?>
                                <span class="meta-item">&#127891; Min CGPA: <?php echo number_format($job['min_cgpa'], 2); ?></span>
                                <span class="meta-item">&#128100; Age: <?php echo $job['min_age']; ?>-<?php echo $job['max_age']; ?></span>
                            </div>

                            <div class="job-card-footer">
                                <span class="posted-date">Posted: <?php echo date('M d, Y', strtotime($job['posted_date'])); ?></span>
                                <span class="expiry-date">
                                    <?php
                                    $expiry = new DateTime($job['expiry_date']);
                                    $today = new DateTime();
                                    $diff = $today->diff($expiry)->days;
                                    if ($diff <= 3) {
                                        echo '<span class="expiring-soon">Expires in ' . $diff . ' day(s)!</span>';
                                    } else {
                                        echo 'Expires: ' . date('M d, Y', strtotime($job['expiry_date']));
                                    }
                                    ?>
                                </span>
                                <a href="view_job.php?id=<?php echo $job['id']; ?>" class="btn btn-view">View Details</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-jobs">
                        <p>&#128533; No jobs found matching your criteria.</p>
                        <a href="index.php" class="btn btn-primary">Clear Filters</a>
                    </div>
                <?php endif; ?>
            </section>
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
<?php
$stmt->close();
$conn->close();
?>

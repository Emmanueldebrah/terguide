<?php
$root = '';
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Brahemma Tertiary Guide</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🎓 Brahemma Tertiary Guide</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="universities.php">Universities</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="cutoff-points.php">Cut-off Points</a></li>
                <li><a href="compare.php">Compare</a></li>
                <li><a href="career-guidance.php">Career Guidance</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Explore Courses</h1>
            <p>Find the perfect course for your academic interests</p>
        </div>
    </section>

    <!-- Search Section -->
    <div class="container">
        <div class="search-filter-section">
            <div class="search-box">
                <input type="text" id="search-courses" placeholder="🔍 Search courses...">
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <section style="padding: 40px 20px;">
        <div class="container">
            <div class="courses-grid">
                <?php
                $sql = "SELECT c.*, u.name as university_name FROM courses c 
                        LEFT JOIN universities u ON c.university_id = u.id 
                        ORDER BY c.name ASC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '
                        <div class="course-card">
                            <h3>' . htmlspecialchars($row['name']) . '</h3>
                            <div class="course-meta">
                                <span>🏫 ' . htmlspecialchars($row['university_name'] ?? 'N/A') . '</span>
                                <span>⏱️ ' . htmlspecialchars($row['duration'] ?? 'N/A') . '</span>
                            </div>
                            <p class="course-description">' . htmlspecialchars($row['faculty'] ?? 'General') . '</p>
                            <p class="course-description">' . (isset($row['description']) ? substr($row['description'], 0, 150) . '...' : 'No description available') . '</p>
                            <a href="university-details.php?id=' . $row['university_id'] . '" class="btn btn-primary btn-small">View University</a>
                        </div>
                        ';
                    }
                } else {
                    echo '<p style="grid-column: 1/-1; text-align: center; color: #6B7280;">No courses found.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Brahemma</h3>
                    <p>Helping Ghanaian SHS students choose the right tertiary institution for their future.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="universities.php">Universities</a></li>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>Email: info@brahemma.com</p>
                    <p>Phone: +233 XXX XXX XXX</p>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        <a href="#">Facebook</a>
                        <a href="#">Twitter</a>
                        <a href="#">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Brahemma Tertiary Guide. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

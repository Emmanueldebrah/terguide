<?php
$root = '';
include 'includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    header('Location: universities.php');
    exit;
}

$sql = "SELECT * FROM universities WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header('Location: universities.php');
    exit;
}

$university = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($university['name']); ?> - Brahemma Tertiary Guide</title>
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

    <!-- University Details -->
    <section class="university-details">
        <div class="container">
            <!-- Header -->
            <div class="details-header">
                <h1><?php echo htmlspecialchars($university['name']); ?></h1>
                <div class="details-meta">
                    <div class="meta-item">
                        <span class="meta-label">📍 Location:</span>
                        <span><?php echo htmlspecialchars($university['location']); ?>, <?php echo htmlspecialchars($university['region']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">🏫 Type:</span>
                        <span><?php echo htmlspecialchars($university['type']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">📞 Phone:</span>
                        <span><?php echo htmlspecialchars($university['phone']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">📧 Email:</span>
                        <span><?php echo htmlspecialchars($university['email']); ?></span>
                    </div>
                </div>
                <?php if (!empty($university['website'])): ?>
                <a href="<?php echo htmlspecialchars($university['website']); ?>" target="_blank" class="btn btn-primary">Visit Official Website</a>
                <?php endif; ?>
            </div>

            <!-- About Section -->
            <div class="details-section">
                <h2>About <?php echo htmlspecialchars($university['name']); ?></h2>
                <p><?php echo htmlspecialchars($university['description']); ?></p>

                <?php if (!empty($university['history'])): ?>
                <h3>History</h3>
                <p><?php echo htmlspecialchars($university['history']); ?></p>
                <?php endif; ?>

                <?php if (!empty($university['mission'])): ?>
                <h3>Mission</h3>
                <p><?php echo htmlspecialchars($university['mission']); ?></p>
                <?php endif; ?>

                <?php if (!empty($university['vision'])): ?>
                <h3>Vision</h3>
                <p><?php echo htmlspecialchars($university['vision']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Courses Section -->
            <div class="details-section">
                <h2>Courses Offered</h2>
                <?php
                $courses_sql = "SELECT * FROM courses WHERE university_id = $id";
                $courses_result = $conn->query($courses_sql);

                if ($courses_result->num_rows > 0) {
                    echo '<div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Course Name</th>
                                    <th>Faculty</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>';

                    while ($course = $courses_result->fetch_assoc()) {
                        echo '<tr>
                            <td>' . htmlspecialchars($course['name']) . '</td>
                            <td>' . htmlspecialchars($course['faculty']) . '</td>
                            <td>' . htmlspecialchars($course['duration']) . '</td>
                        </tr>';
                    }

                    echo '</tbody>
                        </table>
                    </div>';
                } else {
                    echo '<p>No courses information available at this time.</p>';
                }
                ?>
            </div>

            <!-- Cut-off Points Section -->
            <div class="details-section">
                <h2>Cut-off Points</h2>
                <?php
                $cutoff_sql = "SELECT cp.*, c.name as course_name FROM cutoff_points cp 
                              LEFT JOIN courses c ON cp.course_id = c.id 
                              WHERE cp.university_id = $id 
                              ORDER BY cp.year DESC, cp.cutoff_value DESC";
                $cutoff_result = $conn->query($cutoff_sql);

                if ($cutoff_result->num_rows > 0) {
                    echo '<div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Cut-off Point</th>
                                    <th>Subject Requirements</th>
                                </tr>
                            </thead>
                            <tbody>';

                    while ($cutoff = $cutoff_result->fetch_assoc()) {
                        echo '<tr>
                            <td>' . htmlspecialchars($cutoff['course_name'] ?? 'N/A') . '</td>
                            <td>' . htmlspecialchars($cutoff['year']) . '</td>
                            <td>' . htmlspecialchars($cutoff['cutoff_value']) . '</td>
                            <td>' . htmlspecialchars($cutoff['subject_requirements'] ?? 'N/A') . '</td>
                        </tr>';
                    }

                    echo '</tbody>
                        </table>
                    </div>';
                } else {
                    echo '<p>No cut-off points information available at this time.</p>';
                }
                ?>
            </div>

            <!-- Facilities Section -->
            <div class="details-section">
                <h2>Campus Facilities</h2>
                <?php
                $facilities_sql = "SELECT * FROM facilities WHERE university_id = $id";
                $facilities_result = $conn->query($facilities_sql);

                if ($facilities_result->num_rows > 0) {
                    echo '<div class="facilities-grid">';

                    while ($facility = $facilities_result->fetch_assoc()) {
                        echo '<div class="facility-item">
                            <div class="facility-icon">' . htmlspecialchars($facility['icon']) . '</div>
                            <div class="facility-name">' . htmlspecialchars($facility['name']) . '</div>
                        </div>';
                    }

                    echo '</div>';
                } else {
                    echo '<p>No facilities information available at this time.</p>';
                }
                ?>
            </div>

            <!-- Contact Section -->
            <div class="details-section">
                <h2>Contact Information</h2>
                <div class="details-meta">
                    <div class="meta-item">
                        <span class="meta-label">📍 Address:</span>
                        <span><?php echo htmlspecialchars($university['location']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">📞 Phone:</span>
                        <span><?php echo htmlspecialchars($university['phone']); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">📧 Email:</span>
                        <span><?php echo htmlspecialchars($university['email']); ?></span>
                    </div>
                    <?php if (!empty($university['website'])): ?>
                    <div class="meta-item">
                        <span class="meta-label">🌐 Website:</span>
                        <span><a href="<?php echo htmlspecialchars($university['website']); ?>" target="_blank"><?php echo htmlspecialchars($university['website']); ?></a></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Back Button -->
            <div style="margin-top: 2rem;">
                <a href="universities.php" class="btn btn-primary">← Back to Universities</a>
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

<?php
$root = '';
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cut-off Points - Brahemma Tertiary Guide</title>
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
            <h1>Cut-off Points</h1>
            <p>Check the latest cut-off points for all courses</p>
        </div>
    </section>

    <!-- Search and Filter -->
    <div class="container">
        <div class="search-filter-section">
            <div class="search-box">
                <input type="text" id="search-cutoff" placeholder="🔍 Search by university or course...">
            </div>
            <div class="filters">
                <div class="filter-group">
                    <label for="year-filter">Academic Year</label>
                    <select id="year-filter">
                        <option value="">All Years</option>
                        <option value="2024">2024/2025</option>
                        <option value="2023">2023/2024</option>
                        <option value="2022">2022/2023</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Cut-off Points Table -->
    <section style="padding: 40px 20px;">
        <div class="container">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>University</th>
                            <th>Course</th>
                            <th>Academic Year</th>
                            <th>Cut-off Point</th>
                            <th>Subject Requirements</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT cp.*, u.name as university_name, c.name as course_name 
                                FROM cutoff_points cp 
                                LEFT JOIN universities u ON cp.university_id = u.id 
                                LEFT JOIN courses c ON cp.course_id = c.id 
                                ORDER BY cp.year DESC, cp.cutoff_value ASC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '
                                <tr>
                                    <td>' . htmlspecialchars($row['university_name'] ?? 'N/A') . '</td>
                                    <td>' . htmlspecialchars($row['course_name'] ?? 'N/A') . '</td>
                                    <td>' . htmlspecialchars($row['year']) . '/'.($row['year']+1) . '</td>
                                    <td><strong>' . htmlspecialchars($row['cutoff_value']) . '</strong></td>
                                    <td>' . htmlspecialchars($row['subject_requirements'] ?? 'N/A') . '</td>
                                </tr>
                                ';
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align: center; color: #6B7280;">No cut-off points data available.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Information Box -->
            <div style="background: #FEF3C7; border-left: 4px solid #F59E0B; padding: 1.5rem; border-radius: 8px; margin-top: 2rem;">
                <h3 style="color: #92400E; margin-bottom: 0.5rem;">📌 Important Information</h3>
                <p style="color: #78350F; margin: 0;">
                    Cut-off points are the minimum aggregate scores required for admission into specific programmes at tertiary institutions. 
                    These points are determined based on the number of applicants, available spaces, and academic performance of applicants. 
                    Always check with the institution directly for the most current information.
                </p>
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

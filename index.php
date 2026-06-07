<?php
$root = '';
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brahemma Tertiary Guide - Find Your Future</title>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Find the Best Tertiary Institution in Ghana</h1>
            <p>Explore universities, courses, cut-off points, and admission requirements all in one place.</p>
            <div class="hero-buttons">
                <a href="universities.php" class="btn btn-primary">Explore Schools</a>
                <a href="courses.php" class="btn btn-secondary">View Courses</a>
            </div>

            <!-- Stats Section -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number">50</div>
                    <div class="stat-label">Tertiary Institutions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">500</div>
                    <div class="stat-label">Courses Available</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">10</div>
                    <div class="stat-label">Regions Covered</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">100</div>
                    <div class="stat-label">Career Paths</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Universities -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Featured Universities</h2>
            <p class="section-subtitle">Explore some of Ghana's leading tertiary institutions</p>

            <div class="universities-grid">
                <?php
                $sql = "SELECT * FROM universities LIMIT 6";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '
                        <div class="university-card" data-type="' . $row['type'] . '" data-region="' . $row['region'] . '">
                            <div class="university-card-header">
                                ' . substr($row['name'], 0, 1) . '
                            </div>
                            <div class="university-card-body">
                                <h3 class="university-card-title">' . htmlspecialchars($row['name']) . '</h3>
                                <div class="university-card-meta">
                                    <span>📍 ' . htmlspecialchars($row['region']) . '</span>
                                    <span>🏫 ' . htmlspecialchars($row['type']) . '</span>
                                </div>
                                <p class="university-card-description">' . substr($row['description'], 0, 100) . '...</p>
                                <div class="university-card-footer">
                                    <a href="university-details.php?id=' . $row['id'] . '" class="btn btn-primary btn-small">View Details</a>
                                </div>
                            </div>
                        </div>
                        ';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose Brahemma?</h2>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3>Course Discovery</h3>
                    <p>Browse through hundreds of courses offered by tertiary institutions across Ghana.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Cut-Off Checker</h3>
                    <p>Check the latest cut-off points for your desired courses and institutions.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚖️</div>
                    <h3>School Comparison</h3>
                    <p>Compare up to 3 schools side-by-side to make the best decision.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏛️</div>
                    <h3>Facilities Explorer</h3>
                    <p>Explore the facilities and amenities available at each institution.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Career Guidance</h3>
                    <p>Get expert advice on career paths and university selection.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Admission Info</h3>
                    <p>Access detailed admission requirements and application guidelines.</p>
                </div>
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

<?php
$root = '';
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universities - Brahemma Tertiary Guide</title>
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
            <h1>Explore Tertiary Institutions</h1>
            <p>Find the perfect university for your academic journey</p>
        </div>
    </section>

    <!-- Search and Filter -->
    <div class="container">
        <div class="search-filter-section">
            <div class="search-box">
                <input type="text" id="search-universities" placeholder="🔍 Search universities by name...">
            </div>
            <div class="filters">
                <div class="filter-group">
                    <label for="type-filter">Institution Type</label>
                    <select id="type-filter">
                        <option value="">All Types</option>
                        <option value="Public">Public</option>
                        <option value="Private">Private</option>
                        <option value="Technical">Technical</option>
                        <option value="Nursing">Nursing</option>
                        <option value="Education">Education</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="region-filter">Region</label>
                    <select id="region-filter">
                        <option value="">All Regions</option>
                        <option value="Greater Accra">Greater Accra</option>
                        <option value="Ashanti">Ashanti</option>
                        <option value="Central">Central</option>
                        <option value="Eastern">Eastern</option>
                        <option value="Northern">Northern</option>
                        <option value="Upper East">Upper East</option>
                        <option value="Upper West">Upper West</option>
                        <option value="Volta">Volta</option>
                        <option value="Western">Western</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Universities Grid -->
    <section style="padding: 40px 20px;">
        <div class="container">
            <div class="universities-grid">
                <?php
                $sql = "SELECT * FROM universities ORDER BY name ASC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '
                        <div class="university-card" data-type="' . htmlspecialchars($row['type']) . '" data-region="' . htmlspecialchars($row['region']) . '">
                            <div class="university-card-header">
                                ' . substr($row['name'], 0, 1) . '
                            </div>
                            <div class="university-card-body">
                                <h3 class="university-card-title">' . htmlspecialchars($row['name']) . '</h3>
                                <div class="university-card-meta">
                                    <span>📍 ' . htmlspecialchars($row['region']) . '</span>
                                    <span>🏫 ' . htmlspecialchars($row['type']) . '</span>
                                </div>
                                <p class="university-card-description">' . substr($row['description'], 0, 120) . '...</p>
                                <div class="university-card-footer">
                                    <a href="university-details.php?id=' . $row['id'] . '" class="btn btn-primary btn-small">View Details</a>
                                    <button class="btn btn-secondary btn-small" data-university-id="' . $row['id'] . '" onclick="toggleCompare(' . $row['id'] . ')">Compare</button>
                                </div>
                            </div>
                        </div>
                        ';
                    }
                } else {
                    echo '<p style="grid-column: 1/-1; text-align: center; color: #6B7280;">No universities found.</p>';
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

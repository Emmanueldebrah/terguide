<?php
$root = '';
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare Universities - Brahemma Tertiary Guide</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            background: var(--white);
        }
        .comparison-table th, .comparison-table td {
            padding: 1.5rem;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }
        .comparison-table th {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2D5AA8 100%);
            color: var(--white);
            font-weight: 600;
        }
        .comparison-table tr:hover {
            background-color: var(--light-gray);
        }
        .comparison-label {
            font-weight: 600;
            color: var(--primary-color);
            width: 200px;
        }
        .remove-btn {
            background-color: #EF4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .remove-btn:hover {
            background-color: #DC2626;
        }
        .empty-message {
            text-align: center;
            padding: 3rem;
            background: var(--light-gray);
            border-radius: 12px;
            color: var(--dark-gray);
        }
    </style>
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
            <h1>Compare Universities</h1>
            <p>Compare up to 3 universities side-by-side</p>
        </div>
    </section>

    <!-- Comparison Section -->
    <section style="padding: 40px 20px;">
        <div class="container">
            <div id="comparison-container">
                <div class="empty-message">
                    <p style="font-size: 1.2rem; margin-bottom: 1rem;">📊 No universities selected for comparison</p>
                    <p>Go to the <a href="universities.php" style="color: var(--primary-color); font-weight: 600;">Universities page</a> and click "Compare" on any university to add it here.</p>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComparison();
        });

        function loadComparison() {
            const compareList = JSON.parse(localStorage.getItem('compareList')) || [];
            const container = document.getElementById('comparison-container');

            if (compareList.length === 0) {
                container.innerHTML = `
                    <div class="empty-message">
                        <p style="font-size: 1.2rem; margin-bottom: 1rem;">📊 No universities selected for comparison</p>
                        <p>Go to the <a href="universities.php" style="color: var(--primary-color); font-weight: 600;">Universities page</a> and click "Compare" on any university to add it here.</p>
                    </div>
                `;
                return;
            }

            // Fetch university data
            const ids = compareList.join(',');
            fetch(`get-comparison-data.php?ids=${ids}`)
                .then(response => response.json())
                .then(data => {
                    renderComparison(data);
                })
                .catch(error => console.error('Error:', error));
        }

        function renderComparison(universities) {
            const container = document.getElementById('comparison-container');
            let html = '<div class="table-responsive"><table class="comparison-table"><thead><tr><th>Attribute</th>';

            universities.forEach(uni => {
                html += '<th>' + uni.name + '</th>';
            });

            html += '</tr></thead><tbody>';

            // Add comparison rows
            const attributes = [
                { label: 'Type', key: 'type' },
                { label: 'Region', key: 'region' },
                { label: 'Location', key: 'location' },
                { label: 'Phone', key: 'phone' },
                { label: 'Email', key: 'email' },
                { label: 'Website', key: 'website' }
            ];

            attributes.forEach(attr => {
                html += '<tr><td class="comparison-label">' + attr.label + '</td>';
                universities.forEach(uni => {
                    const value = uni[attr.key] || 'N/A';
                    if (attr.key === 'website') {
                        html += '<td><a href="' + value + '" target="_blank">' + value + '</a></td>';
                    } else {
                        html += '<td>' + value + '</td>';
                    }
                });
                html += '</tr>';
            });

            html += '</tbody></table></div>';
            html += '<div style="text-align: center; margin-top: 2rem;"><a href="universities.php" class="btn btn-primary">← Back to Universities</a></div>';

            container.innerHTML = html;
        }
    </script>
    <script src="assets/js/main.js"></script>
</body>
</html>

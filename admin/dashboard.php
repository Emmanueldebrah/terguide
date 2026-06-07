<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get statistics
$universities_count = $conn->query("SELECT COUNT(*) as count FROM universities")->fetch_assoc()['count'];
$courses_count = $conn->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc()['count'];
$cutoff_count = $conn->query("SELECT COUNT(*) as count FROM cutoff_points")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Brahemma Tertiary Guide</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .admin-sidebar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2D5AA8 100%);
            color: var(--white);
            padding: 2rem 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar h2 {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            font-size: 1.3rem;
        }
        .admin-menu {
            list-style: none;
        }
        .admin-menu li {
            margin: 0;
        }
        .admin-menu a {
            display: block;
            padding: 1rem 1.5rem;
            color: var(--white);
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
        }
        .admin-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--secondary-color);
        }
        .admin-menu a.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-left-color: var(--secondary-color);
        }
        .admin-content {
            padding: 2rem;
            background: var(--light-gray);
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .admin-header h1 {
            color: var(--primary-color);
        }
        .logout-btn {
            background-color: #EF4444;
            color: var(--white);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }
        .logout-btn:hover {
            background-color: #DC2626;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-box {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .stat-box h3 {
            color: var(--dark-gray);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .stat-box .number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
        }
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        .action-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: var(--transition);
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }
        .action-card h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .action-card a {
            display: inline-block;
            background-color: var(--secondary-color);
            color: var(--text-dark);
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }
        .action-card a:hover {
            background-color: #E59D0B;
        }
        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }
            .admin-sidebar {
                height: auto;
                position: relative;
            }
            .admin-menu {
                display: flex;
                flex-wrap: wrap;
            }
            .admin-menu li {
                flex: 1;
                min-width: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <h2>🎓 Brahemma Admin</h2>
            <ul class="admin-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="manage-universities.php">Universities</a></li>
                <li><a href="manage-courses.php">Courses</a></li>
                <li><a href="manage-cutoff.php">Cut-off Points</a></li>
                <li><a href="manage-facilities.php">Facilities</a></li>
                <li><a href="manage-blog.php">Blog Posts</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <div class="admin-header">
                <h1>Dashboard</h1>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-box">
                    <h3>Universities</h3>
                    <div class="number"><?php echo $universities_count; ?></div>
                </div>
                <div class="stat-box">
                    <h3>Courses</h3>
                    <div class="number"><?php echo $courses_count; ?></div>
                </div>
                <div class="stat-box">
                    <h3>Cut-off Points</h3>
                    <div class="number"><?php echo $cutoff_count; ?></div>
                </div>
            </div>

            <!-- Actions -->
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem;">Quick Actions</h2>
            <div class="admin-actions">
                <div class="action-card">
                    <h3>📚 Add University</h3>
                    <p>Add a new tertiary institution to the database.</p>
                    <a href="add-university.php">Add University</a>
                </div>
                <div class="action-card">
                    <h3>📖 Add Course</h3>
                    <p>Add a new course offered by an institution.</p>
                    <a href="add-course.php">Add Course</a>
                </div>
                <div class="action-card">
                    <h3>📊 Add Cut-off Point</h3>
                    <p>Add or update cut-off points for courses.</p>
                    <a href="add-cutoff.php">Add Cut-off</a>
                </div>
                <div class="action-card">
                    <h3>🏛️ Add Facility</h3>
                    <p>Add facilities available at institutions.</p>
                    <a href="add-facility.php">Add Facility</a>
                </div>
                <div class="action-card">
                    <h3>📝 Add Blog Post</h3>
                    <p>Create a new blog post for career guidance.</p>
                    <a href="add-blog.php">Add Blog Post</a>
                </div>
                <div class="action-card">
                    <h3>⚙️ Manage Data</h3>
                    <p>Edit or delete existing data.</p>
                    <a href="manage-universities.php">Manage Data</a>
                </div>
            </div>

            <!-- Information -->
            <div style="background: #DBEAFE; border-left: 4px solid var(--primary-color); padding: 1.5rem; border-radius: 8px; margin-top: 2rem;">
                <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">📌 Important Information</h3>
                <p style="color: var(--primary-color); margin: 0;">
                    This admin panel allows you to manage all the content on the Brahemma Tertiary Guide website. 
                    Please ensure all information is accurate and up-to-date. For any issues, contact the support team.
                </p>
            </div>
        </main>
    </div>
</body>
</html>

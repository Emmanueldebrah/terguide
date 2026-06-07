<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM universities WHERE id = $id");
    header('Location: manage-universities.php');
    exit;
}

$universities = $conn->query("SELECT * FROM universities ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Universities - Admin</title>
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
        .add-btn {
            background-color: var(--secondary-color);
            color: var(--text-dark);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
        }
        .add-btn:hover {
            background-color: #E59D0B;
        }
        .table-container {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2D5AA8 100%);
            color: var(--white);
        }
        table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        table td {
            padding: 1rem;
            border-bottom: 1px solid #E5E7EB;
        }
        table tbody tr:hover {
            background-color: var(--light-gray);
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .edit-btn, .delete-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .edit-btn {
            background-color: #3B82F6;
            color: var(--white);
        }
        .edit-btn:hover {
            background-color: #2563EB;
        }
        .delete-btn {
            background-color: #EF4444;
            color: var(--white);
        }
        .delete-btn:hover {
            background-color: #DC2626;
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
            table {
                font-size: 0.9rem;
            }
            table th, table td {
                padding: 0.75rem;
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage-universities.php" class="active">Universities</a></li>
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
                <h1>Manage Universities</h1>
                <a href="add-university.php" class="add-btn">+ Add University</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Region</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($universities->num_rows > 0) {
                            while ($row = $universities->fetch_assoc()) {
                                echo '<tr>
                                    <td>' . htmlspecialchars($row['name']) . '</td>
                                    <td>' . htmlspecialchars($row['type']) . '</td>
                                    <td>' . htmlspecialchars($row['region']) . '</td>
                                    <td>' . htmlspecialchars($row['location']) . '</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit-university.php?id=' . $row['id'] . '" class="edit-btn">Edit</a>
                                            <a href="?delete=' . $row['id'] . '" class="delete-btn" onclick="return confirm(\'Are you sure?\')">Delete</a>
                                        </div>
                                    </td>
                                </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align: center; color: #6B7280;">No universities found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

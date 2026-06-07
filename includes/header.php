<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brahemma Tertiary Guide - Find Your Future</title>
    <link rel="stylesheet" href="<?php echo (isset($root) ? $root : ''); ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🎓 Brahemma Tertiary Guide</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>index.php">Home</a></li>
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>universities.php">Universities</a></li>
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>courses.php">Courses</a></li>
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>cutoff-points.php">Cut-off Points</a></li>
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>compare.php">Compare</a></li>
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>career-guidance.php">Career Guidance</a></li>
                <li><a href="<?php echo (isset($root) ? $root : ''); ?>contact.php">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
</body>
</html>

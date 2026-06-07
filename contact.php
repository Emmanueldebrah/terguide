<?php
$root = '';
include 'includes/db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message_text = htmlspecialchars($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message_text)) {
        $message = '<div style="background: #D1FAE5; border-left: 4px solid #10B981; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #047857;">
            ✓ Thank you for your message! We will get back to you soon.
        </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Brahemma Tertiary Guide</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin: 3rem 0;
        }
        .contact-info {
            background: var(--white);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .contact-info h3 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }
        .info-item {
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }
        .info-icon {
            font-size: 1.5rem;
            min-width: 30px;
        }
        .info-content h4 {
            color: var(--primary-color);
            margin-bottom: 0.3rem;
        }
        .info-content p {
            color: var(--dark-gray);
            margin: 0;
        }
        .contact-form {
            background: var(--white);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-color);
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #E5E7EB;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-family: inherit;
            transition: var(--transition);
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        .submit-btn {
            width: 100%;
            padding: 0.75rem;
            background-color: var(--secondary-color);
            color: var(--text-dark);
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        .submit-btn:hover {
            background-color: #E59D0B;
            transform: translateY(-2px);
        }
        @media (max-width: 768px) {
            .contact-section {
                grid-template-columns: 1fr;
            }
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
            <h1>Contact Us</h1>
            <p>Get in touch with us for any inquiries or feedback</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section style="padding: 40px 20px;">
        <div class="container">
            <?php echo $message; ?>

            <div class="contact-section">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h3>📍 Get in Touch</h3>

                    <div class="info-item">
                        <div class="info-icon">📧</div>
                        <div class="info-content">
                            <h4>Email</h4>
                            <p><a href="mailto:info@brahemma.com" style="color: var(--primary-color); text-decoration: none;">info@brahemma.com</a></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📞</div>
                        <div class="info-content">
                            <h4>Phone</h4>
                            <p><a href="tel:+233XXXXXXXXX" style="color: var(--primary-color); text-decoration: none;">+233 XXX XXX XXX</a></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-content">
                            <h4>Address</h4>
                            <p>Accra, Ghana</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🕐</div>
                        <div class="info-content">
                            <h4>Business Hours</h4>
                            <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                            <p>Saturday: 10:00 AM - 2:00 PM</p>
                            <p>Sunday: Closed</p>
                        </div>
                    </div>

                    <h3 style="margin-top: 2rem;">🤝 Connect With Us</h3>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="#" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Facebook</a>
                        <a href="#" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Twitter</a>
                        <a href="#" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Instagram</a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form">
                    <h3>📝 Send us a Message</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>

                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>

            <!-- FAQ Section -->
            <div style="margin-top: 4rem; background: var(--light-gray); padding: 2rem; border-radius: var(--border-radius);">
                <h2 style="color: var(--primary-color); margin-bottom: 2rem;">❓ Frequently Asked Questions</h2>

                <div style="display: grid; gap: 1.5rem;">
                    <div>
                        <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">What is Brahemma Tertiary Guide?</h4>
                        <p style="color: var(--dark-gray);">Brahemma Tertiary Guide is a comprehensive platform designed to help Ghanaian SHS students make informed decisions about their tertiary education. We provide information about universities, courses, cut-off points, and career guidance.</p>
                    </div>

                    <div>
                        <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Is the information on this platform accurate?</h4>
                        <p style="color: var(--dark-gray);">We strive to provide accurate and up-to-date information. However, we recommend verifying information directly with the institutions, as cut-off points and programmes may change annually.</p>
                    </div>

                    <div>
                        <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">How often is the data updated?</h4>
                        <p style="color: var(--dark-gray);">We update our database regularly to reflect the latest information from tertiary institutions. However, for the most current information, please check the institutions' official websites.</p>
                    </div>

                    <div>
                        <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Can I compare more than 3 universities?</h4>
                        <p style="color: var(--dark-gray);">Currently, you can compare up to 3 universities at a time. This helps keep the comparison table manageable and easy to read.</p>
                    </div>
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

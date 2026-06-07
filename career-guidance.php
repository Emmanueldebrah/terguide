<?php
$root = '';
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Guidance - Brahemma Tertiary Guide</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .article-card {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            margin-bottom: 2rem;
        }
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .article-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2D5AA8 100%);
            color: var(--white);
            padding: 2rem;
        }
        .article-header h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .article-body {
            padding: 2rem;
        }
        .article-body p {
            color: var(--dark-gray);
            line-height: 1.8;
            margin-bottom: 1rem;
        }
        .article-body ul {
            margin-left: 2rem;
            margin-bottom: 1rem;
        }
        .article-body li {
            color: var(--dark-gray);
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        .tips-box {
            background: #DBEAFE;
            border-left: 4px solid var(--primary-color);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        .tips-box h4 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        .tips-box p {
            color: var(--primary-color);
            margin: 0;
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
            <h1>Career Guidance</h1>
            <p>Expert advice to help you choose the right path</p>
        </div>
    </section>

    <!-- Content Section -->
    <section style="padding: 40px 20px;">
        <div class="container">
            <!-- Article 1 -->
            <div class="article-card">
                <div class="article-header">
                    <h3>🎯 How to Choose the Right Tertiary Institution</h3>
                </div>
                <div class="article-body">
                    <p>Choosing the right tertiary institution is one of the most important decisions you'll make in your academic journey. Here are some key factors to consider:</p>
                    <ul>
                        <li><strong>Academic Excellence:</strong> Research the institution's reputation and rankings in your field of interest.</li>
                        <li><strong>Location:</strong> Consider whether you prefer studying in a city or a more rural setting.</li>
                        <li><strong>Facilities:</strong> Check if the institution has modern facilities, laboratories, and libraries.</li>
                        <li><strong>Cost:</strong> Compare tuition fees and living expenses across different institutions.</li>
                        <li><strong>Career Support:</strong> Look for institutions with strong career services and alumni networks.</li>
                        <li><strong>Course Offerings:</strong> Ensure the institution offers the specific courses you're interested in.</li>
                    </ul>
                    <div class="tips-box">
                        <h4>💡 Pro Tip</h4>
                        <p>Visit the institutions' websites and attend open days to get a feel for campus life and meet current students.</p>
                    </div>
                </div>
            </div>

            <!-- Article 2 -->
            <div class="article-card">
                <div class="article-header">
                    <h3>📚 Best Courses for Science Students</h3>
                </div>
                <div class="article-body">
                    <p>Science students have a wide range of exciting career opportunities. Here are some of the most popular and rewarding courses:</p>
                    <ul>
                        <li><strong>Medicine & Surgery:</strong> Prepare for a career in healthcare with competitive cut-off points.</li>
                        <li><strong>Engineering:</strong> Develop skills in civil, mechanical, electrical, or chemical engineering.</li>
                        <li><strong>Computer Science:</strong> Enter the booming tech industry with high earning potential.</li>
                        <li><strong>Pharmacy:</strong> Combine chemistry and healthcare in this rewarding profession.</li>
                        <li><strong>Agriculture:</strong> Contribute to Ghana's food security and agricultural development.</li>
                        <li><strong>Environmental Science:</strong> Help protect our planet while building a career.</li>
                    </ul>
                    <div class="tips-box">
                        <h4>💡 Pro Tip</h4>
                        <p>Science courses typically require strong performance in Mathematics, Physics, Chemistry, and Biology. Start preparing early!</p>
                    </div>
                </div>
            </div>

            <!-- Article 3 -->
            <div class="article-card">
                <div class="article-header">
                    <h3>💼 High-Paying Jobs in Ghana</h3>
                </div>
                <div class="article-body">
                    <p>Understanding job market trends can help you choose a course that leads to financial stability. Here are some high-paying career paths in Ghana:</p>
                    <ul>
                        <li><strong>Software Development:</strong> Tech companies offer competitive salaries for skilled developers.</li>
                        <li><strong>Banking & Finance:</strong> Financial institutions offer lucrative packages for qualified professionals.</li>
                        <li><strong>Oil & Gas Engineering:</strong> The energy sector offers some of the highest salaries in Ghana.</li>
                        <li><strong>Medicine & Healthcare:</strong> Medical professionals enjoy stable, well-paying careers.</li>
                        <li><strong>Law:</strong> Lawyers in private practice and corporate law earn substantial incomes.</li>
                        <li><strong>Accounting & Auditing:</strong> Professional accountants are in high demand with competitive salaries.</li>
                    </ul>
                    <div class="tips-box">
                        <h4>💡 Pro Tip</h4>
                        <p>High salaries often come with high responsibility. Choose a career that aligns with your interests and strengths.</p>
                    </div>
                </div>
            </div>

            <!-- Article 4 -->
            <div class="article-card">
                <div class="article-header">
                    <h3>🚀 Career Paths After Graduation</h3>
                </div>
                <div class="article-body">
                    <p>Your tertiary education opens doors to various career paths. Here's what you can expect after graduation:</p>
                    <ul>
                        <li><strong>Corporate Employment:</strong> Join established companies and climb the corporate ladder.</li>
                        <li><strong>Entrepreneurship:</strong> Start your own business and be your own boss.</li>
                        <li><strong>Further Studies:</strong> Pursue postgraduate degrees (Master's, PhD) for specialized careers.</li>
                        <li><strong>Government Service:</strong> Work in public sector institutions and contribute to national development.</li>
                        <li><strong>International Opportunities:</strong> Many Ghanaian graduates work abroad for better opportunities.</li>
                        <li><strong>Freelancing & Consulting:</strong> Offer specialized services on your own terms.</li>
                    </ul>
                    <div class="tips-box">
                        <h4>💡 Pro Tip</h4>
                        <p>Build a strong professional network during your tertiary education. Connections often lead to better job opportunities.</p>
                    </div>
                </div>
            </div>

            <!-- Article 5 -->
            <div class="article-card">
                <div class="article-header">
                    <h3>📖 University Tips for Success</h3>
                </div>
                <div class="article-body">
                    <p>Here are practical tips to help you succeed during your tertiary education:</p>
                    <ul>
                        <li><strong>Time Management:</strong> Balance academics, social life, and personal development.</li>
                        <li><strong>Active Learning:</strong> Attend classes regularly and participate in discussions.</li>
                        <li><strong>Seek Help:</strong> Don't hesitate to ask lecturers or tutors for clarification.</li>
                        <li><strong>Join Clubs & Societies:</strong> Develop soft skills and build your network.</li>
                        <li><strong>Internships:</strong> Gain practical experience through internship programs.</li>
                        <li><strong>Mental Health:</strong> Take care of your mental and physical well-being.</li>
                        <li><strong>Financial Planning:</strong> Manage your finances wisely during your studies.</li>
                    </ul>
                    <div class="tips-box">
                        <h4>💡 Pro Tip</h4>
                        <p>Your university years are not just about academics. They're about personal growth and building lifelong relationships.</p>
                    </div>
                </div>
            </div>

            <!-- Article 6 -->
            <div class="article-card">
                <div class="article-header">
                    <h3>🎓 Understanding Cut-off Points</h3>
                </div>
                <div class="article-body">
                    <p>Cut-off points can be confusing for many students. Here's a comprehensive guide:</p>
                    <ul>
                        <li><strong>What are Cut-off Points?</strong> They are the minimum aggregate scores required for admission into specific programmes.</li>
                        <li><strong>How are they Calculated?</strong> Based on WASSCE/SSSCE results, the number of applicants, and available spaces.</li>
                        <li><strong>Why do they Vary?</strong> Popular programmes have higher cut-off points due to increased competition.</li>
                        <li><strong>Can they Change?</strong> Yes, cut-off points change annually based on applicant performance and institutional capacity.</li>
                        <li><strong>What if I Don't Meet the Cut-off?</strong> You can apply for related programmes or consider alternative institutions.</li>
                    </ul>
                    <div class="tips-box">
                        <h4>💡 Pro Tip</h4>
                        <p>Always have a backup choice. Apply for programmes where your scores are above the cut-off point.</p>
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

<?php
include 'Admin/db_connect.php';

// Get course ID from URL
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

if ($course_id <= 0) {
    // Redirect to catalog if no ID is provided
    header('Location: course_catalog.php');
    exit;
}

// Fetch course details
$sql = "SELECT * FROM courses WHERE CourseId = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Course not found
    header('Location: course_catalog.php');
    exit;
}

$course = $result->fetch_assoc();

// Process Course Content into a list
$content_raw = htmlspecialchars_decode($course['Course_content']);
$contents = preg_split('/[\n\r]+/', $content_raw);
$contents = array_map('trim', $contents);
$contents = array_filter($contents);

// Process Prerequisites into a list
$prereq_raw = htmlspecialchars_decode($course['Prerequisites']);
$prerequisites = preg_split('/[\n\r,]+/', $prereq_raw);
$prerequisites = array_map('trim', $prerequisites);
$prerequisites = array_filter($prerequisites);

// Separate the course name if it has a subtitle (like Ethical Hacking & Cyber Security)
$course_name = $course['CourseName'];
$display_name_main = $course_name;
$display_name_sub = "";

if (strpos($course_name, '&') !== false) {
    $parts = explode('&', $course_name, 2);
    $display_name_main = trim($parts[0]);
    $display_name_sub = trim($parts[1]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['CourseName']); ?> - EnrollEasy</title>
    <link rel="stylesheet" type="text/css" href="css/nav.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
    <link rel="stylesheet" type="text/css" href="css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <header>
        <div class="logo">
            <div class="logo-icon">
                <img src="images/grad.png" alt="Logo">
            </div>
            <span style="margin-left: 15px;">EnrollEasy</span>
        </div>
        
        <nav>
            <a href="home.php">Home</a>
            <a href="course_catalog.php">Courses</a>
            <a href="instructor_catalog.php">Instructors</a>
            <a href="#contact">ContactUs</a>
            <a href="login.html" class="login-btn">Login</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <!-- Main Content (Left - Larger) -->
            <div class="hero-content">
                <div class="badge">
                    <i class="fas fa-graduation-cap"></i>
                    Professional Certification
                </div>
                <h1 class="hero-title">
                    <?php echo htmlspecialchars($display_name_main); ?><br>
                    <?php if ($display_name_sub): ?>
                        & <span class="highlight"><?php echo htmlspecialchars($display_name_sub); ?></span>
                    <?php endif; ?>
                </h1>
                <p class="hero-description">
                    <?php echo htmlspecialchars($course['CourseDetails']); ?>
                </p>

                <!-- Key Points Section -->
                <?php if (!empty($contents)): ?>
                <div class="key-points">
                    <h3><i class="fas fa-book-open"></i> What You'll Master:</h3>
                    <div class="key-points-list">
                        <?php foreach ($contents as $item): ?>
                            <div class="key-point-item">
                                <i class="fas fa-check-circle" style="color: #60a5fa; margin-top: 4px;"></i>
                                <span><?php echo htmlspecialchars($item); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Enhanced Prerequisites Section -->
                <?php if (!empty($prerequisites)): ?>
                <div class="prerequisites-section">
                    <h2 class="prereq-title">Prerequisites</h2>
                    <div class="prereq-grid">
                        <?php 
                        $icons = ['nvq.png', 'web.png', 'eng.png', 'icons8-skill-100.png'];
                        $idx = 0;
                        foreach ($prerequisites as $prereq): 
                            $icon = $icons[$idx % count($icons)];
                        ?>
                            <div class="prereq-item">
                                <div class="prereq-icon">
                                    <img src="images/<?php echo $icon; ?>" alt="icon">
                                </div>
                                <div class="prereq-content">
                                    <h3><?php echo htmlspecialchars($prereq); ?></h3>
                                </div>
                            </div>
                        <?php 
                            $idx++;
                        endforeach; 
                        ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="course-highlights">
                    <div class="highlight-item">
                        <div class="highlight-icon"><img src="images/icons8-skill-100.png" alt="icon"></div>
                        <div class="highlight-text">Skill focused learning</div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon"><img src="images/icons8-standard-100.png" alt="icon"></div>
                        <div class="highlight-text">Top passionate standards</div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon"><img src="images/icons8-activities-100.png" alt="icon"></div>
                        <div class="highlight-text">Easy to manage activities</div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon"><img src="images/icons8-data-protection-100.png" alt="icon"></div>
                        <div class="highlight-text">Data protection included</div>
                    </div>
                </div>
           
                <br>
                <div class="hero-buttons">
                    <a href="student_reg.php?course_id=<?php echo $course_id; ?>">
                        <button class="btn btn-primary">Enroll Now</button>
                    </a>
                </div>
            </div>

            <!-- Compact Price Card (Right - Smaller) -->
            <div class="price-card">
                <div class="card-logo">
                    <span>Price Details</span>
                </div>
                
                <div class="price-label">FULL COURSE PRICE</div>
                <div class="price">RS. <?php echo number_format($course['Fees']); ?>/=</div>
                
                <div class="duration">Duration: <?php echo htmlspecialchars($course['Duration']); ?></div>
                
                <ul class="features">
                    <li>Skill focused learning</li>
                    <li>Top passionate standards</li>
                    <li>Easier to manage learning</li>
                    <li>Reduces Stress & Hassle</li>
                    <li>Data protection with authentication</li>
                </ul>
                
                <div class="installment-text">Easy Installments available!</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- EnrollEasy Section -->
            <div class="footer-section">
                <h3>EnrollEasy</h3>
                <p>Empowering students with quality education and innovative learning solutions. Join us in the journey of knowledge and success.</p>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                     <li><a href="home.php">About Us</a></li>
                    <li><a href="course_catalog.php">Courses</a></li>
                    <li><a href="instructor_catalog.php">Instructors</a></li>
                    <li><a href="#terms">Achievments</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </div>

            <!-- Our Courses -->
            <div class="footer-section">
                <h3>Our Courses</h3>
                <ul class="footer-links">
                    <li><a href="register.php?course_id=3">Web Programming</a></li>
                    <li><a href="register.php?course_id=7">Software Development</a></li>
                    <li><a href="register.php?course_id=6">Digital Marketing</a></li>
                </ul>
            </div>

            <!-- Contact Us -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+94 773271530</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>EnrollEasy@gmail.com</span>
                    </div>
                </div>

                <!-- Social Media Icons -->
                <div class="social-links">
                    <a href="https://wa.me/94773271530" target="_blank" class="social-icon whatsapp">
                        <img src="images/whats.png" alt="whatsapp">
                    </a>
                    <a href="https://facebook.com" target="_blank" class="social-icon facebook">
                        <img src="images/fb.png" alt="facebook">
                    </a>
                    <a href="https://instagram.com" target="_blank" class="social-icon instagram">
                       <img src="images/insta.png" alt="instagram" style="width: 25px;">
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2025 EnrollEasy. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Smooth scroll for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href.startsWith('#') && href.length > 1) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>

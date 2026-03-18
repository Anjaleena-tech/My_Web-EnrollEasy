<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EnrollEasy - Deepen Your Learning</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/nav.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
    <link rel="stylesheet" type="text/css" href="css/homeNew.css">
   
    
</head>
<body>
<?php
include 'Admin/db_connect.php';

// Function to get icon based on course name
function getCourseIcon($name) {
    $name = strtolower($name);
    if (strpos($name, 'cyber') !== false) return 'fa-shield-alt';
    if (strpos($name, 'software') !== false || strpos($name, 'program') !== false) return 'fa-code';
    if (strpos($name, 'hardware') !== false) return 'fa-tools';
    if (strpos($name, 'database') !== false || strpos($name, 'data') !== false) return 'fa-database';
    if (strpos($name, 'marketing') !== false) return 'fa-bullhorn';
    return 'fa-graduation-cap';
}

// Fetch all courses from the database
$sql = "SELECT * FROM courses ORDER BY CourseId DESC";
$result = $conn->query($sql);
$courses = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Logic for seamless marquee: Always exactly double the content
$display_courses = array_merge($courses, $courses);

// Dynamic animation duration based on items to maintain consistent speed
// Reduced to 2.5 seconds per card for a faster scroll
$duration = count($courses) > 0 ? (count($courses) * 2.5) : 15;
?>
<style>
    .marquee {
        animation-duration: <?php echo $duration; ?>s !important;
    }
</style>
    <!-- Navbar -->
    <header>
        <div class="logo">
            <div class="logo-icon">
                <img src="images/grad.png">
            </div>
            <span style="margin-left: 15px;">EnrollEasy</span>
        </div>
        
        <nav>
            <a href="home.php">Home</a>
            <a href="course_catalog.php">Courses</a>
            <a href="instructor_catalog.php">Instructors</a>
            <a href="#about">About</a>
            <a href="#contact">ContactUs</a>
            <a href="login.html" class="login-btn">Login</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Deepen your learning abilities, and succeed in your careers</h1>
            <p>Unlock Your Future: Enroll Today, Excel Tomorrow.</p>
            <button class="get-started-btn">Get Started</button>
        </div>
        <div class="hero-image">
            <div class="hero-image-wrapper">
                <div class="hero-image-bg"></div>
                <div class="hero-image-border"></div>
                <div class="student-img"></div>
                <div class="decorative plus-1">+</div>
                <div class="decorative plus-2">+</div>
                <div class="decorative-circle"></div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stat-item">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Students</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100+</div>
            <div class="stat-label">Papers</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">300+</div>
            <div class="stat-label">Lectures</div>
        </div>
    </section>
    <!-- Courses Section with Marquee -->
    <div id="courses">
        <section class="courses">
            <div class="section-header">
                <h2>Our Popular Courses</h2>
                <p>Explore our wide range of courses designed to enhance your skills and advance your career</p>
            </div>
            
            <div class="marquee-container">
                <div class="marquee">
                    <?php if (!empty($display_courses)): ?>
                        <?php foreach($display_courses as $course): 
                            $imagePath = !empty($course['CourseImage']) ? 'uploads/courses/' . $course['CourseImage'] : 'images/grad.png';
                            $icon = getCourseIcon($course['CourseName']);
                        ?>
                        <div class="course-card">
                            <div class="course-header"><?php echo htmlspecialchars($course['CourseName']); ?></div>
                            <div class="course-image">
                                <i class="fas <?php echo $icon; ?>"></i>
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($course['CourseName']); ?>">
                            </div>
                            <div class="course-content">
                                <?php 
                                    $details = $course['CourseDetails'];
                                    echo htmlspecialchars(strlen($details) > 150 ? substr($details, 0, 147) . "..." : $details); 
                                ?>
                            </div>
                            <button class="more-btn"><a href="register.php?course_id=<?php echo $course['CourseId']; ?>">MORE</a></button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; width: 100%;">No courses available at the moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

    <!-- Welcome Section-->
    <section class="welcome">
        <div class="welcome-image">
            <img src="images/welcome.png" alt="Welcome to EnrollEasy">
        </div>
        <div class="welcome-content">
            <h2>Welcome to EnrollEasy</h2>
            <div class="welcome-text">
                Your gateway to seamless, stress-free course enrollment. Founded in 2023 by a team of passionate educators and tech innovators, we set out to revolutionize the way students discover, select, and join educational programs in a world overflowing with options. What started as a simple idea has now grown into a trusted platform serving thousands of learners across high schools, universities, and professional development centers worldwide.
                <br><br>
                At Enroll Easy, we believe education should be accessible, intuitive, and empowering—not bogged down by endless forms, confusing deadlines, or hidden fees. Our mission is to make every enrollment journey as straightforward as a single click. Whether you're a high school senior eyeing your dream college, a working professional upskilling for that next promotion, or a lifelong learner exploring new horizons, we're here to guide you every step of the way.
            </div>
        </div>
    </section>

    <!-- Achievements Section - Centered -->
    <section class="achievements-section">
        <div class="achievements-container">
            <div class="achievement-box">
                <i class="fas fa-graduation-cap"></i>
                <div class="number">15+ YEARS</div>
                <div class="label">OF EXPERIENCE</div>
            </div>

            <div class="achievement-box">
                <i class="fas fa-users"></i>
                <div class="number">400+</div>
                <div class="label">FACULTY MEMBERS</div>
            </div>

            <div class="achievement-box">
                <i class="fas fa-user-graduate"></i>
                <div class="number">3500+</div>
                <div class="label">OF GRADUATES</div>
            </div>

            <div class="achievement-box">
                <i class="fas fa-trophy"></i>
                <div class="number">OVER 30000</div>
                <div class="label">SUCCESS STORIES</div>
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
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#pricing">Courses</a></li>
                    <li><a href="#features">Instructors</a></li>
                    <li><a href="#terms">Achievments</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </div>

            <!-- Our Courses -->
            <div class="footer-section">
                <h3>Our Courses</h3>
                <ul class="footer-links">
                    <li><a href="#networking">Ethical Hacking & Cyber security</a></li>
                    <li><a href="#software">Software Development</a></li>
                    <li><a href="#web">Web Programming</a></li>
                    <li><a href="#hardware">Hardware Technician</a></li>
                    <li><a href="#graphic">Digital Marketing</a></li>
                    <li><a href="#database">Data science</a></li>
                </ul>
            </div>

            <!-- Contact Us -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <img src="images/phone.png">
                        <span>+94 773271530</span>
                    </div>
                    <div class="contact-item">
                        <img src="images/email.png">
                        <span>EnrollEasy@gmail.com</span>
                    </div>
                </div>

                <!-- Social Media Icons -->
                <div class="social-links">
                    <a href="https://wa.me/94773271530" target="_blank" class="social-icon whatsapp">
                        <svg viewBox="0 0 24 24">
                            <img src="images/whats.png">
                        </svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" class="social-icon facebook">
                        <img src="images/fb.png">
                    </a>
                    <a href="https://instagram.com" target="_blank" class="social-icon instagram">
                       <img src="images/insta.png" style="width: 25px;">
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2025 EnrollEasy. All rights reserved.</p>
        </div>
    </footer>

    <script>
       //additional functionality
        document.addEventListener('DOMContentLoaded', function() {
            // you could add pause on hover functionality
            const marquee = document.querySelector('.marquee');
            const marqueeContainer = document.querySelector('.marquee-container');
            
            marqueeContainer.addEventListener('mouseenter', () => {
                marquee.style.animationPlayState = 'paused';
            });
            
            marqueeContainer.addEventListener('mouseleave', () => {
                marquee.style.animationPlayState = 'running';
            });
        });
    </script>
</body>
</html>

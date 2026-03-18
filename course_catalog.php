<?php
include 'Admin/db_connect.php';

// Fetch courses
$sql = "SELECT * FROM courses ORDER BY CourseId DESC";
$result = $conn->query($sql);
$courses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Catalog - EnrollEasy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/nav.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
    <link rel="stylesheet" type="text/css" href="css/course_catalog.css">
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
        <h1>Course Catalog</h1>
        <p>Expand your career opportunities with our extraordinary courses!<br>
        "Unlock Your Potential with EnrollEasy"</p>
    </section>

    <!-- Courses Container -->
    <div class="courses-container">
        <div class="course-grid">
            <?php if (empty($courses)): ?>
                <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: #666; font-size: 1.1rem;">
                    <i class="fas fa-info-circle"></i> No courses available at the moment. Please check back later.
                </p>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                    <?php 
                        // Process course details - smart truncation at sentence or word boundary
                        $details = $course['CourseDetails'];
                        $limit = 200;
                        if (mb_strlen($details) > $limit) {
                            $snippet = mb_substr($details, 0, $limit);
                            // Try to find the last sentence ending (. ! ?)
                            $last_dot = max(
                                mb_strrpos($snippet, '.'),
                                mb_strrpos($snippet, '!'),
                                mb_strrpos($snippet, '?')
                            );
                            
                            if ($last_dot !== false && $last_dot > ($limit * 0.4)) {
                                // Cut at the sentence end
                                $details = mb_substr($snippet, 0, $last_dot + 1);
                            } else {
                                // Fallback to last word boundary
                                $last_space = mb_strrpos($snippet, ' ');
                                if ($last_space !== false) {
                                    $details = mb_substr($snippet, 0, $last_space) . '...';
                                } else {
                                    $details = $snippet . '...';
                                }
                            }
                        }

                        // Process course content - split by newline or comma and take 5
                        $content_raw = htmlspecialchars_decode($course['Course_content']);
                        $modules = preg_split('/[\n\r,]+/', $content_raw);
                        $modules = array_map('trim', $modules);
                        $modules = array_filter($modules); // Remove empty values
                        $display_modules = array_slice($modules, 0, 5);

                        // Image path
                        $image_path = !empty($course['CourseImage']) ? 'uploads/courses/' . $course['CourseImage'] : 'images/default-course.png';
                    ?>
                    <div class="course-card">
                        <div class="course-header"><?php echo htmlspecialchars($course['CourseName']); ?></div>
                        <div class="course-image">
                            <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($course['CourseName']); ?>">
                            <div class="duration-badge">
                                <i class="far fa-calendar"></i>
                                <span><?php echo htmlspecialchars($course['Duration']); ?></span>
                            </div>
                        </div>
                        <div class="course-content">
                            <p class="course-description"><?php echo htmlspecialchars($details); ?></p>
                            <h3 class="modules-title">Modules Include..</h3>
                            <ul class="modules-list">
                                <?php foreach ($display_modules as $module): ?>
                                    <li><i class="fas fa-check-circle"></i><?php echo htmlspecialchars($module); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="register.php?course_id=<?php echo $course['CourseId']; ?>" class="enroll-btn">More Details</a>
                        </div>
                    </div>
<?php endforeach; ?>
<?php endif; ?>
        </div>
    </div>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                <div class="stat-number">15+ YEARS</div>
                <div class="stat-label">OF EXPERIENCE</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number">400+</div>
                <div class="stat-label">FACULTY MEMBERS</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                <div class="stat-number">3500+</div>
                <div class="stat-label">OF GRADUATES</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                <div class="stat-number">OVER 30000</div>
                <div class="stat-label">SUCCESS STORIES</div>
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
                    <li><a href="#terms">Achievements</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </div>

            <!-- Our Courses -->
            <div class="footer-section">
                <h3>Our Courses</h3>
                <ul class="footer-links">
                    <?php 
                    // Show up to 6 courses in footer
                    $footer_courses = array_slice($courses, 0, 6);
                    foreach ($footer_courses as $fc): ?>
                        <li><a href="register.php?course_id=<?php echo $fc['CourseId']; ?>"><?php echo htmlspecialchars($fc['CourseName']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>


            <!-- Contact Us -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <img src="images/phone.png">
                        <span>0773271530</span>
                    </div>
                    <div class="contact-item">
                         <img src="images/email.png">
                        
                        <span>EnrollEasy@gmail.com</span>
                    </div>
                </div>
                <!-- Social Media Icons -->
                <div class="social-links">
                    <a href="https://wa.me/0773271530" target="_blank" class="social-icon whatsapp">
                        
                            <img src="images/whats.png" alt="image">
                       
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
</body>
</html>

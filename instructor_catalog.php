<?php
include 'Admin/db_connect.php';

// Fetch instructors from database
$result = $conn->query("SELECT * FROM instructor ORDER BY InstructorId DESC");
$instructors = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        if ($row['Image']) {
            $row['Img_Base64'] = 'data:image/jpeg;base64,' . base64_encode($row['Image']);
        } else {
            // Default image if none provided
            $row['Img_Base64'] = 'images/sir.png'; 
        }
        $instructors[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instructor Catalog - EnrollEasy</title>

<!-- External CSS -->
<link rel="stylesheet" href="css/instructor_catalog.css">
<link rel="stylesheet" type="text/css" href="css/nav.css">
<link rel="stylesheet" type="text/css" href="css/footer.css">
<!-- Font Awesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="logo">
        <div class="logo-icon">
            <img src="images/grad.png" alt="Logo">
        </div>
        <span>EnrollEasy</span>
    </div>
    
    <nav>
        <a href="home.php">Home</a>
        <a href="course_catalog.php">Courses</a>
        <a href="#about">About</a>
        <a href="#contact">ContactUs</a>
        <a href="login.html" class="login-btn">Login</a>
    </nav>
</header>

<section class="hero-section">
    <h1>Our Expert Instructors</h1>
    <p>"Meet the passionate professionals guiding your success"</p>
</section>

<div class="instructor-container">
    <div class="instructor-grid">

        <?php if (empty($instructors)): ?>
            <!-- Fallback to static data or a message if DB is empty -->
            <p style="grid-column: 1/-1; text-align: center; padding: 50px; font-size: 1.2rem; color: #666;">
                No instructors registered yet. Please check back later.
            </p>
        <?php else: ?>
            <?php foreach ($instructors as $ins): ?>
                <div class="instructor-card">
                    <div class="profile-img">
                        <img src="<?php echo $ins['Img_Base64']; ?>" alt="<?php echo htmlspecialchars($ins['FirstName']); ?>">
                    </div>
                    <h2 class="ins-name"><?php echo htmlspecialchars($ins['FirstName'] . " " . $ins['LastName']); ?></h2>

                    <p class="ins-course"><i class="fas fa-book"></i> <?php echo htmlspecialchars($ins['Course']); ?></p>
                    <p class="ins-qual"><i class="fas fa-award"></i> <?php echo htmlspecialchars($ins['Qualification']); ?></p>
                    <p class="ins-email"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($ins['Email']); ?></p>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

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
                <li><a href="#networking">Ethical Hacking & Cyber security</a></li>
                <li><a href="#software">Software Development</a></li>
                <li><a href="#web">Web Programming</a></li>
                <li><a href="#hardware">Hardware Technician</a></li>
                <li><a href="#graphic">Digital Marketing</a></li>
                <li><a href="#database">Database Management</a></li>
            </ul>
        </div>

        <!-- Contact Us -->
        <div class="footer-section">
            <h3>Contact Us</h3>
            <div class="contact-info">
                <div class="contact-item">
                    <img src="images/phone.png" alt="Phone">
                    <span>0773271530</span>
                </div>
                <div class="contact-item">
                    <img src="images/email.png" alt="Email">
                    <span>EnrollEasy@gmail.com</span>
                </div>
            </div>

            <!-- Social Media Icons -->
            <div class="social-links">
                <a href="https://wa.me/94773271530" target="_blank" class="social-icon whatsapp">
                    <img src="images/whats.png" alt="WhatsApp">
                </a>
                <a href="https://facebook.com" target="_blank" class="social-icon facebook">
                    <img src="images/fb.png" alt="Facebook">
                </a>
                <a href="https://instagram.com" target="_blank" class="social-icon instagram">
                    <img src="images/insta.png" style="width: 25px;" alt="Instagram">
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

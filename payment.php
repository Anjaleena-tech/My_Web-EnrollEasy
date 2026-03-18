<?php
include 'Admin/db_connect.php';

// Get student ID from URL
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if ($student_id > 0) {
    // Fetch student details
    $student_sql = "SELECT * FROM student WHERE Student_ID = $student_id";
    $student_result = $conn->query($student_sql);

    if ($student_result && $student_result->num_rows > 0) {
        $student = $student_result->fetch_assoc();
        $course_name = $student['Course'];
        $full_name = $student['First_name'] . ' ' . $student['Last_name'];
        $email = $student['Email'];

        // Fetch course details (specifically for the fee)
        // Using real_escape_string to be safe although course_name comes from DB
        $escaped_course_name = $conn->real_escape_string($course_name);
        $course_sql = "SELECT Fees FROM courses WHERE CourseName = '$escaped_course_name'";
        $course_result = $conn->query($course_sql);
        $course_fee = "N/A";
        if ($course_result && $course_result->num_rows > 0) {
            $course_data = $course_result->fetch_assoc();
            $course_fee = "RS." . number_format($course_data['Fees'], 0, '.', ',') . "/=";
        }
    } else {
        header("Location: course_catalog.php");
        exit();
    }
} else {
    header("Location: course_catalog.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EnrollEasy - Complete Your Enrollment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="CSS/nav.css">
    <link rel="stylesheet" type="text/css" href="CSS/footer.css">
    <link rel="stylesheet" href="CSS/payment.css">
</head>
<body>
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
            <a href="#contact">ContactUs</a>
            <a href="login.html" class="login-btn">Login</a>
        </nav>
    </header>

    <main>
        <section class="head">
            <h1>Complete Your Enrollment with EnrollEasy!</h1>
            <p>Please review your course details and submit your payment proof to finalize your registration.</p>
        </section>

        <section class="enroll-container">
            
            <div class="left-panel">
                <div class="card course-card">
                    <div class="banner-image">
                        <img src="images/enrollnow.jpg" alt="Enroll Now Banner">
                    </div>
                    
                    <div class="card-body">
                        <div class="course-header">
                            <div>
                                <span class="label">Selected Course</span>
                                <h2><?php echo htmlspecialchars($course_name); ?></h2>
                            </div>
                            <div class="price-tag">
                                <span class="label">Price</span>
                                <div class="amount"><?php echo htmlspecialchars($course_fee); ?></div>
                            </div>
                        </div>

                        <div class="includes-section">
                            <h4>What's included:</h4>
                            <ul>
                                <li><i class="far fa-check-circle"></i> Full access to all course materials</li>
                                <li><i class="far fa-check-circle"></i> Certificate of completion</li>
                                <li><i class="far fa-check-circle"></i> Lifetime updates</li>
                                <li><i class="far fa-check-circle"></i> Community access</li>
                            </ul>
                        </div>

                        <div class="student-info-section">
                            <div class="section-title">
                                <i class="far fa-user"></i>
                                <span>Student Information</span>
                            </div>
                            <p class="sub-text">Please verify your details below</p>

                            <div class="info-field">
                                <div class="info-content">
                                    <label>FULL NAME</label>
                                    <div class="value"><?php echo htmlspecialchars($full_name); ?></div>
                                </div>
                                <i class="fas fa-check-circle verified-icon"></i>
                            </div>

                            <div class="info-field">
                                <div class="info-content">
                                    <label>EMAIL ADDRESS</label>
                                    <div class="value"><?php echo htmlspecialchars($email); ?></div>
                                </div>
                                <i class="fas fa-check-circle verified-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right-panel">
                <div class="card payment-card">
                    <h2>Payment Verification</h2>
                    
                    <div class="upload-row">
                        <i class="far fa-file-alt"></i>
                        <span>Upload your payment receipt</span>
                    </div>

                    <form action="process_payment.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                        <div class="form-group">
                            <label>Receipt / Transaction Number</label>
                            <input type="text" name="transaction_id" placeholder="123456789" class="text-input" required>
                        </div>

                        <div class="form-group">
                            <label>Upload Receipt Screenshot</label>
                            <div class="drag-drop-area" onclick="document.getElementById('receipt').click();">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <p id="file-name">Click to upload or drag and drop</p>
                                <span class="file-info">JPG, PNG (max. 5MB)</span>
                                <input type="file" id="receipt" name="receipt" class="file-input-hidden" required onchange="updateFileName(this)">
                            </div>
                        </div>

                        <button type="submit" class="confirm-btn">Confirm Payment</button>
                    </form>
                </div>
            </div>

        </section>
    </main>

    <footer>
        <div class="footer-grid">
            <div class="footer-section">
                <h3>EnrollEasy</h3>
                <p>Empowering students with quality education and innovative learning solutions. Join us in the journey of transforming education.</p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                     <li><a href="home.php#about">About Us</a></li>
                    <li><a href="course_catalog.php">Courses</a></li>
                    <li><a href="instructor_catalog.php">Instructors</a></li>
                    <li><a href="home.php#terms">Achievments</a></li>
                    <li><a href="home.php#contact">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Our Courses</h3>
                <ul>
                    <li><a href="course_catalog.php">Ethical Hacking & Cyber security</a></li>
                    <li><a href="course_catalog.php">Software Development</a></li>
                    <li><a href="course_catalog.php">Web Programming</a></li>
                    <li><a href="course_catalog.php">Hardware Technician</a></li>
                    <li><a href="course_catalog.php">Digital Marketing</a></li>
                    <li><a href="course_catalog.php">Data science</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>+94 721571760</p>
                <p><i class="far fa-envelope"></i> EnrollEasy@gmail.com</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p class="copyright">&copy; 2025 EnrollEasy. All rights reserved.</p>
            <div class="social-icons">
                <a href="#"><img src="images/whats.png" alt="WhatsApp"></a>
                <a href="#"><img src="images/fb.png" alt="Facebook"></a>
                <a href="#"><img src="images/insta.png" alt="Instagram"></a>
            </div>
        </div>
    </footer>
    <script>
    function updateFileName(input) {
        if (input.files && input.files.length > 0) {
            document.getElementById('file-name').textContent = input.files[0].name;
        }
    }
    </script>
</body>
</html>

<?php
include 'Admin/db_connect.php';

// Get course ID from URL if available
$selected_course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// Fetch all courses for the dropdown
$courses_sql = "SELECT CourseId, CourseName FROM courses ORDER BY CourseName ASC";
$courses_result = $conn->query($courses_sql);
$all_courses = [];
if ($courses_result && $courses_result->num_rows > 0) {
    while ($row = $courses_result->fetch_assoc()) {
        $all_courses[] = $row;
    }
}

// --- FORM HANDLING ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and escape data to prevent basic SQL injection
    $course    = $conn->real_escape_string($_POST['course']);
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $lastName  = $conn->real_escape_string($_POST['lastName']);
    $email     = $conn->real_escape_string($_POST['email']);
    $phone     = $conn->real_escape_string($_POST['phone']);
    $gender    = $conn->real_escape_string($_POST['gender']);
    $dob       = $conn->real_escape_string($_POST['dob']);
    $nic       = $conn->real_escape_string($_POST['nic']);
    $address   = $conn->real_escape_string($_POST['address']);

    // INSERT query (using correct lowercase column names from database)
    $sql = "INSERT INTO student (course, first_name, last_name, email, phone, gender, dob, nic, address) 
            VALUES ('$course', '$firstName', '$lastName', '$email', '$phone', '$gender', '$dob', '$nic', '$address')";

    if ($conn->query($sql) === TRUE) {
        // Success redirect
        $student_id = $conn->insert_id;
        // Success redirect to payment.php with student_id
        header("Location: payment.php?student_id=" . $student_id);
        exit();
    } else {
        // Display error if the query fails
        echo "<div style='color:red; text-align:center;'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration | EnrollEasy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="CSS/student_reg.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
<header>
  <div class="logo">
    <img src="images/grad.png" alt="EnrollEasy">
    <span style="color: white; font-weight: bold; font-size: 1.5rem; margin-left: 10px;">EnrollEasy</span>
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
  <div class="registration-wrapper">
    <div class="image-section">
      <div class="overlay"></div>
      <div class="image-content">
        <h2>Join EnrollEasy</h2>
        <p>Upgrade your skills with industry-driven programs and expert-led training.</p>
        <div class="feature-list">
          <div class="feature-item"><i class="fas fa-check-circle"></i> Expert Trainers</div>
          <div class="feature-item"><i class="fas fa-check-circle"></i> Flexible Learning</div>
          <div class="feature-item"><i class="fas fa-check-circle"></i> Recognized Certificates</div>
          <div class="feature-item"><i class="fas fa-check-circle"></i> Career Guidance</div>
          <div class="feature-item"><i class="fas fa-check-circle"></i> Friendly Environment</div>
        </div>
      </div>
    </div>

    <div class="form-section">
      <h1>Student Registration</h1>
      <p class="subtitle">Fill your details to enroll to courses</p>

      <form method="POST" action="stu_reg.php">
        <div class="form-group full-width">
          <label for="course">Select Course</label>
          <select id="course" name="course" required>
            <option value="">Select the Course</option>
            <?php foreach ($all_courses as $c): ?>
                <option value="<?php echo htmlspecialchars($c['CourseName']); ?>" 
                    <?php echo ($selected_course_id == $c['CourseId']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['CourseName']); ?>
                </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="firstName">First Name</label>
            <input type="text" id="firstName" name="firstName" placeholder="Anjaleena" required>
          </div>
          <div class="form-group">
            <label for="lastName">Last Name</label>
            <input type="text" id="lastName" name="lastName" placeholder="Jemsi" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="jemsi@gmail.com" required>
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="+94 77 123 4567" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
          </div>
        </div>

        <div class="form-group full-width">
          <label>NIC Number</label>
          <input type="text" name="nic" placeholder="XXXXXXXXX" required>
        </div>

        <div class="form-group full-width">
          <label>Address</label>
          <textarea name="address" placeholder="Enter your full address" required></textarea>
        </div>

        <button type="submit" class="submit-btn"><a href="payment.php
      ">Register Now </a></button>
      </form>
    </div>
  </div>
</main>

<footer>
    <div class="footer-container">
        <div class="footer-section" style="text-align: center; width: 100%;">
            <h3>EnrollEasy</h3>
            <p>© 2025 EnrollEasy. All rights reserved.</p>
        </div>
    </div>
</footer>
</body>
</html>

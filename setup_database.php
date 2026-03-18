<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "course_managment";

// Create connection without database
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' checked/created successfully.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);

// Create Table: courses
$sql = "CREATE TABLE IF NOT EXISTS courses (
    CourseId int(255) NOT NULL AUTO_INCREMENT,
    CourseName varchar(255) NOT NULL,
    CourseImage varchar(255) DEFAULT NULL,
    Duration varchar(255) NOT NULL,
    CourseDetails text NOT NULL,
    Course_content varchar(255) NOT NULL,
    Prerequisites varchar(255) NOT NULL,
    Fees int(11) NOT NULL,
    PRIMARY KEY (CourseId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

// Alter table to add CourseImage if it doesn't exist
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS CourseImage varchar(255) AFTER CourseName");

if ($conn->query($sql) === TRUE) {
    echo "Table 'courses' checked/created successfully.<br>";
} else {
    echo "Error creating table 'courses': " . $conn->error . "<br>";
}


// Create Table: enrollments
$sql = "CREATE TABLE IF NOT EXISTS enrollments (
    EnrollmentId int(11) NOT NULL AUTO_INCREMENT,
    StudentName varchar(255) NOT NULL,
    CourseName varchar(255) NOT NULL,
    Status varchar(50) NOT NULL DEFAULT 'Pending',
    PRIMARY KEY (EnrollmentId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if ($conn->query($sql) === TRUE) {
    echo "Table 'enrollments' checked/created successfully.<br>";
} else {
    echo "Error creating table 'enrollments': " . $conn->error . "<br>";
}

// Create Table: instructors
$sql = "CREATE TABLE IF NOT EXISTS instructors (
    InstructorId int(11) NOT NULL AUTO_INCREMENT,
    FirstName varchar(255) NOT NULL,
    LastName varchar(255) NOT NULL,
    Image varchar(255) DEFAULT NULL,
    Email varchar(255) NOT NULL,
    Qualification varchar(255) NOT NULL,
    Phone varchar(20) NOT NULL,
    Created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (InstructorId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if ($conn->query($sql) === TRUE) {
    echo "Table 'instructors' checked/created successfully.<br>";
} else {
    echo "Error creating table 'instructors': " . $conn->error . "<br>";
}

// Create Table: student
$sql = "CREATE TABLE IF NOT EXISTS student (
    id int(11) NOT NULL AUTO_INCREMENT,
    course varchar(255) NOT NULL,
    first_name varchar(100) NOT NULL,
    last_name varchar(100) NOT NULL,
    email varchar(150) NOT NULL,
    phone varchar(20) NOT NULL,
    gender varchar(10) NOT NULL,
    dob date NOT NULL,
    nic varchar(20) NOT NULL,
    address text NOT NULL,
    created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY email (email),
    UNIQUE KEY nic (nic)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if ($conn->query($sql) === TRUE) {
    echo "Table 'student' checked/created successfully.<br>";
} else {
    echo "Error creating table 'student': " . $conn->error . "<br>";
}

$conn->close();
?>

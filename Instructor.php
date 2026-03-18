<?php
include 'db_connect.php';

// --- SCHEMA MIGRATION / REPAIR ---
// 1. Ensure table exists
$conn->query("CREATE TABLE IF NOT EXISTS instructor (
    InstructorId INT AUTO_INCREMENT PRIMARY KEY,
    FirstName VARCHAR(255) NOT NULL,
    LastName VARCHAR(255) NOT NULL,
    Image LONGBLOB,
    Email VARCHAR(255) NOT NULL,
    Qualification VARCHAR(255) NOT NULL,
    Course VARCHAR(255) NOT NULL,
    Created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 1.2 RENAME Specialization to Course if it exists
$check_spec = $conn->query("SHOW COLUMNS FROM instructor LIKE 'Specialization'");
if ($check_spec && $check_spec->num_rows > 0) {
    $conn->query("ALTER TABLE instructor CHANGE Specialization Course VARCHAR(255) NOT NULL");
}

// 1.1 DROP Phone column if it exists (As requested)
$check_phone = $conn->query("SHOW COLUMNS FROM instructor LIKE 'Phone'");
if ($check_phone && $check_phone->num_rows > 0) {
    $conn->query("ALTER TABLE instructor DROP COLUMN Phone");
}

// 2. Check for the common typo 'Instrcutor_ID' and fix it if it exists
$check_typo = $conn->query("SHOW COLUMNS FROM instructor LIKE 'Instrcutor_ID'");
if ($check_typo && $check_typo->num_rows > 0) {
    $conn->query("ALTER TABLE instructor CHANGE Instrcutor_ID InstructorId INT AUTO_INCREMENT");
}

// 3. Check for old snake_case columns and rename them to CamelCase if they exist
$snake_columns = [
    'First_name' => 'FirstName',
    'Last_name' => 'LastName'
];
foreach ($snake_columns as $old => $new) {
    $check = $conn->query("SHOW COLUMNS FROM instructor LIKE '$old'");
    if ($check && $check->num_rows > 0) {
        $conn->query("ALTER TABLE instructor CHANGE $old $new VARCHAR(255) NOT NULL");
    }
}

// 4. Ensure Course column exists
$new_cols = [
    'Course' => "VARCHAR(255) NOT NULL"
];
foreach ($new_cols as $col => $def) {
    $check = $conn->query("SHOW COLUMNS FROM instructor LIKE '$col'");
    if ($check && $check->num_rows == 0) {
        $conn->query("ALTER TABLE instructor ADD $col $def AFTER Qualification");
    }
}
// --- END SCHEMA MIGRATION ---

// HANDLE DELETE
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM instructor WHERE InstructorId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: Instructor.php");
    exit();
}

// HANDLE FORM SUBMIT (ADD & UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_instructor'])) {
    $id = $_POST['instructor_id'];
    $fName = $_POST['firstName'];
    $lName = $_POST['lastName'];
    $email = $_POST['email'];
    $qual = $_POST['qualification'];
    $course = $_POST['course'];

    $imgData = null;
    if (isset($_FILES['instructorImage']) && $_FILES['instructorImage']['tmp_name'] != "") {
        $imgData = file_get_contents($_FILES['instructorImage']['tmp_name']);
    }

    if (!empty($id)) {
        // UPDATE
        if ($imgData !== null) {
            $stmt = $conn->prepare("UPDATE instructor SET FirstName=?, LastName=?, Email=?, Qualification=?, Course=?, Image=? WHERE InstructorId=?");
            $null = NULL;
            $stmt->bind_param("sssssbi", $fName, $lName, $email, $qual, $course, $null, $id);
            $stmt->send_long_data(5, $imgData);
        } else {
            $stmt = $conn->prepare("UPDATE instructor SET FirstName=?, LastName=?, Email=?, Qualification=?, Course=? WHERE InstructorId=?");
            $stmt->bind_param("sssssi", $fName, $lName, $email, $qual, $course, $id);
        }
    } else {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO instructor (FirstName, LastName, Email, Qualification, Course, Image) VALUES (?, ?, ?, ?, ?, ?)");
        $null = NULL;
        $stmt->bind_param("sssssb", $fName, $lName, $email, $qual, $course, $null);
        if ($imgData !== null) $stmt->send_long_data(5, $imgData);
    }

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: Instructor.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
}

// FETCH DATA
$result = $conn->query("SELECT * FROM instructor ORDER BY InstructorId ASC");
$allData = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        if (isset($row['Image']) && $row['Image']) {
            $row['Img_Base64'] = 'data:image/jpeg;base64,' . base64_encode($row['Image']);
        } else {
            $row['Img_Base64'] = null;
        }
        unset($row['Image']); 
        $allData[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EnrollEasy - Instructor Management</title>
    <link rel="stylesheet" type="text/css" href="../css/instructor.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <div class="enroll-logo"><img src="../images/grad.png"> EnrollEasy</div>
    <p>Welcome, Administrator!</p>
    <button><a href="Dashboard.php">Dashboard</a></button>
    <button><a href="stu.php">Students</a></button>
    <button><a href="course.php">Courses</a></button>
    <button class="active"><a href="Instructor.php">Instructors</a></button>
</div>

<div class="main">
    <div class="content">
        <header class="page-header">
            <h1>Instructor Management</h1>
            <button class="btn btn-primary" onclick="openAddModal()">+ Add New Instructor</button>
        </header>

        <div class="search-bar controls">
            <input type="text" id="searchInput" placeholder="Search by name, email, course..." onkeyup="doSearch()">
        </div>

        <?php if(isset($error)): ?>
            <div style="color:red; background:white; padding:10px; border-radius:5px; margin-bottom:10px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table class="instructor-table" id="iTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Photo</th>
                        <th>Email</th>
                        <th>Qualification</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allData)): ?>
                        <tr><td colspan="8" style="text-align:center;">No instructors found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($allData as $i): ?>
                        <tr>
                            <td><?php echo $i['InstructorId']; ?></td>
                            <td><?php echo htmlspecialchars($i['FirstName']); ?></td>
                            <td><?php echo htmlspecialchars($i['LastName']); ?></td>
                            <td style="text-align:center;">
                                <?php if($i['Img_Base64']): ?>
                                    <img src="<?php echo $i['Img_Base64']; ?>" class="instructor-img">
                                <?php else: ?>
                                    <div class="no-image"><?php echo substr($i['FirstName'],0,1).substr($i['LastName'],0,1); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($i['Email']); ?></td>
                            <td><?php echo htmlspecialchars($i['Qualification']); ?></td>
                            <td><?php echo htmlspecialchars($i['Course']); ?></td>
                            <td class="actions">
                                <button type="button" class="btn btn-edit" 
                                        onclick='openEditModal(<?php echo json_encode($i); ?>)'>
                                    Edit
                                </button>
                                <a href="Instructor.php?delete_id=<?php echo $i['InstructorId']; ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this instructor?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="instructorModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add New Instructor</h2>
        <form method="POST" enctype="multipart/form-data" id="instructorForm">
            <input type="hidden" name="instructor_id" id="instructorId">
            <input type="hidden" name="save_instructor" value="1">
            
            <div class="form-row">
                <div class="form-col form-group">
                    <label>First Name</label>
                    <input type="text" name="firstName" id="fName" required>
                </div>
                <div class="form-col form-group">
                    <label>Last Name</label>
                    <input type="text" name="lastName" id="lName" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="emailField" required>
            </div>

            <div class="form-group">
                <label>Qualification</label>
                <input type="text" name="qualification" id="qualField" required>
            </div>

             <div class="form-group">
                <label>Course They Teach</label>
                <input type="text" name="course" id="courseField" required>
            </div>


            <div class="form-group">
                <label>Profile Image</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="instructorImage" id="imageInput" accept="image/*" class="file-upload-input" onchange="previewImage(this)">
                    <label for="imageInput" class="file-upload-label">
                        <span class="upload-icon">📁</span>
                        <span class="upload-text" id="uploadText">Choose a file or drag and drop</span>
                    </label>
                </div>
                <div class="image-preview-container" id="previewContainer" style="display:none;">
                    <div class="image-preview-wrapper" style="display:flex; flex-direction:column; align-items:center;">
                        <img id="imagePreview" class="image-preview" src="">
                        <span class="file-name" id="fileName"></span>
                        <button type="button" class="remove-image-btn" onclick="removeSelectedImage()">Remove Image</button>
                    </div>
                </div>
                <small id="imgNote" style="display:none; color:#666;">Leave empty to keep current image</small>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; height:45px;">Save Instructor</button>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('instructorModal');

    function openAddModal() {
        document.getElementById('modalTitle').innerText = "Add New Instructor";
        document.getElementById('instructorForm').reset();
        document.getElementById('instructorId').value = "";
        document.getElementById('imgNote').style.display = "none";
        removeSelectedImage();
        modal.style.display = "block";
    }

    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = "Edit Instructor";
        document.getElementById('instructorId').value = data.InstructorId;
        document.getElementById('fName').value = data.FirstName;
        document.getElementById('lName').value = data.LastName;
        document.getElementById('emailField').value = data.Email;
        document.getElementById('qualField').value = data.Qualification;
        document.getElementById('courseField').value = data.Course;
        document.getElementById('imgNote').style.display = "block";
        removeSelectedImage();
        modal.style.display = "block";
    }

    function closeModal() { modal.style.display = "none"; }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('fileName').innerText = input.files[0].name;
                document.getElementById('previewContainer').style.display = "block";
                document.getElementById('uploadText').innerText = "File selected";
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeSelectedImage() {
        document.getElementById('imageInput').value = "";
        document.getElementById('previewContainer').style.display = "none";
        document.getElementById('uploadText').innerText = "Choose a file or drag and drop";
    }

    function doSearch() {
        let filter = document.getElementById('searchInput').value.toLowerCase();
        let rows = document.querySelectorAll('#iTable tbody tr');
        rows.forEach(row => {
            if(row.cells.length > 1) {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
            }
        });
    }

    window.onclick = (e) => { if(e.target == modal) closeModal(); }
</script>

</body>
</html>

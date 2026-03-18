<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EnrollEasy - Admin Students</title>

    <link rel="stylesheet" type="text/css" href="../css/Student.css">
</head>

<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <div class="enroll-logo"><img src="../images/grad.png"> EnrollEasy</div>
        <p>Welcome, Administrator!</p>
        <button><a href="Dashboard.html">Dashboard</a></button>
        <button class="active"><a href="student.html">Students</a></button>
        <button><a href="course.html">Courses</a></button>
        <button><a href="enrollment.html">Enrollments</a></button>
        <button><a href="instructor.html">Instructors</a></button>
        <button><a href="admin_payment.html">Payments</a></button>
    </div>

    <!-- ===== MAIN ===== -->
    <div class="main">
        <div class="content">

            <header class="page-header">
                <h1>Student Management</h1>
                <button class="btn btn-primary" id="addStudentBtn">+ Add New Student</button>
            </header>

            <section class="controls">
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search by name, email, NIC...">
                </div>
            </section>

            <div class="table-container">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>DOB</th>
                            <th>NIC</th>
                            <th>Address</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody"></tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- ===== MODAL ===== -->
    <div id="studentModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeModalBtn">&times;</span>
            <h2 id="modalTitle">Add New Student</h2>
            <form id="studentForm">
                <input type="hidden" id="studentId">
                <div class="form-row">
                    <div class="form-col form-group">
                        <label>First Name</label>
                        <input id="fName" required>
                    </div>
                    <div class="form-col form-group">
                        <label>Last Name</label>
                        <input id="lName" required>
                    </div>
                </div>
                <div class="form-group"><label>Email</label><input id="email" type="email" required></div>
                <div class="form-group"><label>Password</label><input id="password" type="password" required></div>
                <div class="form-row">
                    <div class="form-col form-group"><label>DOB</label><input id="dob" type="date"></div>
                    <div class="form-col form-group"><label>Gender</label><select id="gender">
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select></div>
                </div>
                <div class="form-group"><label>NIC</label><input id="nic"></div>
                <div class="form-group"><label>Address</label><input id="address"></div>
                <div class="form-group"><label>Phone</label><input id="phone"></div>
                <button class="btn btn-primary" type="submit">Save Student</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('studentModal');
        const addBtn = document.getElementById('addStudentBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        addBtn.onclick = () => modal.style.display = 'block';
        closeBtn.onclick = () => modal.style.display = 'none';
        window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; }

        document.addEventListener('DOMContentLoaded', () => {
            // --- DOM Elements ---
            const studentTableBody = document.getElementById('studentTableBody');
            const addStudentBtn = document.getElementById('addStudentBtn');
            const studentModal = document.getElementById('studentModal');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const studentForm = document.getElementById('studentForm');
            const modalTitle = document.getElementById('modalTitle');
            const searchInput = document.getElementById('searchInput');
            const studentIdInput = document.getElementById('studentId');

            // --- Sample Data ---
            let students = [
                { id: 'STU001', fName: 'Anjaleena', lName: 'Jemsi', email: 'AnjaleenaJemsi@gmail.com', password: 'Anjaleena2005', dob: '20005-04-13', nic: '200560603388', address: 'Kandapola,Nuwara eliya', gender: 'Female', phone: '072245633457' },
                { id: 'STU002', fName: 'Jane', lName: 'Smith', email: 'jane.smith@example.com', password: 'securepass', dob: '2001-08-22', nic: '987654322V', address: '456 Hill Ave, Kandy', gender: 'Female', phone: '0719876543' },
                { id: 'STU003', fName: 'Peter', lName: 'Jones', email: 'peter.jones@example.com', password: 'qwerty', dob: '1999-11-30', nic: '991234567V', address: '789 Oak Rd, Galle', gender: 'Male', phone: '0755555555' },
            ];
            // Render the student table
            const renderTable = () => {
                studentTableBody.innerHTML = '';
                students.forEach(student => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${student.id}</td>
                        <td>${student.fName}</td>
                        <td>${student.lName}</td>
                        <td>${student.email}</td>
                        <td>${student.dob}</td>
                        <td>${student.nic}</td>
                        <td>${student.address}</td>
                        <td>${student.gender}</td>
                        <td>${student.phone}</td>
                        <td class="actions">
                            <button class="btn btn-edit" data-id="${student.id}">Edit</button>
                            <button class="btn btn-delete" data-id="${student.id}">Delete</button>
                        </td>
                    `;
                    studentTableBody.appendChild(row);
                });
            };

            // Open Modal (for Add or Edit)
            const openModal = (student = null) => {
                if (student) {
                    modalTitle.textContent = 'Edit Student';
                    document.getElementById('fName').value = student.fName;
                    document.getElementById('lName').value = student.lName;
                    document.getElementById('email').value = student.email;
                    document.getElementById('password').value = student.password;
                    document.getElementById('dob').value = student.dob;
                    document.getElementById('nic').value = student.nic;
                    document.getElementById('address').value = student.address;
                    document.getElementById('gender').value = student.gender;
                    document.getElementById('phone').value = student.phone;
                    studentIdInput.value = student.id;
                } else {
                    modalTitle.textContent = 'Add New Student';
                    studentForm.reset();
                    studentIdInput.value = '';
                }
                studentModal.style.display = 'block';
            };

            // Close Modal
            const closeModal = () => {
                studentModal.style.display = 'none';
            };

            // Handle Form Submission (Add or Edit)
            const handleFormSubmit = (e) => {
                e.preventDefault();
                const formData = new FormData(studentForm);
                const studentData = {
                    fName: document.getElementById('fName').value,
                    lName: document.getElementById('lName').value,
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value,
                    dob: document.getElementById('dob').value,
                    nic: document.getElementById('nic').value,
                    address: document.getElementById('address').value,
                    gender: document.getElementById('gender').value,
                    phone: document.getElementById('phone').value,
                };

                const studentId = studentIdInput.value;
                if (studentId) {
                    // Edit existing student
                    const index = students.findIndex(s => s.id === studentId);
                    if (index !== -1) {
                        students[index] = { ...students[index], ...studentData };
                    }
                } else {
                    // Add new student
                    const newId = 'STU' + String(students.length + 1).padStart(3, '0');
                    students.push({ id: newId, ...studentData });
                }

                renderTable();
                closeModal();
            };

            // Handle Delete
            const handleDelete = (id) => {
                if (confirm('Are you sure you want to delete this student?')) {
                    students = students.filter(student => student.id !== id);
                    renderTable();
                }
            };

            // Handle Search
            const handleSearch = () => {
                const searchTerm = searchInput.value.toLowerCase();
                const rows = studentTableBody.getElementsByTagName('tr');
                Array.from(rows).forEach(row => {
                    const textContent = row.textContent.toLowerCase();
                    row.style.display = textContent.includes(searchTerm) ? '' : 'none';
                });
            };

            // --- Event Listeners ---
            addStudentBtn.addEventListener('click', () => openModal());
            closeModalBtn.addEventListener('click', closeModal);
            studentForm.addEventListener('submit', handleFormSubmit);
            searchInput.addEventListener('input', handleSearch);

            // Use event delegation for dynamic buttons (Edit/Delete)
            studentTableBody.addEventListener('click', (e) => {
                if (e.target.classList.contains('btn-edit')) {
                    const studentId = e.target.getAttribute('data-id');
                    const student = students.find(s => s.id === studentId);
                    if (student) openModal(student);
                }
                if (e.target.classList.contains('btn-delete')) {
                    const studentId = e.target.getAttribute('data-id');
                    handleDelete(studentId);
                }
            });

            // Close modal if user clicks outside of it
            window.addEventListener('click', (e) => {
                if (e.target === studentModal) {
                    closeModal();
                }
            });

            // --- Initial Render ---
            renderTable();
        });
    </script>

</body>

</html>
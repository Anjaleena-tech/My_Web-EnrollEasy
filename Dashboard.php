<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EnrollEasy - Dashboard</title>

<link rel="stylesheet" type="text/css" href="../css/Dashboard.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="enroll-logo">
        <img src="../images/grad.png"> EnrollEasy
    </div>
    <p>Welcome, Administrator!</p>

    <button class="active"><a href="Dashboard.html">Dashboard</a></button>
    <button><a href="student.html">Students</a></button>
    <button><a href="course.html">Courses</a></button>
    <button><a href="enrollment.html">Enrollments</a></button>
    <button><a href="instructor.html">Instructors</a></button>
    <button ><a href="admin_payment.html">Payments</a></button>
</div>

<!-- MAIN DASHBOARD -->
<div class="main">
<div class="content">

    <!-- HEADER -->
    <div class="dashboard-header">
        <h1 style="font-family: 'Times New Roman', Times, serif;">Dashboard</h1>

        <div class="user-info">
            <span>Welcome, Admin</span>
            <img src="../images/icons8-admin-100.png">
        </div>
    </div>

    <!-- KPI ROW -->
    <div class="kpi-row">

        <div class="kpi-card">
            <div class="kpi-left">
                <h2>1,234</h2>
                <p>Total Students</p>
            </div>
            <div class="kpi-icon blue">
                <img src="../images/icons8-student-100.png">
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-left">
                <h2>56</h2>
                <p>Total Courses</p>
            </div>
            <div class="kpi-icon green">
                <img src="../images/icons8-course-100 (1).png">
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-left">
                <h2>28</h2>
                <p>Total Instructors</p>
            </div>
            <div class="kpi-icon orange">
                <img src="../images/icons8-course-100.png">
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-left">
                <h2>$48,560</h2>
                <p>Total Revenue</p>
            </div>
            <div class="kpi-icon red">
                <img src="../images/icons8-revenue-100.png">
            </div>
        </div>

    </div>

    <!-- CHARTS -->
    <div class="charts-grid">

        <!-- Bar Chart -->
        <div class="chart-box">
            <div class="chart-title" style="font-family: 'Times New Roman', Times, serif;">Monthly Revenue</div>
            <div id="barChart"></div>
        </div>

        <!-- Pie Chart -->
        <div class="chart-box">
            <div class="chart-title">Enrollments by Category</div>

            <div class="pie-chart-wrapper">
                <div class="pie"></div>

                <ul class="legend">
                    <li><span style="background:#3498db"></span>Cyber security (30%)</li>
                    <li><span style="background:#2ecc71"></span>Software Development(30%)</li>
                    <li><span style="background:#f39c12"></span>Web programming(20%)</li>
                    <li><span style="background:#e74c3c"></span>Hardware technician(20%)</li>
                </ul>
            </div>
        </div>

    </div>

</div>
</div>

<!-- JS for Bar Chart -->
<script>
const values = [80, 55, 95, 60, 110, 90];
const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun"];
const container = document.getElementById("barChart");

values.forEach((v, i) => {
    const bar = document.createElement("div");
    bar.classList.add("bar");
    bar.style.height = v * 2 + "px";

    const label = document.createElement("div");
    label.classList.add("bar-label");
    label.textContent = months[i];

    bar.appendChild(label);
    container.appendChild(bar);
});
</script>

</body>
</html>

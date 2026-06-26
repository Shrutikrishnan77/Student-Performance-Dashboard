<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="student-body">

<div class="container-fluid">

    <div class="sidebar">

        <h2>Dashboard</h2>

        <p onclick="showSection('results')">Academic</p>

        <p onclick="showSection('attendance')">Attendance</p>

        <p onclick="showSection('achievements')">Achievements</p>

        <p onclick="showSection('password')">
            Change Password
        </p>

    </div>

    <div class="main">

        <h2 id="studentName"></h2>

        <!-- RESULTS -->

        <div id="results" class="section">

            <div class="card p-3 mb-3">
                <h4>Total Marks</h4>
                <div id="total"></div>
            </div>

            <div class="card p-3 mb-3">
                <h4>Average Marks</h4>
                <div id="avg"></div>
            </div>

            <div class="card p-3 mb-3">
                <h4>Status</h4>
                <div id="status"></div>
            </div>

            <div class="chart-box">
                <canvas id="chart"></canvas>
            </div>

        </div>

        <!-- ATTENDANCE -->

        <div id="attendance" class="section" style="display:none;">
            <div id="attendanceCards"></div>
        </div>

        <!-- ACHIEVEMENTS -->

        <div id="achievements"
             class="section"
             style="display:none;">

            <h2>Achievements</h2>

            <div id="achievementCards"></div>

        </div>

        <!-- CHANGE PASSWORD -->

        <div id="password"
             class="section"
             style="display:none;">

            <h2>Change Password</h2>

            <input
            type="password"
            id="oldPass"
            class="form-control mb-3"
            placeholder="Old Password">

            <input
            type="password"
            id="newPass"
            class="form-control mb-3"
            placeholder="New Password">

            <button
            onclick="changePassword()"
            class="btn btn-primary">

            Change Password

            </button>

        </div>

    </div>

</div>

<button
onclick="downloadPDF()"
class="btn btn-primary mt-3">

Download PDF

</button>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="student.js"></script>

</body>
</html>
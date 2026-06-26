<!DOCTYPE html>
<html>
<head>

<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="teacher-body">

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2 class="mb-4">🎓 Teacher</h2>

        <ul>
            <li onclick="showTab('analytics')">
                <i class="fa fa-chart-pie"></i> Dashboard
            </li>

            <li onclick="showTab('add')">
                <i class="fa fa-user-plus"></i> Add Student
            </li>

            <li onclick="showTab('update')">
                <i class="fa fa-edit"></i> Attendance
            </li>
        </ul>

    </div>

    <!-- MAIN -->
    <div class="main container-fluid p-4">

        <!-- DASHBOARD -->
        <div id="analytics" class="tab">

            <h2 class="mb-4">Class Overview</h2>

            <div class="row g-4">

                <!-- CARDS -->
                <div class="col-md-8">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="card shadow p-3 text-center">
                                <h5>Total Students</h5>
                                <h2 id="total"></h2>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card shadow p-3 text-center">
                                <h5>Pass</h5>
                                <h2 id="pass"></h2>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card shadow p-3 text-center">
                                <h5>Fail</h5>
                                <h2 id="fail"></h2>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- PIE CHART -->
                <div class="col-md-4">

                    <div class="card shadow p-3">

                        <canvas id="pieChart"></canvas>

                    </div>

                </div>

            </div>

            <!-- TABLE -->
            <div class="card shadow mt-4 p-3">

                <h4 class="mb-3">Student Records</h4>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover"
                    id="studentTable">

                        <thead class="table-dark">

                            <tr>
                                <th>Reg No</th>
                                <th>Name</th>
                                <th>Sem 1 Marks</th>
                                <th>Sem 2 Marks</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody></tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- ADD STUDENT -->
        <div id="add" class="tab" style="display:none;">

            <div class="card shadow p-4">

                <h2 class="mb-4">Add Student</h2>

                <div class="row g-3">

                    <div class="col-md-4">
                        <input id="regNo"
                        class="form-control"
                        placeholder="Register Number">
                    </div>

                    <div class="col-md-4">
                        <input id="name"
                        class="form-control"
                        placeholder="Student Name">
                    </div>

                    <div class="col-md-4">
                        <input id="password"
class="form-control"
placeholder="Password">
                    </div>

                </div>

                <!-- SEM 1 -->
                <h4 class="mt-4">Semester 1 Marks</h4>

                <div class="row g-3">

                    <div class="col-md-2">
                        <input id="oops"
                        class="form-control"
                        placeholder="OOPS">
                    </div>

                    <div class="col-md-2">
                        <input id="eng"
                        class="form-control"
                        placeholder="English">
                    </div>

                    <div class="col-md-2">
                        <input id="maths"
                        class="form-control"
                        placeholder="Maths">
                    </div>

                    <div class="col-md-2">
                        <input id="fwt"
                        class="form-control"
                        placeholder="FWT">
                    </div>

                    <div class="col-md-2">
                        <input id="dsa"
                        class="form-control"
                        placeholder="DSA">
                    </div>

                </div>

                <!-- SEM 2 -->
                <h4 class="mt-4">Semester 2 Marks</h4>

                <div class="row g-3">

                    <div class="col-md-2">
                        <input id="oops2"
                        class="form-control"
                        placeholder="OOPS">
                    </div>

                    <div class="col-md-2">
                        <input id="eng2"
                        class="form-control"
                        placeholder="English">
                    </div>

                    <div class="col-md-2">
                        <input id="maths2"
                        class="form-control"
                        placeholder="Maths">
                    </div>

                    <div class="col-md-2">
                        <input id="fwt2"
                        class="form-control"
                        placeholder="FWT">
                    </div>

                    <div class="col-md-2">
                        <input id="dsa2"
                        class="form-control"
                        placeholder="DSA">
                    </div>

                </div>

                <button
                onclick="addStudentDB()"
                class="btn btn-primary mt-4">

                Add Student

                </button>

            </div>

        </div>

        <!-- UPDATE ATTENDANCE -->
        <div id="update" class="tab" style="display:none;">

            <div class="card shadow p-4">

                <h2 class="mb-4">Update Attendance</h2>

                <div class="row g-3">

                    <div class="col-md-4">
                        <input id="ureg"
                        class="form-control"
                        placeholder="Register Number">
                    </div>

                    <div class="col-md-2">
                        <input id="uoops"
                        class="form-control"
                        placeholder="OOPS %">
                    </div>

                    <div class="col-md-2">
                        <input id="ueng"
                        class="form-control"
                        placeholder="English %">
                    </div>

                    <div class="col-md-2">
                        <input id="umaths"
                        class="form-control"
                        placeholder="Maths %">
                    </div>

                    <div class="col-md-2">
                        <input id="ufwt"
                        class="form-control"
                        placeholder="FWT %">
                    </div>

                    <div class="col-md-2 mt-3">
                        <input id="udsa"
                        class="form-control"
                        placeholder="DSA %">
                    </div>

                </div>

                <button
                onclick="updateAttendance()"
                class="btn btn-success mt-4">

                Update Attendance

                </button>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="teacher.js"></script>

</body>
</html>
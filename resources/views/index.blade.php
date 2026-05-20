<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMSync | Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{ asset('StuvoAssets/css/dashboard.css') }}">
</head>

<body>

<div class="sidebar">
    <div>
        <div class="logo">SMSYNC</div>

        <div class="menu">
            <a href="{{ route('dashboard.index') }}" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Students</a>
            <a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
            <a href="{{ route('courses.index') }}"><i class="fas fa-book"></i> Courses</a>
            <a href="{{ route('attendances.index') }}"><i class="fas fa-calendar-check"></i> Attendance</a>
            <a href="{{ route('enrollments.index') }}"><i class="fas fa-user-plus"></i> Enrollments</a>
        </div>
    </div>

    <div>
        <div class="help-box">
            <h4>Need Help?</h4>
            <p>You can manage students, teachers, and schedules here.</p>
        </div>

        <div class="logout">
            <a href="{{ route('login') }}">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <h2>School Management System</h2>

        <div class="profile">
            <label for="profileUpload" class="profile-upload">
                <img id="profilePreview" src="StuvoAssets/profile.png" alt="Profile">
                <div class="upload-overlay"><i class="fas fa-camera"></i></div>
            </label>

            <input type="file" id="profileUpload" hidden>

            <div>
                <strong>{{ Auth::user()->name }}</strong>
                <p class="role">Administrator</p>
            </div>
        </div>
    </div>

    <div class="dashboard">

        <div>

            <div class="welcome-card">
                <h1>Welcome back, {{ Auth::user()->name }} 👋</h1>
                <p>Manage students, teachers, courses, and monitor school activities easily.</p>
                <button class="btn">View Reports</button>
            </div>

            <div class="stats-grid">

                <div class="card">
                    <div class="icon-box"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <h2>{{ $studentCount ?? 0 }}</h2>
                        <p>Students</p>
                    </div>
                </div>

                <div class="card">
                    <div class="icon-box"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div>
                        <h2>{{ $teacherCount ?? 0 }}</h2>
                        <p>Teachers</p>
                    </div>
                </div>

                <div class="card">
                    <div class="icon-box"><i class="fas fa-user-plus"></i></div>
                    <div>
                        <h2>{{ $enrollmentCount ?? 0 }}</h2>
                        <p>Enrollments</p>
                    </div>
                </div>

            </div>

            <div class="table-card">

                <h3>Recent Students</h3>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>Address</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->age }}</td>
                            <td>{{ $student->address }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>

        <div class="right-panel">

            <div class="calendar-box">
                <div class="calendar-header">May 2026</div>

                <div class="calendar">
                    <div class="day-name">S</div>
                    <div class="day-name">M</div>
                    <div class="day-name">T</div>
                    <div class="day-name">W</div>
                    <div class="day-name">T</div>
                    <div class="day-name">F</div>
                    <div class="day-name">S</div>

                    <div></div><div></div><div></div>
                    <div>1</div><div>2</div><div>3</div><div>4</div>
                    <div>5</div><div>6</div><div>7</div><div>8</div><div>9</div><div>10</div><div>11</div>
                    <div>12</div><div>13</div><div>14</div><div>15</div><div>16</div><div>17</div>
                    <div class="today">18</div>
                    <div>19</div><div>20</div><div>21</div><div>22</div><div>23</div><div>24</div>
                    <div>25</div><div>26</div><div>27</div><div>28</div><div>29</div><div>30</div><div>31</div>
                </div>
            </div>

            <div class="reminder-box">
                <h3>Reminders</h3>

                <div class="reminder">
                    <strong>Enrollment Deadline</strong>
                    <small>May 20, 2026</small>
                </div>

                <div class="reminder">
                    <strong>Faculty Meeting</strong>
                    <small>May 22, 2026</small>
                </div>

                <div class="reminder">
                    <strong>Final Exam Week</strong>
                    <small>Starts May 25</small>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
const profileUpload = document.getElementById("profileUpload");
const profilePreview = document.getElementById("profilePreview");

profileUpload.addEventListener("change", function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            profilePreview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>
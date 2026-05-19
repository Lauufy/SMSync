<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMSync | Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* ================= GLOBAL ================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #0f172a, #020617 70%);
            color: #fff;
            display: flex;
            min-height: 100vh;
            letter-spacing: 0.3px;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Poppins', sans-serif;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(18px);
            padding: 25px 20px;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            font-size: 40px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 35px;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(45deg, #c084fc, #60a5fa);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #94a3b8;
            text-decoration: none;
            padding: 14px;
            border-radius: 14px;
            margin-bottom: 10px;
            transition: 0.25s ease;
            font-weight: 500;
            font-size: 15px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(99, 102, 241, 0.15);
            color: #c4b5fd;
            transform: translateX(6px);
        }

        .help-box {
            background: rgba(15, 23, 42, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.06);
            padding: 20px;
            border-radius: 18px;
            backdrop-filter: blur(12px);
        }

        .help-box h4 {
            margin-bottom: 8px;
            color: #fff;
            font-size: 18px;
        }

        .help-box p {
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.6;
        }

        /* ================= MAIN ================= */

        .main {
            flex: 1;
            margin-left: 280px;
            padding: 25px;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            padding: 16px 22px;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        }

        .topbar h2 {
            font-size: 24px;
            font-weight: 700;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .profile strong {
            font-size: 15px;
            font-weight: 600;
        }

        .profile-upload {
            position: relative;
            width: 58px;
            height: 58px;
            cursor: pointer;
        }

        .profile-upload img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #8b5cf6;
        }

        .upload-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: 0.25s ease;
            color: white;
            font-size: 14px;
        }

        .profile-upload:hover .upload-overlay {
            opacity: 1;
        }

        .role {
            font-size: 13px;
            color: #94a3b8;
        }

        /* ================= DASHBOARD ================= */

        .dashboard {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        /* ================= WELCOME CARD ================= */

        .welcome-card {
            background: #0f172ab3;
            backdrop-filter: blur(18px);
            border: 1px solid #ffffff0f;
            padding: 30px;
            border-radius: 24px;
            margin-bottom: 22px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
        }

        .welcome-card h1 {
            margin-bottom: 12px;
            font-size: 34px;
            font-weight: 700;
        }

        .welcome-card p {
            color: #94a3b8;
            margin-bottom: 20px;
            line-height: 1.7;
            font-size: 15px;
        }

        /* ================= BUTTON ================= */

        .btn {
            background: linear-gradient(45deg, #5b21b6, #7c3aed);
            border: none;
            padding: 13px 20px;
            border-radius: 14px;
            color: white;
            cursor: pointer;
            transition: 0.25s ease;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        .btn:hover {
            transform: scale(1.04);
            opacity: 0.95;
        }

        /* ================= STATS ================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .card {
            background: #0f172ae3;
            border-radius: 4px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        /* Colored icon box */
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-box i {
            color: white;
            font-size: 22px;
        }

        /* Card text */
        .card-info h2 {
            font-size: 22px;
            color: #ffffff;
            margin-bottom: 3px;
        }

        .card-info p {
            font-size: 14px;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .card-info span {
            font-size: 12px;
            color: #ffffff;
        }

        /* Different colors */
        .red {
            background: #ff4d4d;
        }

        .green {
            background: #8bc34a;
        }

        .blue {
            background: #29b6f6;
        }

        .cyan {
            background: #26c6da;
        }

        /* ================= TABLE ================= */

        .table-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(18px);
            margin-top: 20px;
            border-radius: 22px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
        }

        .table-card h3 {
            margin-bottom: 15px;
            font-size: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            overflow: hidden;
        }

        table th,
        table td {
            padding: 16px;
            text-align: left;
        }

        table th {
            color: #c4b5fd;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-family: 'Poppins', sans-serif;
        }

        table td {
            color: #e2e8f0;
            font-size: 14px;
        }

        table tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: 0.2s ease;
        }

        table tr:hover {
            background: rgba(99, 102, 241, 0.06);
        }

        /* ================= RIGHT PANEL ================= */

        .right-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .calendar-box,
        .reminder-box {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(18px);
            padding: 24px;
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
        }

        /* ================= CALENDAR ================= */

        .calendar-header {
            text-align: center;
            margin-bottom: 18px;
            font-weight: 700;
            font-size: 20px;
            color: #c084fc;
            font-family: 'Poppins', sans-serif;
        }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            text-align: center;
        }

        .calendar div {
            padding: 11px;
            border-radius: 12px;
            background: rgba(2, 6, 23, 0.8);
            font-size: 14px;
            color: #cbd5e1;
            transition: 0.2s ease;
        }

        .calendar div:hover {
            background: rgba(124, 58, 237, 0.15);
        }

        .calendar .day-name {
            background: transparent;
            color: #94a3b8;
            font-weight: 700;
        }

        .calendar .today {
            background: linear-gradient(45deg, #6d28d9, #8b5cf6);
            color: white;
            font-weight: bold;
        }

        /* ================= REMINDERS ================= */

        .reminder-box h3 {
            margin-bottom: 14px;
            font-size: 24px;
        }

        .reminder {
            background: rgba(2, 6, 23, 0.85);
            padding: 16px;
            border-radius: 16px;
            margin-top: 12px;
            transition: 0.2s ease;
        }

        .reminder:hover {
            background: rgba(30, 41, 59, 0.85);
        }

        .reminder strong {
            display: block;
            margin-bottom: 5px;
            font-size: 15px;
        }

        .reminder small {
            color: #94a3b8;
            font-size: 13px;
        }

        .logout a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #ffffffdc;
            text-decoration: none;
            padding: 10px;
            border-radius: 14px;
            transition: 0.25s ease;
            font-weight: 500;
            background: rgba(246, 70, 85, 0.66);
            margin-top: 15px;
            text-align: center;
        }

        .logout a:hover {
            background: rgba(245, 54, 54, 0.85);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* ================= SCROLLBAR ================= */

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #6d28d9;
            border-radius: 10px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 1000px) {

            .dashboard {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div>

            <div class="logo">SMSYNC</div>

            <div class="menu">

                <a href="{{ route('dashboard.index') }}" class="active">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>

                <a href="{{ route('students.index') }}">
                    <i class="fas fa-user-graduate"></i>
                    Students
                </a>

                <a href="{{ route('teacher.index') }}">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Teachers
                </a>

                <a href="{{ route('courses.index') }}">
                    <i class="fas fa-book"></i>
                    Courses</a>

                <a href="{{ route('attendances.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    Attendance</a>
            </div>

        </div>

        <div>
            <div class="help-box">
                <h4>Need Help?</h4>
                <p>You can manage students, teachers, and schedules here.</p>
            </div>

            <div class="logout">
                <a href="{{ route('login') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <h2>School Management System</h2>

            <div class="profile">

                <label for="profileUpload" class="profile-upload">

                    <img id="profilePreview" src="StuvoAssets/profile.png" alt="Profile">

                    <div class="upload-overlay">
                        <i class="fas fa-camera"></i>
                    </div>

                </label>

                <input type="file" id="profileUpload" accept="image/*" hidden>

                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <p class="role">Administrator</p>
                </div>

            </div>

        </div>

        <!-- DASHBOARD -->

        <div class="dashboard">

            <!-- LEFT -->

            <div>

                <div class="welcome-card">

                    <h1>Welcome back, {{ Auth::user()->name }} 👋</h1>

                    <p>
                        Manage students, teachers, courses, and monitor school
                        activities easily.
                    </p>

                    <button class="btn">View Reports</button>

                </div>

                <!-- STATS -->

                <div class="stats-grid">

                    <div class="card">
                        <div class="icon-box red">
                            <i class="fas fa-user-graduate"></i>
                        </div>

                        <div class="card-info">
                            <h2>0{{ $students->count() }}</h2>
                            <p>Students</p>
                            <span>Total students</span>
                        </div>
                    </div>

                    <div class="card">
                        <div class="icon-box green">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>

                        <div class="card-info">
                            <h2>0{{ $teachers->count() }}</h2>
                            <p>Teachers</p>
                            <span>Total teachers</span>
                        </div>
                    </div>

                    <div class="card">
                        <div class="icon-box blue">
                            <i class="fas fa-book"></i>
                        </div>

                        <div class="card-info">
                            <h2>08</h2>
                            <p>Posts / Reviews</p>
                            <span>Total reviews</span>
                        </div>
                    </div>

                    <div class="card">
                        <div class="icon-box cyan">
                            <i class="fas fa-money-bill"></i>
                        </div>

                        <div class="card-info">
                            <h2>10,000</h2>
                            <p>Total expenses</p>
                            <span>Total expenses</span>
                        </div>
                    </div>

                </div>
                <!-- TABLE -->

                <div class="table-card">

                    <h3>Recent Students</h3>

                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>Address</th>
                        </tr>
                        <table>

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
                    </table>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="right-panel">

                <!-- CALENDAR -->

                <div class="calendar-box">

                    <div class="calendar-header">
                        May 2026
                    </div>

                    <div class="calendar">

                        <div class="day-name">S</div>
                        <div class="day-name">M</div>
                        <div class="day-name">T</div>
                        <div class="day-name">W</div>
                        <div class="day-name">T</div>
                        <div class="day-name">F</div>
                        <div class="day-name">S</div>

                        <div></div>
                        <div></div>
                        <div></div>

                        <div>1</div>
                        <div>2</div>
                        <div>3</div>
                        <div>4</div>

                        <div>5</div>
                        <div>6</div>
                        <div>7</div>
                        <div>8</div>
                        <div>9</div>
                        <div>10</div>
                        <div>11</div>

                        <div>12</div>
                        <div>13</div>
                        <div>14</div>
                        <div>15</div>
                        <div>16</div>
                        <div>17</div>

                        <div class="today">18</div>

                        <div>19</div>
                        <div>20</div>
                        <div>21</div>
                        <div>22</div>
                        <div>23</div>
                        <div>24</div>

                        <div>25</div>
                        <div>26</div>
                        <div>27</div>
                        <div>28</div>
                        <div>29</div>
                        <div>30</div>
                        <div>31</div>

                    </div>

                </div>

                <!-- REMINDERS -->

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

        profileUpload.addEventListener("change", function() {

            const file = this.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                };

                reader.readAsDataURL(file);

            }

        });
    </script>

</body>

</html>

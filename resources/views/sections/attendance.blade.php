<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SMSync | Attendance Management</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('StuvoAssets/css/section.css') }}">

</head>

<body>

    <!-- NOTIFICATIONS -->
    <!-- NOTIFICATIONS -->

    <div class="notif-popup">

        @if ($errors->any())

            @foreach ($errors->all() as $error)
                <div class="toast error">
                    <div class="icon">⚠</div>
                    <div class="content">{{ $error }}</div>
                    <span onclick="this.parentElement.remove();">&times;</span>
                </div>
            @endforeach
        @endif

        @if (session('success'))
            <div class="toast success">
                <div class="icon">✓</div>
                <div class="content">{{ session('success') }}</div>
                <span onclick="this.parentElement.remove();">&times;</span>
            </div>
        @endif
    </div>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div>
            <div class="logo">SMSYNC</div>

            <div class="menu">
                <a href="{{ route('dashboard.index') }}">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>

                <a href="{{ route('students.index') }}">
                    <i class="fas fa-user"></i>
                    Students
                </a>

                <a href="{{ route('teacher.index') }}">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Teachers
                </a>

                <a href="{{ route('courses.index') }}">
                    <i class="fas fa-book"></i>
                    Courses
                </a>

                <a class="active" href="{{ route('attendances.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    Attendance
                </a>
            </div>
        </div>

        <div class="help-box">
            <h4>Need Help?</h4>

            <p>Manage attendance records here.</p>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <h3 class="toph3">School Management System</h3>

            <div class="topbar-actions">
                <input type="text" class="search" placeholder="Search...">
                <button class="btn">Export</button>
            </div>
        </div>

        <!-- HEADER -->
        <div class="header-actions">
            <h2>Attendance Records</h2>

            <button class="Addbtn" onclick="showForm()">+ Add Student</button>
        </div>

        <!-- ADD FORM -->

        <form class="modal-form" method="POST" action="{{ route('attendances.store') }}" id="attendanceForm">
            @csrf

            <h3>Record Attendance</h3>

            <input type="text" name="student_name" placeholder="Student Name" required>
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="text" name="course" placeholder="Course" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <input type="text" name="teacher" placeholder="Teacher" required>
            <input type="date" name="date" required>
            <input type="time" name="time_in" required>
            <input type="time" name="time_out">

            <select name="status" required>
                <option value="">Select Status</option>
                <option value="Present">Present</option>
                <option value="Late">Late</option>
                <option value="Absent">Absent</option>
                <option value="Excused">Excused</option>

            </select>

            <input type="submit" id="submit" value="Save">
            <button type="button" class="cancel" onclick="closeAll()">Cancel</button>
        </form>

        <!-- UPDATE FORM -->

        <form class="modal-form" method="POST" id="updateAttendance">
            @csrf
            @method('PUT')

            <h3>Update Attendance</h3>

            <input type="text" id="edit_student_name" name="student_name" placeholder="Student Name" required>
            <input type="text" id="edit_student_id" name="student_id" placeholder="Student ID" required>
            <input type="text" id="edit_course" name="course" placeholder="Course" required>
            <input type="text" id="edit_subject" name="subject" placeholder="Subject" required>
            <input type="text" id="edit_teacher" name="teacher" placeholder="Teacher" required>
            <input type="date" id="edit_date" name="date" required>
            <input type="time" id="edit_time_in" name="time_in" required>
            <input type="time" id="edit_time_out" name="time_out">

            <select id="edit_status" name="status" required>
                <option value="Present">Present</option>
                <option value="Late">Late</option>
                <option value="Absent">Absent</option>
                <option value="Excused">Excused</option>
            </select>

            <input type="submit" id="update" value="Update">
            <button type="button" class="cancel" onclick="closeAll()">Cancel</button>

        </form>

        <!-- TABLE -->

        <table>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Course</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            @foreach ($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->id }}</td>
                    <td>{{ $attendance->student_name }}</td>
                    <td>{{ $attendance->course }}</td>
                    <td>{{ $attendance->subject }}</td>
                    <td>{{ $attendance->date }}</td>
                    <td>{{ $attendance->status }}</td>
                    <td>
                        <div class="actions">

                            <!-- EDIT -->

                            <button class="btn"
                                onclick="editAttendance(
                                    '{{ $attendance->id }}',
                                    '{{ $attendance->student_name }}',
                                    '{{ $attendance->student_id }}',
                                    '{{ $attendance->course }}',
                                    '{{ $attendance->subject }}',
                                    '{{ $attendance->teacher }}',
                                    '{{ $attendance->date }}',
                                    '{{ $attendance->time_in }}',
                                    '{{ $attendance->time_out }}',
                                    '{{ $attendance->status }}'
                                )">Edit</button>

                            <!-- DELETE -->

                            <form method="POST" action="{{ route('attendances.destroy', $attendance->id) }}"
                                onsubmit="return confirm('Delete this attendance?')">
                                @csrf
                                @method('DELETE')
                                <button class="deleteBtn">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="overlay" id="overlay" onclick="closeAll()">

    </div>

    <script>
        function showForm() {
            document.getElementById('attendanceForm').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';

        }

        function editAttendance(
            id,
            student_name,
            student_id,
            course,
            subject,
            teacher,
            date,
            time_in,
            time_out,
            status
        ) {

            document.getElementById('edit_student_name').value = student_name;
            document.getElementById('edit_student_id').value = student_id;
            document.getElementById('edit_course').value = course;
            document.getElementById('edit_subject').value = subject;
            document.getElementById('edit_teacher').value = teacher;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_time_in').value = time_in;
            document.getElementById('edit_time_out').value = time_out;
            document.getElementById('edit_status').value = status;

            const form = document.getElementById('updateAttendance');
            form.action = `/attendances/${id}`;
            form.style.display = 'block';
            document.getElementById('overlay').style.display = 'block';

        }

        function closeAll() {

            document.getElementById('attendanceForm').style.display = 'none';
            document.getElementById('updateAttendance').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';

        }
    </script>

</body>

</html>

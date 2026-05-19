<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMSync | Teacher Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('StuvoAssets/css/section.css') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Changa+One&display=swap');
    </style>
</head>

<body>

    <!-- SIDEBAR -->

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

                <a class="active" href="{{ route('teacher.index') }}">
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

        <div class="help-box">
            <h4>Need Help?</h4>
            <p>
                You can manage teachers, students, and schedules here.
            </p>
        </div>

    </div>

    <!-- MAIN -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <h3 class="toph3">School Management System</h3>

            <div class="topbar-actions">

                <input type="text" class="search" placeholder="Search...">

                <button class="btn">
                    Export
                </button>

            </div>

        </div>

        <!-- HEADER -->

        <div class="header-actions">

            <h2>Teachers</h2>

            <button class="Addbtn" onclick="showForm()">

                + Add Teacher

            </button>

        </div>

        <!-- ADD FORM -->

        <form class="modal-form" method="POST" action="{{ route('teacher.store') }}" id="fteach">

            @csrf

            <h3>Add Teacher</h3>

            <input type="text" name="name" placeholder="Name" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="text" name="department" placeholder="Department" required>

            <input type="text" name="phone_number" placeholder="Phone Number" required>

            <input type="submit" id="submit" value="Save">

            <button type="button" class="cancel" onclick="closeAll()">

                Cancel

            </button>

        </form>

        <!-- UPDATE FORM -->

        <form class="modal-form" method="POST" id="updateTeach">

            @csrf
            @method('PUT')

            <h3>Update Teacher</h3>

            <input type="text" id="edit_name" name="name" placeholder="Name">

            <input type="email" id="edit_email" name="email" placeholder="Email">

            <input type="text" id="edit_department" name="department" placeholder="Department">

            <input type="text" id="edit_phone_number" name="phone_number" placeholder="Phone Number">

            <input type="submit" id="update" value="Update">

            <button type="button" class="cancel" onclick="closeAll()">

                Cancel

            </button>

        </form>

        <!-- TABLE -->

        <table>

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Phone Number</th>
                <th>Actions</th>

            </tr>

            @foreach ($teachers as $teacher)
                <tr>

                    <td>{{ $teacher->id }}</td>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->department }}</td>
                    <td>{{ $teacher->phone_number }}</td>

                    <td>

                        <div class="actions">

                            <button class="btn"
                                onclick="editTeacher(
                                    '{{ $teacher->id }}',
                                    '{{ $teacher->name }}',
                                    '{{ $teacher->email }}',
                                    '{{ $teacher->department }}',
                                    '{{ $teacher->phone_number }}'
                                )">

                                Edit

                            </button>

                            <form method="POST" action="{{ route('teacher.destroy', $teacher->id) }}"
                                onsubmit="return confirm('Delete this teacher?')">

                                @csrf
                                @method('DELETE')

                                <button class="deleteBtn">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            @endforeach

        </table>

    </div>

    <!-- OVERLAY -->

    <div class="overlay" id="overlay" onclick="closeAll()">

    </div>

    <!-- SCRIPT -->

    <script>
        function showForm() {

            document.getElementById('fteach').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';

        }

        function editTeacher(id, name, email, department, phone_number) {

            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_department').value = department;
            document.getElementById('edit_phone_number').value = phone_number;

            const form = document.getElementById('updateTeach');

            form.action = `/teachers/${id}`;
            form.style.display = 'block';

            document.getElementById('overlay').style.display = 'block';

        }

        function closeAll() {

            document.getElementById('fteach').style.display = 'none';
            document.getElementById('updateTeach').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';

        }

        setTimeout(() => {
            const notifications = document.querySelector('.notification-container');
            if (notifications) {
                notifications.style.transition = "0.5s ease";
                notifications.style.opacity = "0";
                notifications.style.transform = "translate(-50%, -20px)";

                setTimeout(() => {
                    notifications.remove();
                }, 500);
            }
        }, 4000);
    </script>

</body>

</html>

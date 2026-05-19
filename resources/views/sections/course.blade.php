<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMSync | Course Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('StuvoAssets/css/section.css') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Changa+One&display=swap');
    </style>
</head>

<body>

    <!-- NOTIFICATIONS -->
    <div class="notif-popup">

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="toast error">
                    <div class="icon">⚠</div>
                    <div class="content">
                        {{ $error }}
                    </div>

                    <span onclick="this.parentElement.remove();">&times;</span>
                </div>
            @endforeach
        @endif

        @if (session('success'))
            <div class="toast success">
                <div class="icon">✓</div>
                <div class="content">
                    {{ session('success') }}
                </div>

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

                <a class="active" href="{{ route('courses.index') }}">
                    <i class="fas fa-book"></i>
                    Courses
                </a>

                <a href="{{ route('attendances.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    Attendances
                </a>
            </div>
        </div>

        <div class="help-box">
            <h4>Need Help?</h4>
            <p>You can manage teachers, students, and courses here.</p>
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

            <h2>Courses</h2>

            <button class="Addbtn" onclick="showForm()">+ Add Course</button>
        </div>

        <!-- ADD FORM -->
        <form class="modal-form" method="POST" action="{{ route('courses.store') }}" id="fcourse">
            @csrf

            <h3>Add Course</h3>

            <input type="text" name="course_name" placeholder="Course Name" required>
            <input type="text" name="course_code" placeholder="Course Code" required>

            <textarea class="description" name="description" placeholder="Description"></textarea>

            <input type="number" name="units" placeholder="Units" required>
            <input type="text" name="teacher" placeholder="Teacher">
            <input type="submit" id="submit" value="Save">

            <button type="button" class="cancel" onclick="closeAll()">Cancel</button>
        </form>

        <!-- UPDATE FORM -->
        <form class="modal-form" method="POST" id="updateCourse">
            @csrf
            @method('PUT')

            <h3>Update Course</h3>

            <input type="text" id="edit_course_name" name="course_name" placeholder="Course Name">
            <input type="text" id="edit_course_code" name="course_code" placeholder="Course Code">

            <textarea id="edit_description" name="description" placeholder="Description"></textarea>

            <input type="number" id="edit_units" name="units" placeholder="Units">
            <input type="text" id="edit_teacher" name="teacher" placeholder="Teacher">
            <input type="submit" id="update" value="Update">

            <button type="button" class="cancel" onclick="closeAll()">Cancel</button>
        </form>

        <!-- TABLE -->
        <table>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Course Code</th>
                <th>Description</th>
                <th>Units</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>

            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->course_name }}</td>
                    <td>{{ $course->course_code }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->units }}</td>
                    <td>{{ $course->teacher }}</td>

                    <td>
                        <div class="actions">
                            <button class="btn"
                                onclick="editCourse(
                                    '{{ $course->id }}',
                                    '{{ $course->course_name }}',
                                    '{{ $course->course_code }}',
                                    '{{ $course->description }}',
                                    '{{ $course->units }}',
                                    '{{ $course->teacher }}'
                                )">Edit</button>

                            <form method="POST" action="{{ route('courses.destroy', $course->id) }}"
                                onsubmit="return confirm('Delete this course?')">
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

    <!-- OVERLAY -->
    <div class="overlay" id="overlay" onclick="closeAll()"></div>

    <!-- SCRIPT -->
    <script>
        function showForm() {
            document.getElementById('fcourse').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
        }

        function editCourse(
            id,
            course_name,
            course_code,
            description,
            units,
            teacher
        ) {
            document.getElementById('edit_course_name').value = course_name;
            document.getElementById('edit_course_code').value = course_code;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_units').value = units;
            document.getElementById('edit_teacher').value = teacher;

            const form = document.getElementById('updateCourse');
            form.action = `/courses/${id}`;
            form.style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
        }

        function closeAll() {
            document.getElementById('fcourse').style.display = 'none';
            document.getElementById('updateCourse').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }

        setTimeout(() => {
            const notifications = document.querySelector('.notif-popup');
            if (notifications) {
                notifications.style.transition = "0.5s ease";
                notifications.style.opacity = "0";
                notifications.style.transform = "translateY(-20px)";
                setTimeout(() => {
                    notifications.remove();
                }, 500);
            }
        }, 4000);
    </script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUVO | Student Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('StuvoAssets/css/section.css') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Changa+One&display=swap');
    </style>
</head>

<body>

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
                    <i class="fas fa-home"></i> Dashboard
                </a>

                <a class="active" href="{{ route('students.index') }}">
                    <i class="fas fa-user-graduate"></i> Students
                </a>

                <a href="{{ route('teacher.index') }}">
                    <i class="fas fa-chalkboard-teacher"></i> Teachers
                </a>

                {{-- 
                <a href="{{ route('courses.index') }}">
                    <i class="fas fa-book"></i> Courses
                </a>

                <a href="{{ route('enrollment.index') }}">
                    <i class="fas fa-user-plus"></i> Enrollment
                </a>

                <a href="{{ route('payment.index') }}">
                    <i class="fas fa-wallet"></i> Payment
                </a>
                --}}
            </div>
        </div>

        <div class="help-box">
            <h4>Need Help?</h4>
            <p>You can manage students, teachers, and schedules here.</p>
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

        <!-- STUDENTS -->
        <div id="students" class="page-section">

            <div class="header-actions">
                <h2>Students</h2>

                <button class="Addbtn" onclick="showForm()">
                    + Add Student
                </button>
            </div>

            <!-- ADD FORM -->
            <form class="modal-form" method="POST" action="{{ route('student.store') }}" id="fstud">

                @csrf

                <h3>Add Student</h3>

                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="number" name="age" placeholder="Age" required>
                <input type="text" name="address" placeholder="Address" required>

                <input type="submit" value="Save" id="submit">

                <input type="button" value="Cancel" class="cancel" onclick="hideForm()">

            </form>

            <!-- UPDATE FORM -->
            <form class="modal-form" method="POST" id="updateStud">

                @csrf
                @method('PUT')

                <h3>Update Student</h3>

                <input type="text" id="edit_name" name="name">
                <input type="email" id="edit_email" name="email">
                <input type="number" id="edit_age" name="age">
                <input type="text" id="edit_address" name="address">

                <input type="submit" value="Update" id="update">

                <input type="button" value="Cancel" class="cancel" onclick="hideForm()">

            </form>

            <!-- TABLE -->
            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>

                @foreach ($students as $student)
                    <tr>

                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td>{{ $student->address }}</td>

                        <td>
                            <div class="actions">

                                <button class="btn"
                                    onclick="editStudent(
                                        '{{ $student->id }}',
                                        '{{ $student->name }}',
                                        '{{ $student->email }}',
                                        '{{ $student->age }}',
                                        '{{ $student->address }}'
                                    )">

                                    Edit

                                </button>

                                <form method="POST" action="{{ route('student.destroy', $student->id) }}"
                                    onsubmit="return confirm('Delete this student?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="deleteBtn">
                                        Delete
                                    </button>

                                </form>

                        </td>

                    </tr>
                @endforeach

            </table>

        </div>

    </div>

    <!-- OVERLAY -->
    <div class="overlay" id="overlay" onclick="hideForm()">
    </div>

    <!-- SCRIPT -->
    <script>
        const addForm = document.getElementById('fstud');
        const updateForm = document.getElementById('updateStud');
        const overlay = document.getElementById('overlay');

        function showForm() {
            addForm.style.display = 'block';
            overlay.style.display = 'block';
        }

        function hideForm() {
            addForm.style.display = 'none';
            updateForm.style.display = 'none';
            overlay.style.display = 'none';
        }

        function editStudent(id, name, email, age, address) {

            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_age').value = age;
            document.getElementById('edit_address').value = address;

            updateForm.action = `/students/${id}`;
            updateForm.style.display = 'block';

            overlay.style.display = 'block';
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

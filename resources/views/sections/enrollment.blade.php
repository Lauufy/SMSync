<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SMSync | Enrollment Management</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('StuvoAssets/css/enrollment.css') }}">

</head>

<body>

    <div class="notif-popup">

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="toast error">
                    <div class="icon">⚠</div>
                    <div class="content">{{ $error }}</div>
                    <span onclick="this.parentElement.remove()">&times;</span>
                </div>
            @endforeach
        @endif

        @if (session('success'))
            <div class="toast success">
                <div class="icon">✓</div>
                <div class="content">{{ session('success') }}</div>
                <span onclick="this.parentElement.remove()">&times;</span>
            </div>
        @endif

    </div>

    <div class="sidebar">

        <div>

            <div class="logo">SMSYNC</div>

            <div class="menu">

                <a href="{{ route('dashboard.index') }}"><i class="fas fa-home"></i> Dashboard</a>
                <a href="{{ route('students.index') }}"><i class="fas fa-user"></i> Students</a>
                <a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
                <a href="{{ route('courses.index') }}"><i class="fas fa-book"></i> Courses</a>
                <a href="{{ route('attendances.index') }}"><i class="fas fa-calendar-check"></i> Attendances</a>
                <a class="active" href="{{ route('enrollments.index') }}"><i class="fas fa-user-graduate"></i>
                    Enrollments</a>

            </div>

        </div>

        <div class="help-box">
            <h4>Need Help?</h4>
            <p>Manage enrollment and payment records.</p>
        </div>

    </div>

    <div class="main">

        <div class="topbar">

            <h3 class="toph3">School Management System</h3>

            <div class="topbar-actions">
                <input type="text" class="search" placeholder="Search...">
                <button class="btn">Export</button>
            </div>

        </div>

        <div class="header-actions">

            <h2>Enrollment Records</h2>

            <button class="Addbtn" onclick="showForm()">+ Add Enrollment</button>

        </div>

        <!-- ADD FORM -->
        <form class="modal-form" method="POST" enctype="multipart/form-data" action="{{ route('enrollments.store') }}"
            id="enrollmentForm">
            @csrf

            <h3>Add Enrollment</h3>

            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="middle_name" placeholder="Middle Name">
            <input type="text" name="last_name" placeholder="Last Name" required>

            <select name="course" required>
                <option value="">Select Course</option>
                <option value="BSIT">BSIT</option>
                <option value="BSCS">BSCS</option>
                <option value="BSBA">BSBA</option>
                <option value="BSED">BSED</option>
            </select>

            <select name="year_level" required>
                <option value="">Select Year Level</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>

            <select name="school_year" required>
                <option value="">Select School Year</option>
                <option value="2025-2026">2025-2026</option>
                <option value="2026-2027">2026-2027</option>
                <option value="2027-2028">2027-2028</option>
            </select>

            <select name="semester" required>
                <option value="">Select Semester</option>
                <option value="1st Semester">1st Semester</option>
                <option value="2nd Semester">2nd Semester</option>
                <option value="Summer">Summer</option>
            </select>

            <input type="number" name="tuition_fee" placeholder="Tuition Fee" required>
            <input type="number" name="payment" placeholder="Payment Amount" required>
            <input type="file" name="payment_proof" accept="image/*">

            <input type="submit" id="submit" value="Save Enrollment">
            <button type="button" class="cancel" onclick="closeAll()">Cancel</button>

        </form>

        <!-- UPDATE FORM -->
        <form class="modal-form" method="POST" enctype="multipart/form-data" id="updateEnrollment">
            @csrf
            @method('PUT')

            <h3>Update Enrollment</h3>

            <input type="text" id="edit_student_id" name="student_id" required>
            <input type="text" id="edit_first_name" name="first_name" required>
            <input type="text" id="edit_middle_name" name="middle_name">
            <input type="text" id="edit_last_name" name="last_name" required>

            <select id="edit_course" name="course" required>
                <option value="BSIT">BSIT</option>
                <option value="BSCS">BSCS</option>
                <option value="BSBA">BSBA</option>
                <option value="BSED">BSED</option>
            </select>

            <select id="edit_year_level" name="year_level" required>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>

            <select id="edit_school_year" name="school_year" required>
                <option value="2025-2026">2025-2026</option>
                <option value="2026-2027">2026-2027</option>
                <option value="2027-2028">2027-2028</option>
            </select>

            <select id="edit_semester" name="semester" required>
                <option value="1st Semester">1st Semester</option>
                <option value="2nd Semester">2nd Semester</option>
                <option value="Summer">Summer</option>
            </select>

            <input type="number" id="edit_tuition_fee" name="tuition_fee" required>
            <input type="number" id="edit_payment" name="payment" required>
            <input type="file" name="payment_proof" accept="image/*">

            <input type="submit" id="update" value="Update Enrollment">
            <button type="button" class="cancel" onclick="closeAll()">Cancel</button>

        </form>

        <table>

            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Year</th>
                <th>Semester</th>
                <th>Fee</th>
                <th>Payment</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Proof</th>
                <th>Actions</th>
            </tr>

            @foreach ($enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->id }}</td>
                    <td>{{ $enrollment->student_id }}</td>
                    <td>{{ $enrollment->first_name }} {{ $enrollment->last_name }}</td>
                    <td>{{ $enrollment->course }}</td>
                    <td>{{ $enrollment->year_level }}</td>
                    <td>{{ $enrollment->semester }}</td>
                    <td>₱{{ $enrollment->tuition_fee }}</td>
                    <td>₱{{ $enrollment->payment }}</td>
                    <td>₱{{ $enrollment->balance }}</td>

                    <td>
                        @if ($enrollment->status == 'Enrolled')
                            <span class="enrolled">Enrolled</span>
                        @else
                            <span class="pending">Pending</span>
                        @endif
                    </td>

                    <td>
                        @if ($enrollment->payment_proof)
                            <a href="{{ asset('storage/' . $enrollment->payment_proof) }}" target="_blank"
                                class="viewBtn">View</a>
                        @else
                            No File
                        @endif
                    </td>

                    <td>
                        <div class="actions">

                            <button class="btn"
                                onclick="editEnrollment('{{ $enrollment->id }}','{{ $enrollment->student_id }}','{{ $enrollment->first_name }}','{{ $enrollment->middle_name }}','{{ $enrollment->last_name }}','{{ $enrollment->course }}','{{ $enrollment->year_level }}','{{ $enrollment->school_year }}','{{ $enrollment->semester }}','{{ $enrollment->tuition_fee }}','{{ $enrollment->payment }}')">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('enrollments.destroy', $enrollment->id) }}"
                                onsubmit="return confirm('Delete enrollment?')">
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

    <div class="overlay" id="overlay" onclick="closeAll()"></div>

    <script>
        function showForm() {
            document.getElementById('enrollmentForm').style.display = 'grid';
            document.getElementById('overlay').style.display = 'block';
        }

        function editEnrollment(id, student_id, first_name, middle_name, last_name, course, year_level, school_year,
            semester, tuition_fee, payment) {

            document.getElementById('edit_student_id').value = student_id;
            document.getElementById('edit_first_name').value = first_name;
            document.getElementById('edit_middle_name').value = middle_name;
            document.getElementById('edit_last_name').value = last_name;
            document.getElementById('edit_course').value = course;
            document.getElementById('edit_year_level').value = year_level;
            document.getElementById('edit_school_year').value = school_year;
            document.getElementById('edit_semester').value = semester;
            document.getElementById('edit_tuition_fee').value = tuition_fee;
            document.getElementById('edit_payment').value = payment;

            const form = document.getElementById('updateEnrollment');
            form.action = `{{ url('enrollments') }}/${id}`;
            form.style.display = 'grid';
            document.getElementById('overlay').style.display = 'block';
        }

        function closeAll() {
            document.getElementById('enrollmentForm').style.display = 'none';
            document.getElementById('updateEnrollment').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }
    </script>

</body>

</html>

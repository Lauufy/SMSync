<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;

class StudentController extends Controller
{
    // SHOW STUDENTS PAGE
    public function index()
    {
        $students = Student::all();

        return view('sections.student', compact('students'));
    }

    public function dashboard()
    {
        $students = Student::all();
        $teachers = Teacher::all();

        return view('index', compact('students', 'teachers'));
    }

    // STORE STUDENT
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:student,email',
            'age' => 'required|integer|min:1',
            'address' => 'required|string',
        ]);

        Student::create($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student successfully added!');
    }

    // UPDATE STUDENT
    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:student,email,' . $student->id,
            'age' => 'required|integer|min:1',
            'address' => 'required|string',
        ]);

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student successfully updated!');
    }

    // DELETE STUDENT
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student successfully deleted!');
    }
}
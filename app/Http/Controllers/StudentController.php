<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get();

        return view('sections.student', compact('students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:1',
            'address' => 'required|string',
        ]);

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student successfully added!');
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'age' => 'required|integer|min:1',
            'address' => 'required|string',
        ]);

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student successfully updated!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student successfully deleted!');
    }
}
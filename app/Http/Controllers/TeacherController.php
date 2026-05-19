<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();

        return view('sections.teacher', compact('teachers'));
    }
    

    public function create()
    {
        return view('teacher.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'department' => 'required|string|max:255',
            'phone_number' => 'required'
        ]);

        Teacher::create([
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()
            ->route('teacher.index')
            ->with('success', 'Teacher successfully added!');
    }

    public function edit(Teacher $teacher)
    {
        return view('teacher.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'department' => 'required|string|max:255',
            'phone_number' => 'required'
        ]);

        $teacher->update([
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()
            ->route('teacher.index')
            ->with('success', 'Teacher successfully updated!');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()
            ->route('teacher.index')
            ->with('success', 'Teacher successfully deleted!');
    }
}
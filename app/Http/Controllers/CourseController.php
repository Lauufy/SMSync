<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('sections.course', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_name' => 'required',
            'course_code' => 'required|unique:courses,course_code',
            'description' => 'nullable',
            'units' => 'required|integer',
            'teacher' => 'nullable',
        ]);

        Course::create([
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'description' => $request->description,
            'units' => $request->units,
            'teacher' => $request->teacher,
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course added successfully');
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'course_name' => 'required',
            'course_code' => 'required|unique:courses,course_code,' . $course->id,
            'description' => 'nullable',
            'units' => 'required|integer',
            'teacher' => 'nullable',
        ]);

        $course->update([
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'description' => $request->description,
            'units' => $request->units,
            'teacher' => $request->teacher,
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully');
    }
}
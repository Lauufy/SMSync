<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::all();
        return view('sections.attendance', compact('attendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required',
            'student_id' => 'required',
            'course' => 'required',
            'subject' => 'required',
            'teacher' => 'required',
            'date' => 'required',
            'time_in' => 'required',
            'status' => 'required',
        ]);

        Attendance::create([
            'student_name' => $request->student_name,
            'student_id' => $request->student_id,
            'course' => $request->course,
            'subject' => $request->subject,
            'teacher' => $request->teacher,
            'date' => $request->date,
            'time_in' => $request->time_in,
            'time_out' => $request->time_out,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance recorded successfully');
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'student_name' => 'required',
            'student_id' => 'required',
            'course' => 'required',
            'subject' => 'required',
            'teacher' => 'required',
            'date' => 'required',
            'time_in' => 'required',
            'status' => 'required',
        ]);

        $attendance->update([
            'student_name' => $request->student_name,
            'student_id' => $request->student_id,
            'course' => $request->course,
            'subject' => $request->subject,
            'teacher' => $request->teacher,
            'date' => $request->date,
            'time_in' => $request->time_in,
            'time_out' => $request->time_out,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance updated successfully');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance deleted successfully');
    }
}
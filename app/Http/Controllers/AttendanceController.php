<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = Attendance::all();

        return view('sections.attendance', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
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

        return redirect()->back()
            ->with('success', 'Attendance Recorded Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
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

        return redirect()->back()
            ->with('success', 'Attendance Updated Successfully');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->back()
            ->with('success', 'Attendance Deleted Successfully');
    }
}
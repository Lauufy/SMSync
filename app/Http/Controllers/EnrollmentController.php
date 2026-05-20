<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::latest()->get();
        return view('sections.enrollment', compact('enrollments'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'student_id' => 'required|unique:enrollments,student_id',
                'first_name' => 'required',
                'last_name' => 'required',
                'course' => 'required',
                'year_level' => 'required',
                'school_year' => 'required',
                'semester' => 'required',
                'tuition_fee' => 'required|numeric',
                'payment' => 'required|numeric',
                'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $paymentProof = null;

            if ($request->hasFile('payment_proof')) {
                $paymentProof = $request->file('payment_proof')
                    ->store('payment_proofs', 'public');
            }

            $balance = $request->tuition_fee - $request->payment;

            $status = $balance <= 0 ? 'Enrolled' : 'Pending';

            Enrollment::create([
                'student_id' => $request->student_id,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'course' => $request->course,
                'year_level' => $request->year_level,
                'school_year' => $request->school_year,
                'semester' => $request->semester,
                'tuition_fee' => $request->tuition_fee,
                'payment' => $request->payment,
                'balance' => $balance,
                'payment_proof' => $paymentProof,
                'status' => $status,
            ]);

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Enrollment added successfully.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to save enrollment.']);
        }
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        try {

            $request->validate([
                'student_id' => 'required|unique:enrollments,student_id,' . $enrollment->id,
                'first_name' => 'required',
                'last_name' => 'required',
                'course' => 'required',
                'year_level' => 'required',
                'school_year' => 'required',
                'semester' => 'required',
                'tuition_fee' => 'required|numeric',
                'payment' => 'required|numeric',
                'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $paymentProof = $enrollment->payment_proof;

            if ($request->hasFile('payment_proof')) {

                if ($enrollment->payment_proof) {
                    Storage::disk('public')->delete($enrollment->payment_proof);
                }

                $paymentProof = $request->file('payment_proof')
                    ->store('payment_proofs', 'public');
            }

            $balance = $request->tuition_fee - $request->payment;

            $status = $balance <= 0 ? 'Enrolled' : 'Pending';

            $enrollment->update([
                'student_id' => $request->student_id,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'course' => $request->course,
                'year_level' => $request->year_level,
                'school_year' => $request->school_year,
                'semester' => $request->semester,
                'tuition_fee' => $request->tuition_fee,
                'payment' => $request->payment,
                'balance' => $balance,
                'payment_proof' => $paymentProof,
                'status' => $status,
            ]);

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Enrollment updated successfully.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to update enrollment.']);
        }
    }

    public function destroy(Enrollment $enrollment)
    {
        try {

            if ($enrollment->payment_proof) {
                Storage::disk('public')->delete($enrollment->payment_proof);
            }

            $enrollment->delete();

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Enrollment deleted successfully.');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Failed to delete enrollment.']);
        }
    }
}

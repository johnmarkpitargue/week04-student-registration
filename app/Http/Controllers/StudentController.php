<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'student_id' => 'required|numeric|unique:students,student_id',
                'first_name' => 'required|string|max:100',
                'middle_name' => 'nullable|string|max:100',
                'last_name' => 'required|string|max:100',
                'email' => 'required|email|unique:students,email',
                'mobile_number' => 'required|numeric',
                'date_of_birth' => 'required|date',
                'gender' => 'required',
                'program' => 'required',
                'year_level' => 'required',
                'address' => 'required|string',
                'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'student_id.required' => 'Student ID is required.',
                'student_id.numeric' => 'Student ID must contain numbers only.',
                'student_id.unique' => 'This Student ID is already registered.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address is already registered.',
                'mobile_number.numeric' => 'Mobile number must contain numbers only.',
            ]
        );

        $path = $request->file('profile_picture')
            ->store('profile_pictures', 'public');

        $validated['profile_picture'] = $path;

        $student = Student::create($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student registered successfully!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }
}
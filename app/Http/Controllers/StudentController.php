<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'gender' => 'nullable|in:Female,Male',
            'dob' => 'nullable|date',
            'course' => 'nullable|in:Computer Science,Information Technology,Business Management,Accounting,Engineering',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hobbies' => 'nullable|array',
            'hobbies.*' => 'in:Reading,Sports,Music,Art',
            'is_active' => 'nullable|boolean',
        ]);

        // $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request->file('profile_picture')->store('students', 'public');
        }

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'gender' => 'nullable|in:Female,Male,Other,Prefer not to say',
            'dob' => 'nullable|date|before_or_equal:today',
            'course' => 'nullable|in:Computer Science,Information Technology,Business Management,Accounting,Engineering',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hobbies' => 'nullable|array',
            'hobbies.*' => 'in:Reading,Sports,Music,Art',
            'is_active' => 'nullable|boolean',
        ]);

        // $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('profile_picture')) {
            if ($student->profile_picture) {
                Storage::disk('public')->delete($student->profile_picture);
            }

            $validated['profile_picture'] = $request->file('profile_picture')->store('students', 'public');
        }

        $student->update($validated);

        return redirect('/')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        if ($student->profile_picture) {
            Storage::disk('public')->delete($student->profile_picture);
        }

        $student->delete();

        return redirect('/')->with('success', 'Student deleted successfully.');
    }
}

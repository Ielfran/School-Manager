<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
     public function create()
    {
        return view('entries.addStudent');
    }

    // Store the student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_number' => 'required|unique:students,student_number',
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        Student::create($validated);

        return redirect()->route('entries.addStudent')->with('success', 'Student added successfully!');
    }
    //  public function index()
    // {
    //     $students = Student::all(); // fetch all
    //     return view('information.seeStudent', compact('students'));
    // }
    public function index(Request $request)
    {
        $query = $request->input('search');
    
        $students = Student::when($query, function ($q, $query) {
            return $q->where('student_number', 'like', "%{$query}%");
        })->get();
    
        return view('information.seeStudent', compact('students', 'query'));
    }


    // Show single student details
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('information.showStudent', compact('student'));
    }
}

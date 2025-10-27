<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function create() {
        $users = User::all(); // For user dropdown
        return view('entries.addTeacher', compact('users'));
    }

    public function store(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'employee_number' => 'required|unique:teachers',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        Teacher::create($request->all());

        return redirect()->route('entries.addTeacher')->with('success', 'Teacher added successfully!');
    }
    // public function index()
    // {
    //     $teachers = Teacher::with('user')->get(); // eager load user
    //     return view('information.seeTeacher', compact('teachers'));
    // }

    public function index()
    {
        $query = Teacher::query();

        if ($search = request('search')) {
            $query->where('employee_number', 'like', "%{$search}%");
        }

        $teachers = $query->get();

        return view('information.seeTeacher', compact('teachers'));
    }

    // Show single teacher details
    public function show($id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);
        return view('information.showTeacher', compact('teacher'));
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function create()
    {
        $teachers = Teacher::all(); // To populate the teacher dropdown
        return view('entries.addClassroom', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        Classroom::create($request->only('name', 'teacher_id'));

        return redirect()->route('entries.addClassroom')->with('success', 'Classroom added successfully!');
    }
    public function index(Request $request)
    {
        $query = Classroom::with('teacher');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $classrooms = $query->get();

        return view('information.seeClassroom', compact('classrooms'));
    }

    // Show single classroom details
    public function show($id)
    {
        $classroom = Classroom::with('teacher')->findOrFail($id);
        return view('information.showClassroom', compact('classroom'));
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\classes;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    // Show form to create exam
    public function create()
    {
        $classes = classes::all(); // fetch classes for dropdown
        return view('entries.addExam', compact('classes'));
    }

    // Store exam
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'exam_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
        ]);

        Exam::create($request->all());

        return redirect()->route('entries.addExam')->with('success', 'Exam added successfully!');
    }

    // List exams
    public function index(Request $request)
    {
        $query = Exam::with('classroom'); // use renamed relationship

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $exams = $query->get();

        return view('information.seeExam', compact('exams'));
    }

    // Show single exam details
    public function show($id)
    {
        $exam = Exam::with('classroom')->findOrFail($id); // use same relationship
        return view('information.showExam', compact('exam'));
    }
}

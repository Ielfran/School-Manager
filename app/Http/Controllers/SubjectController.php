<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function create()
    {
        return view('entries.addSubject');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code',
        ]);

        Subject::create($request->only('name', 'code'));

        return redirect()->route('entries.addSubject')->with('success', 'Subject added successfully!');
    }
    public function index(Request $request)
    {
        $query = Subject::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $subjects = $query->get();

        return view('information.seeSubject', compact('subjects'));
    }

    // Show single subject details
    public function show($id)
    {
        $subject = Subject::findOrFail($id);
        return view('information.showSubject', compact('subject'));
    }
}

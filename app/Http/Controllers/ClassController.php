<?php
namespace App\Http\Controllers;

use App\Models\classes;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function create()
    {
        return view('entries.addClass');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|string|max:255',
            'section' => 'nullable|string|max:50',
        ]);

        classes::create($request->only('class_id', 'section'));

        return redirect()->route('entries.addClass')->with('success', 'Class added successfully!');
    }
    public function index(Request $request)
    {
        $query = classes::query();

        if ($search = $request->input('search')) {
            $query->where('class_id', 'like', "%{$search}%")
                  ->orWhere('section', 'like', "%{$search}%");
        }

        $classes = $query->get();

        return view('information.seeClass', compact('classes'));
    }

    // Show single class details
    public function show($id)
    {
        $class = classes::findOrFail($id);
        return view('information.showClass', compact('class'));
    }
}

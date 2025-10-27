<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function create()
    {
        return view('entries.addBooks');
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'available' => 'nullable|boolean',
        ]);

        Book::create([
            'book_title' => $request->book_title,
            'author' => $request->author,
            'available' => $request->has('available') ? $request->available : true,
        ]);

        return redirect()->route('entries.addBooks')->with('success', 'Book added successfully!');
    }
    public function index(Request $request)
    {
        $query = Book::query();

        if ($search = $request->input('search')) {
            $query->where('book_title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        $books = $query->get();

        return view('information.seeBooks', compact('books'));
    }

    // Show single book details
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('information.showBooks', compact('book'));
    }
}

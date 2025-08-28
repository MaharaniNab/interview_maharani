<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the books.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search', '');

        $books = Book::with(['category', 'author'])
            ->when($search, function($query, $search) {
                $query->where('book_name', 'like', "%{$search}%") // pakai book_name
                      ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->appends(['per_page' => $perPage, 'search' => $search]);

        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('name')->get();

        return view('master.books.index', compact('books', 'categories', 'authors', 'perPage', 'search'));
    }

    /**
     * Store a newly created book.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_name' => 'required|string|max:255', // ganti name -> book_name
            'isbn' => 'required|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        Book::create([
            'book_name' => $request->book_name, // ganti name -> book_name
            'isbn' => $request->isbn,
            'category_id' => $request->category_id,
            'author_id' => $request->author_id,
            'status' => 'enable',
        ]);

        return redirect()->back()->with('success', 'Book created successfully!');
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('name')->get();
        return view('master.books.edit', compact('book', 'categories', 'authors'));
    }

    /**
     * Update the specified book.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'book_name' => 'required|string|max:255', // ganti name -> book_name
            'isbn' => 'required|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book->update([
            'book_name' => $request->book_name, // ganti name -> book_name
            'isbn' => $request->isbn,
            'category_id' => $request->category_id,
            'author_id' => $request->author_id,
        ]);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified book.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->back()->with('success', 'Book deleted successfully!');
    }

    /**
     * Toggle book status enable/disable.
     */
    public function toggleStatus(Book $book)
    {
        $book->status = $book->status === 'enable' ? 'disable' : 'enable';
        $book->save();

        return redirect()->back()->with('success', 'Book status updated successfully!');
    }
}

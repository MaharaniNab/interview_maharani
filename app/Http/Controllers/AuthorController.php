<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10); // default 10
        $search  = $request->input('search');

        $query = Author::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $authors = $query->paginate($perPage)->withQueryString();

        return view('master.authors.index', compact('authors', 'perPage', 'search'));
    }

    public function create()
    {
        return view('master.authors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'address'       => 'nullable|string',
        ]);

        Author::create([
            'name'          => $request->name,
            'date_of_birth' => $request->date_of_birth,
            'address'       => $request->address,
        ]);

        return redirect()->route('authors.index')->with('success', 'Author has been added successfully!');
    }

    public function edit(Author $author)
    {
        return view('master.authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'address'       => 'nullable|string',
        ]);

        $author->update([
            'name'          => $request->name,
            'date_of_birth' => $request->date_of_birth,
            'address'       => $request->address,
        ]);

        return redirect()->route('authors.index')->with('success', 'Author has been updated successfully!');
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('authors.index')->with('success', 'Author has been deleted successfully!');
    }
}

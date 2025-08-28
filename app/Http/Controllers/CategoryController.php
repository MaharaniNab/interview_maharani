<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10); // default 10
        $search  = $request->input('search');

        $query = Category::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // paginate otomatis bawa query string (Laravel >=8.x)
        $categories = $query->paginate($perPage)->withQueryString();

        return view('master.categories.index', compact('categories', 'perPage', 'search'));
    }

    public function create()
    {
        return view('master.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => 'enable', // default enable saat tambah baru
        ]);

        return redirect()->route('categories.index')->with('success', 'Category has been added successfully!');
    }

    public function edit(Category $category)
    {
        return view('master.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category has been updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category has been deleted successfully!');
    }

    public function toggleStatus(Category $category)
    {
        $category->status = $category->status === 'enable' ? 'disable' : 'enable';
        $category->save();

        return redirect()->back()->with('success', 'Category status updated successfully!');
    }

}

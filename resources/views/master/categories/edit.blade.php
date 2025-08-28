@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="max-w-3xl mx-auto mt-6 bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Edit Category</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Category Name --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Category Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" value="{{ $category->name }}" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded" rows="3">{{ $category->description }}</textarea>
        </div>

        {{-- Cancel & Save --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('categories.index') }}" 
               class="flex items-center px-4 py-2 rounded text-white bg-red-600 hover:bg-red-700 transition">
               <i class="ti ti-x mr-2 text-lg"></i> Cancel
            </a>
            <button type="submit" 
               class="flex items-center px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
               <i class="ti ti-device-floppy mr-2 text-lg"></i> Save
            </button>
        </div>
    </form>
</div>
@endsection

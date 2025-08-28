@extends('layouts.app')

@section('title', 'Edit Author')

@section('content')
<div class="max-w-3xl mx-auto mt-6 bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Edit Author</h2>

    <form action="{{ route('authors.update', $author->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" value="{{ $author->name }}" required>
        </div>

        {{-- Date of Birth --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Date of Birth</label>
            <input type="date" name="date_of_birth" class="w-full border px-3 py-2 rounded" value="{{ $author->date_of_birth }}" required>
        </div>

        {{-- Age --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Age</label>
            <input type="number" name="age" class="w-full border px-3 py-2 rounded" value="{{ $author->age }}" required>
        </div>

        {{-- Address --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Address</label>
            <textarea name="address" class="w-full border px-3 py-2 rounded">{{ $author->address }}</textarea>
        </div>

        {{-- Cancel & Save --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('authors.index') }}" 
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

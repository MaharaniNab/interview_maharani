@props([
    'id',
    'title' => 'Edit Book',
    'book',
    'authors',
    'size' => 'md'
])

<div id="{{ $id }}" tabindex="-1" aria-hidden="true"
     class="hidden fixed inset-0 z-50 flex items-center justify-center modal-backdrop-custom">
<div class="bg-white rounded-lg border-2 border-gray-200 shadow-xl w-full max-w-xl mx-4 sm:mx-6 lg:mx-12 my-8">
    
    <!-- Header -->
    <div class="flex justify-between items-center border-b px-6 py-3">
      <h3 class="text-lg font-semibold">{{ $title }}</h3>
      <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('{{ $id }}')">
        ✕
      </button>
    </div>

    <!-- Body -->
    <div class="p-6">
      <form action="{{ route('books.update', $book->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
              <label class="block mb-1 font-medium">Title</label>
              <input type="text" name="title" class="w-full border px-3 py-2 rounded" value="{{ $book->title }}" required>
          </div>

          <div class="mb-3">
              <label class="block mb-1 font-medium">Author</label>
              <select name="author_id" class="w-full border px-3 py-2 rounded" required>
                  @foreach($authors as $author)
                      <option value="{{ $author->id }}" {{ $book->author_id == $author->id ? 'selected' : '' }}>
                          {{ $author->name }}
                      </option>
                  @endforeach
              </select>
          </div>

          <div class="mb-3">
              <label class="block mb-1 font-medium">Published Date</label>
              <input type="date" name="published_date" class="w-full border px-3 py-2 rounded" value="{{ $book->published_date }}" required>
          </div>

          <div class="mb-3">
              <label class="block mb-1 font-medium">Genre</label>
              <input type="text" name="genre" class="w-full border px-3 py-2 rounded" value="{{ $book->genre }}">
          </div>

          <div class="mb-3">
              <label class="block mb-1 font-medium">Description</label>
              <textarea name="description" class="w-full border px-3 py-2 rounded">{{ $book->description }}</textarea>
          </div>

          <div class="flex justify-end gap-2 mt-4">
              <button type="button" 
                      onclick="closeModal('{{ $id }}')" 
                      class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                  Cancel
              </button>
              <button type="submit" 
                      class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                  Save
              </button>
          </div>
      </form>
    </div>

</div>
</div>

<style>
  .modal-backdrop-custom {
    background-color: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(8px);
  }
</style>

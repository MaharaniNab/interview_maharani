@props([
    'id',
    'title' => 'Modal Title',
    'categories' => [],
    'authors' => []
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
      <form action="#" method="POST" id="{{ $id }}-form">
        @csrf

        <div class="mb-4">
          <label class="block mb-1 font-medium">Book Name</label>
          <input type="text" name="book_name" class="w-full border px-3 py-2 rounded" placeholder="Enter book name" required>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium">ISBN</label>
          <input type="text" name="isbn" class="w-full border px-3 py-2 rounded" placeholder="Enter ISBN" required>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium">Category</label>
          <select name="category_id" class="w-full border px-3 py-2 rounded" required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium">Author</label>
          <select name="author_id" class="w-full border px-3 py-2 rounded" required>
            <option value="">-- Select Author --</option>
            @foreach($authors as $author)
              <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Footer buttons -->
        <div class="flex justify-end gap-2 mt-6">
          <button type="button"
              onclick="closeModal('{{ $id }}')"
              class="flex items-center px-4 py-2 rounded text-white bg-red-600 hover:bg-red-700 transition">
              Cancel
          </button>
          <button type="submit"
              class="flex items-center px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
              Save
          </button>
        </div>
      </form>
    </div>

  </div>
</div>

<!-- CSS -->
<style>
  .modal-backdrop-custom {
    background-color: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(8px);
  }
</style>

<script>
  function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
  }

  function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
  }
</script>

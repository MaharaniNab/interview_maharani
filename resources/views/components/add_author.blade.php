@props([
    'id',
    'title' => 'Modal Title',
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
      <form action="#" method="POST" id="{{ $id }}-form">
        @csrf
        <div class="mb-4">
          <label class="block mb-1 font-medium">Name</label>
          <input type="text" name="name" class="w-full border px-3 py-2 rounded" placeholder="Enter your name" required>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium">Date of Birth</label>
          <input type="date" name="dob" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium">Address</label>
          <textarea name="address" class="w-full border px-3 py-2 rounded" rows="3" placeholder="Enter your address" required></textarea>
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

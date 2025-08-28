@extends('layouts.app')

@section('title', 'Master Author')

{{-- Add Data button --}}
@section('action')
<button onclick="openModal('addAuthorModal')" 
        class="bg-blue-600 text-white px-4 py-2 rounded-md shadow hover:bg-blue-700 transition">
  + Add Data
</button>
@endsection

@section('content')
<div class="max-w-7xl mx-auto mt-6">
  <div class="bg-white shadow rounded-lg p-6">

    {{-- Show Entries & Search --}}
    <form method="GET" action="{{ route('authors.index') }}" id="searchForm"
          class="flex flex-col sm:flex-row justify-between items-center mb-4 gap-4 w-full">

      {{-- Show Entries --}}
      <div class="flex items-center gap-2">
        <label class="text-sm">Show</label>
        <select name="per_page" onchange="this.form.submit()" class="border rounded-md px-2 py-1 text-sm">
          <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
          <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
          <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
          <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span class="text-sm">entries</span>
      </div>

      {{-- Search --}}
      <div class="flex items-center border rounded-md overflow-hidden relative w-full sm:w-64">
        <span class="px-2 text-gray-500 text-sm bg-gray-100">Search:</span>
        <input 
            type="text" 
            id="searchInput"
            name="search" 
            value="{{ $search }}" 
            class="px-2 py-1 text-sm focus:outline-none w-full" 
            placeholder="Type to search..."
        >
      </div>
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto w-full">
      <table class="min-w-full border text-sm w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="border px-4 py-2 text-center">#</th>
            <th class="border px-4 py-2">NAME</th>
            <th class="border px-4 py-2">DATE OF BIRTH</th>
            <th class="border px-4 py-2">AGE</th>
            <th class="border px-4 py-2">ADDRESS</th>
            <th class="border px-4 py-2 text-center">ACTIONS</th>
          </tr>
        </thead>
      <tbody>
        @forelse ($authors as $author)
        <tr>
          <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
          <td class="border px-4 py-2">{{ $author->name }}</td>
          <td class="border px-4 py-2">
              {{ \Carbon\Carbon::parse($author->date_of_birth)->format('d F Y') }}
          </td>
          <td class="border px-4 py-2">{{ $author->age }} Years Old</td>
          <td class="border px-4 py-2">{{ $author->address }}</td>
          <td class="border px-4 py-2 text-center space-x-2">
          {{-- Edit --}}
          <button type="button"
              onclick="openModal('editAuthorModal{{ $author->id }}')"
              class="inline-flex items-center justify-center px-4 py-2 bg-yellow-400 text-white rounded hover:bg-yellow-600"
              title="Edit Author">
              <i class="ti ti-edit text-lg"></i>
          </button>

          {{-- Modal Edit Author --}}
          <x-modal-edit-author :id="'editAuthorModal'.$author->id" :author="$author" />

          {{-- Delete Author --}}
          <form action="{{ route('authors.destroy', $author->id) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <button type="button"
                      onclick="if(confirm('Are you sure you want to delete this author?')) { this.form.submit(); }"
                      class="inline-flex items-center justify-center px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                      title="Delete Author">
                  <i class="ti ti-trash text-lg"></i>
              </button>
          </form>

          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center py-3 text-gray-500">No authors available.</td>
        </tr>
        @endforelse
      </tbody>
      </table>
    </div>

    {{-- Footer --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mt-4 text-sm text-gray-600">
        <div class="mb-2 sm:mb-0">
            Showing 
            <span class="font-semibold">{{ $authors->firstItem() }}</span> 
            to 
            <span class="font-semibold">{{ $authors->lastItem() }}</span> 
            of 
            <span class="font-semibold">{{ $authors->total() }}</span> 
            entries
        </div>
        <div>
            {{ $authors->links('vendor.pagination.tailwind') }}
        </div>
    </div>
  </div>
</div>

{{-- Modal Add Author --}}
<x-modal id="addAuthorModal" title="Add Author">
    <form action="{{ route('authors.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1 font-medium">Date of Birth</label>
            <input type="date" name="date_of_birth" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1 font-medium">Age</label>
            <input type="number" name="age" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1 font-medium">Address</label>
            <textarea name="address" class="w-full border px-3 py-2 rounded"></textarea>
        </div>

        <div class="flex justify-between mt-6">
            <button type="button"
                onclick="closeModal('addAuthorModal')"
                class="flex items-center px-4 py-2 rounded text-white bg-red-600 hover:bg-red-700 transition">
                Cancel
            </button>
            <button type="submit"
                class="flex items-center px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
                Save
            </button>
        </div>
    </form>
</x-modal>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'SUCCESS',
        text: "{!! session('success') !!}",
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif

<script>
// Debounce search
function debounce(func, delay) {
  let timer;
  return function(...args) {
    clearTimeout(timer);
    timer = setTimeout(() => func.apply(this, args), delay);
  };
}
const searchInput = document.getElementById("searchInput");
const searchForm  = document.getElementById("searchForm");
searchInput.addEventListener("input", debounce(() => { searchForm.submit(); }, 500));

// Delete confirmation
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.delete-author-btn').forEach(button => {
    button.addEventListener('click', function() {
      const form = this.closest('form');
      Swal.fire({
        title: 'Are you sure?',
        text: "This will permanently delete the author!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
});

// Modal helper functions
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}

// Open Edit Author modal
function openEditAuthorModal(author) {
    const modalId = 'editAuthorModal';
    const form = document.getElementById(modalId + '-form');

    // Show modal
    document.getElementById(modalId).classList.remove('hidden');

    // Set action form
    form.action = `/authors/${author.id}`;

    // Fill form fields
    document.getElementById(modalId + '-id').value = author.id;
    document.getElementById(modalId + '-name').value = author.name;
    document.getElementById(modalId + '-date_of_birth').value = author.date_of_birth;
    document.getElementById(modalId + '-age').value = author.age;
    document.getElementById(modalId + '-address').value = author.address;
}
</script>
@endpush

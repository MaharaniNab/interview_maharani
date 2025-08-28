@extends('layouts.app')
@section('title', 'Master Category')

{{-- Tombol Add Data --}}
@section('action')
<button onclick="openModal('addCategoryModal')"
        class="bg-blue-600 text-white px-4 py-2 rounded-md shadow hover:bg-blue-700 transition">
  + Add Data
</button>
@endsection

@section('content')
<div class="max-w-7xl mx-auto mt-6">
  <div class="bg-white shadow rounded-lg p-6">

    {{-- Show Entries & Search --}}
    <form method="GET" action="{{ route('categories.index') }}" id="searchForm"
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
          value="{{ $search ?? '' }}"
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
            <th class="border px-4 py-2">DESCRIPTION</th>
            <th class="border px-4 py-2 text-center">STATUS</th>
            <th class="border px-4 py-2 text-center">ACTIONS</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($categories as $category)
          <tr>
            <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
            <td class="border px-4 py-2">{{ $category->name }}</td>
            <td class="border px-4 py-2">{{ $category->description ?? '-' }}</td>
            <td class="border px-4 py-2 text-center">
              @if($category->status === 'enable')
                <span class="bg-green-500 text-white font-bold px-2 py-0.5 rounded text-[11px]">Enable</span>
              @else
                <span class="bg-red-500 text-white font-bold px-2 py-0.5 rounded text-[11px]">Disable</span>
              @endif
            </td>
            <td class="border px-4 py-2 text-center space-x-2">
              
              {{-- Enable/Disable --}}
              <form action="{{ route('categories.toggleStatus', $category->id) }}" method="POST" class="inline toggle-status-form">
                @csrf
                @php
                  $isActive = $category->status === 'enable';
                  $btnColor = $isActive ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600';
                  $confirmMsg = $isActive
                      ? 'Are you sure you want to disable this category?'
                      : 'Are you sure you want to enable this category?';
                @endphp
                <button type="button"
                        data-confirm="{{ $confirmMsg }}"
                        class="inline-flex items-center justify-center px-4 py-2 text-white rounded {{ $btnColor }}"
                        title="Toggle Category">
                  <i class="ti ti-power text-lg"></i>
                </button>
              </form>

              {{-- Edit --}}
              <button type="button"
                      onclick="openModal('editCategoryModal{{ $category->id }}')"
                      class="inline-flex items-center justify-center px-4 py-2 bg-yellow-400 text-white rounded hover:bg-yellow-600"
                      title="Edit Category">
                <i class="ti ti-edit text-lg"></i>
              </button>
              <x-modal id="editCategoryModal{{ $category->id }}" title="Edit Category">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                  @csrf
                  @method('PUT')
                  <div class="mb-3">
                    <label class="block mb-1 font-medium">Name</label>
                    <input type="text" name="name" class="w-full border px-3 py-2 rounded"
                           value="{{ $category->name }}" required>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-1 font-medium">Description</label>
                    <textarea name="description" class="w-full border px-3 py-2 rounded">{{ $category->description }}</textarea>
                  </div>
                  <div class="flex justify-between mt-6">
                    <button type="button"
                            onclick="closeModal('editCategoryModal{{ $category->id }}')"
                            class="flex items-center px-4 py-2 rounded text-white bg-red-600 hover:bg-red-700 transition">
                      <i class="ti ti-x mr-2 text-lg"></i> Cancel
                    </button>
                    <button type="submit"
                            class="flex items-center px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
                      <i class="ti ti-device-floppy mr-2 text-lg"></i> Save
                    </button>
                  </div>
                </form>
              </x-modal>

              {{-- Delete --}}
              <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Are you sure you want to delete this category?')"
                        class="inline-flex items-center justify-center px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                        title="Delete Category">
                  <i class="ti ti-trash text-lg"></i>
                </button>
              </form>

            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-3 text-gray-500">No categories available.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Footer --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mt-4 text-sm text-gray-600">
      <div class="mb-2 sm:mb-0">
        Showing
        <span class="font-semibold">{{ $categories->firstItem() }}</span>
        to
        <span class="font-semibold">{{ $categories->lastItem() }}</span>
        of
        <span class="font-semibold">{{ $categories->total() }}</span>
        entries
      </div>
      <div>
        {{ $categories->links('vendor.pagination.tailwind') }}
      </div>
    </div>

  </div>
</div>

{{-- Modal Edit Category --}}
@foreach($categories as $category)
<x-modal id="editCategoryModal{{ $category->id }}" title="Edit Category">
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name{{ $category->id }}" class="block mb-1 font-medium text-left">Name</label>
            <input type="text" name="name" id="name{{ $category->id }}"
                   class="w-full border px-3 py-2 rounded"
                   value="{{ $category->name }}" required>
        </div>

        <div class="mb-3">
            <label for="description{{ $category->id }}" class="block mb-1 font-medium text-left">Description</label>
            <textarea name="description" id="description{{ $category->id }}" class="w-full border px-3 py-2 rounded">{{ $category->description }}</textarea>
        </div>

        <div class="flex justify-between mt-6">
            <button type="button"
                    onclick="closeModal('editCategoryModal{{ $category->id }}')"
                    class="flex items-center px-4 py-2 rounded text-white bg-red-600 hover:bg-red-700 transition">
                <i class="ti ti-x mr-2 text-lg"></i> Cancel
            </button>

            <button type="submit"
                    class="flex items-center px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
                <i class="ti ti-device-floppy mr-2 text-lg"></i> Save
            </button>
        </div>
    </form>
</x-modal>
@endforeach

{{-- Modal Add Category --}}
<x-modal id="addCategoryModal" title="Add Category">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="block mb-1 font-medium text-left">Name</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1 font-medium text-left">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded"></textarea>
        </div>

        <div class="flex justify-between mt-6">
            <button type="button"
                onclick="closeModal('addCategoryModal')"
                class="flex items-center px-4 py-2 rounded text-white bg-red-600 hover:bg-red-700 transition">
                <i class="ti ti-x mr-2 text-lg"></i> Cancel
            </button>

            <button type="submit"
                class="flex items-center px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
                <i class="ti ti-device-floppy mr-2 text-lg"></i> Save
            </button>
        </div>
    </form>
</x-modal>



<script>
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.toggle-status-form button').forEach(button => {
    button.addEventListener('click', function(e) {
      const form = this.closest('form');
      const message = this.getAttribute('data-confirm');

      Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: message,
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
});
</script>
@endsection

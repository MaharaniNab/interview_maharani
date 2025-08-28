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
      {{ $slot }}
    </div>
    
    <!-- Footer slot (opsional) -->
    @isset($footer)
      <div class="flex justify-end gap-2 border-t px-6 py-3">
        {{ $footer }}
      </div>
    @endisset

  </div>
</div>

<!-- Tambahkan CSS -->
<style>
  .modal-backdrop-custom {
    background-color: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(8px);
  }
</style>

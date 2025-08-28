<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/iconfont/tabler-icons.min.css" rel="stylesheet">
  <!-- Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
    }
  </style>
</head>
<script>
  function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
  }
  function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
  }
</script>


<body class="h-screen w-screen overflow-hidden bg-gray-100">
  <!-- Sidebar -->
  <aside id="sidebar" class="fixed top-0 left-0 h-full w-60 bg-white shadow-md flex flex-col">
<!-- Logo -->
<div class="p-4 flex items-center border-b">
  <a href="{{ route('dashboard') }}" class="flex items-center">
    <img src="https://laravel.com/img/logomark.min.svg" class="w-6 h-6" alt="logo">
    <span class="ml-2 font-bold text-lg">Laravel</span>
  </a>

  <!-- Optional: sidebar toggle di kanan -->
  <button id="sidebarToggle" class="ml-auto bg-green-600 text-white p-1 rounded-md shadow-md sm:hidden">
    <i class="ti ti-menu-2"></i>
  </button>
</div>

    <!-- Menu -->
    <nav class="flex-1 mt-4 space-y-1">
      <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 transition">
        <i class="ti ti-home text-lg"></i>
        <span class="ml-3 font-medium">Dashboard</span>
      </a>
        <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 transition">
        <i class="ti ti-bookmarks text-lg"></i>
        <span class="ml-3 font-medium">Master Category</span>
    </a>
    <a href="{{ route('authors.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 transition">
        <i class="ti ti-users text-lg"></i>
        <span class="ml-3 font-medium">Master Author</span>
    </a>
    <a href="{{ route('books.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 transition">
        <i class="ti ti-book text-lg"></i>
        <span class="ml-3 font-medium">Master Book</span>
    </a>
    </nav>
  </aside>

  <!-- Main Content -->
  <div id="mainContent" class="ml-60 flex flex-col h-full transition-all duration-300">
    <!-- Header -->
<header class="bg-green-600 text-white flex justify-end items-center px-6 py-4 relative">
      <!-- User Profile Button -->
      <button id="userMenuBtn" class="flex items-center space-x-2 focus:outline-none">
        <div class="w-8 h-8 bg-white rounded-md"></div>
        <div class="hidden sm:block text-left">
          <p class="text-sm font-semibold">Administrator</p>
          <p class="text-xs">Super Admin</p>
        </div>
        <i class="ti ti-chevron-down text-sm"></i>
      </button>

      <!-- Dropdown User Menu -->
      <div id="userMenu" class="hidden absolute top-14 right-6 bg-white shadow-lg rounded-md w-56 z-50">
        <div class="px-4 py-3 border-b">
          <p class="text-sm font-semibold text-gray-800">Administrator</p>
          <p class="text-xs text-gray-500">superadmin@email.com</p>
        </div>
        <ul class="py-2 text-sm text-gray-700">
          <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Profile</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Settings</a></li>
        </ul>
        <div class="border-t">
          <a href="#" class="block px-4 py-2 text-red-600 hover:bg-red-50">Logout</a>
        </div>
      </div>
    </header>

    <main class="flex-1 p-6 bg-gray-100 overflow-auto">
    <div class="max-w-screen-xl mx-auto">
<div class="flex justify-between items-center mb-6">
  <h1 class="text-xl font-semibold">@yield('title')</h1>
  <div>
    @yield('action')
  </div>
</div>
        @yield('content')
    </div>
    </main>


    <!-- Footer -->
    <footer class="bg-green-600 text-white text-sm px-6 py-4 flex justify-between items-center">
    <div class="flex space-x-4">
        <p>Copyright © {{ date('Y') }}</p>
        <a href="#" class="hover:underline">Tabler</a>.
            <span>·</span>
        <a href="#" class="hover:underline">v1.0.0-beta17</a>
    </div>
    <div>
        <a href="https://fukuryo.co.id/" target="_blank" class="hover:underline">
        Fukuryo Indonesia
        </a>
    </div>
    </footer>

  </div>

  <script>
    const userBtn = document.getElementById("userMenuBtn");
    const userMenu = document.getElementById("userMenu");

    userBtn.addEventListener("click", () => {
      userMenu.classList.toggle("hidden");
    });

    // Klik di luar untuk menutup
    window.addEventListener("click", function(e) {
      if (!userBtn.contains(e.target) && !userMenu.contains(e.target)) {
        userMenu.classList.add("hidden");
      }
    });
  </script>
</body>
</html>

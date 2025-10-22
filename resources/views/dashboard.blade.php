<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Kelurahan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen">

  <!-- Navbar -->
  <nav class="bg-blue-700 text-white px-6 py-3 flex justify-between items-center shadow-md">
    <div class="flex items-center space-x-3">
      <img src="{{ asset('images/IDLogo.png') }}" alt="Logo Kelurahan" class="w-12 h-12 object-contain">
      <h1 class="text-xl font-semibold tracking-wide">Kelurahan Ambarketawang</h1>
    </div>
    <div class="space-x-6 flex items-center">
      <span class="text-sm opacity-90">Halo, Admin</span>
      <button id="logoutBtn" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm transition">Logout</button>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="p-10 flex flex-col items-center">
  <!-- Judul Dashboard -->
  <section class="text-center mb-10">
    <h2 class="text-4xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-gray-500 mt-2">Mencoba</p>
  </section>

  <!-- Grid Menu -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    
    <!-- Surat Domisili -->
    <a href="{{ url('/domisili') }}" 
   class="bg-white border-t-4 border-blue-600 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition transform p-6 w-64 text-center">
  <h3 class="text-lg font-semibold text-blue-700 mb-2">Surat Domisili</h3>
  <p class="text-sm text-gray-500">Ajukan surat domisili untuk warga yang berdomisili di wilayah kelurahan.</p>
</a>


    <!-- Surat Pernikahan -->
    <a href="{{ url('/pernikahan') }}" 
       class="bg-white border-t-4 border-blue-600 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition transform p-6 w-64 text-center">
      <h3 class="text-lg font-semibold text-blue-700 mb-2">Surat Pernikahan</h3>
      <p class="text-sm text-gray-500">Input dan verifikasi data surat pernikahan warga.</p>
    </a>

    <!-- Akte Kelahiran -->
    <a href="form-kelahiran.html" 
       class="bg-white border-t-4 border-blue-600 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition transform p-6 w-64 text-center">
      <h3 class="text-lg font-semibold text-blue-700 mb-2">Akte Kelahiran</h3>
      <p class="text-sm text-gray-500">Input data kelahiran warga kelurahan.</p>
    </a>

    <!-- Surat Kematian -->
    <a href="{{ url('/kematian') }}" 
       class="bg-white border-t-4 border-blue-600 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition transform p-6 w-64 text-center">
      <h3 class="text-lg font-semibold text-blue-700 mb-2">Surat Kematian</h3>
      <p class="text-sm text-gray-500">Catat laporan kematian warga secara resmi.</p>
    </a>

    <!-- Update -->
    <a href="form-update.html" 
       class="bg-white border-t-4 border-blue-600 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition transform p-6 w-64 text-center">
      <h3 class="text-lg font-semibold text-blue-700 mb-2">Update</h3>
      <p class="text-sm text-gray-500">Perbarui data kependudukan atau dokumen penting warga.</p>
    </a>

  </div>
</main>


  <!-- Footer -->
  <footer class="text-center text-gray-500 text-sm mt-10 mb-4">
    © 2025 Kelurahan Ambarketawang — Sistem Informasi Kelurahan Ambarketawang
  </footer>

  <script>
    // Fungsi Logout
    document.getElementById("logoutBtn").addEventListener("click", function() {
      const confirmLogout = confirm("Apakah Anda yakin ingin logout?");
      if (confirmLogout) {
        // Arahkan ke halaman login.blade.php
        window.location.href = "{{ url('login') }}";
      }
    });
  </script>

</body>
</html>

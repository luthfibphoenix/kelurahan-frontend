<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelurahan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans">

  <div class="bg-white shadow-2xl rounded-2xl w-full max-w-3xl flex flex-col md:flex-row overflow-hidden">
    
    <!-- Bagian Kiri -->
    <div class="w-full md:w-1/2 bg-blue-700 text-white flex flex-col justify-center items-center p-8">
      <img src="{{ asset('images/IDLogo.png') }}" alt="Logo Kelurahan" class="w-24 mb-4">
      <h2 class="text-2xl font-semibold mb-2">Panel Admin Kelurahan Ambarketawang</h2>
      <p class="text-center text-sm opacity-90">Masuk ke dashboard admin untuk mengelola data warga.</p>
    </div>

    <!-- Bagian Kanan -->
    <div class="w-full md:w-1/2 p-8">
      <h3 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Login Admin</h3>
      
      <form id="loginForm" class="space-y-5">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input id="email" type="email" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="admin@kelurahan.go.id">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
          <input id="password" type="password" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="••••••••">
        </div>

        <div class="flex justify-between items-center">
          <label class="inline-flex items-center">
            <input type="checkbox" class="form-checkbox text-blue-600">
            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
          </label>
          <a href="#" class="text-sm text-blue-600 hover:underline">Lupa sandi?</a>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-300">Masuk</button>
      </form>

      <p class="text-center text-gray-500 text-sm mt-6">© 2025 Kelurahan</p>
    </div>

  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    loginForm.addEventListener('submit', function(event) {
      event.preventDefault(); // mencegah reload halaman

      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value.trim();

      // Validasi sederhana (bisa diganti dengan login backend Laravel nanti)
      if (email === 'admin@kelurahan.go.id' && password === 'admin123') {
        // redirect ke halaman home admin
        window.location.href = '/dashboard';
      } else {
        alert('Email atau kata sandi salah! Gunakan:\nEmail: admin@kelurahan.go.id\nPassword: admin123');
      }
    });
  </script>

</body>
</html>
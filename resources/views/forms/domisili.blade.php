<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Surat Domisili</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 font-sans min-h-screen">

  <!-- Navbar -->
  <nav class="bg-blue-700 text-white py-3 shadow-md">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6">
      <div class="flex items-center space-x-3">
        <img src="{{ asset('images/IDLogo.png') }}" alt="Logo" class="w-10 h-10 rounded-md">
        <h1 class="font-semibold text-lg">Kelurahan Ambarketawang</h1>
      </div>
      <div>
        <a href="{{ url('/') }}" class="text-white hover:underline font-medium">Dashboard</a>
      </div>
    </div>
  </nav>

  <!-- Tombol Kembali -->
  <div class="p-6">
    <a href="{{ url('/dashboard') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-blue-700 transition">
      ← KEMBALI
    </a>
  </div>

  <!-- Container Utama -->
  <main class="max-w-5xl mx-auto bg-white p-10 rounded-2xl shadow-lg mb-10 border-t-4 border-blue-600 text-black">

    <!-- Header -->
    <section class="border-b-2 border-blue-600 pb-4 mb-6 text-center">
      <h1 class="text-2xl font-bold uppercase tracking-wide text-blue-700">Formulir Surat Keterangan Domisili</h1>
      <p class="text-sm mt-1 text-gray-700">No : .........................................................</p>
    </section>

    <!-- Lokasi -->
    <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
      <div>
        <label class="block text-sm font-semibold mb-1 text-black">Provinsi</label>
        <input type="text" class="input-field">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1 text-black">Kabupaten/Kota</label>
        <input type="text" class="input-field">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1 text-black">Kecamatan</label>
        <input type="text" class="input-field">
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1 text-black">Desa/Kelurahan</label>
        <input type="text" class="input-field">
      </div>
      <div class="col-span-4">
        <label class="block text-sm font-semibold mb-1 text-black">Dusun/Dukuh/Kampung</label>
        <input type="text" class="input-field">
      </div>
    </section>

    <!-- Data Kepala Keluarga -->
    <section class="mb-8">
      <h2 class="font-bold text-lg mb-4 text-center text-blue-700">DATA KEPALA KELUARGA</h2>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Nomor Kartu Keluarga</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Nama Kepala Keluarga</label>
          <input type="text" class="input-field">
        </div>
        <div class="col-span-2">
          <label class="block text-sm font-semibold mb-1 text-black">Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1 text-black">RT</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">RW</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Desa/Kelurahan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Kecamatan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Kabupaten/Kota</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Provinsi</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Kode Pos</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Telepon</label>
          <input type="text" class="input-field">
        </div>
      </div>
    </section>

    <!-- Data Domisili -->
    <section class="mb-8">
      <h2 class="font-bold text-lg mb-4 text-center text-blue-700">DATA DOMISILI</h2>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">NIK Pemohon</label>
          <input type="text" class="input-field" id="nikInput">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Nama Lengkap</label>
          <input type="text" class="input-field" id="namaInput">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Tempat Lahir</label>
          <input type="text" class="input-field" id="tempatInput">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Tanggal Lahir</label>
          <input type="date" class="input-field" id="tanggalInput">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Jenis Kelamin</label>
          <select class="input-field" id="genderInput">
            <option value="">Pilih</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Agama</label>
          <input type="text" class="input-field" id="agamaInput">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Pekerjaan</label>
          <input type="text" class="input-field" id="pekerjaanInput">
        </div>
        <div>
          <label class="block text-sm font-semibold mb-1 text-black">Kewarganegaraan</label>
          <input type="text" class="input-field" id="wargaInput">
        </div>
      </div>
    </section>

    <!-- Data Anggota Keluarga -->
    <section>
      <h2 class="font-bold text-lg mb-4 text-center text-blue-700">ANGGOTA KELUARGA YANG DOMISILI</h2>
      <div class="overflow-x-auto">
        <table class="w-full border text-sm">
          <thead class="bg-blue-100 text-blue-700">
            <tr>
              <th class="border px-3 py-2">No.</th>
              <th class="border px-3 py-2">NIK</th>
              <th class="border px-3 py-2">Nama</th>
              <th class="border px-3 py-2">Tanggal Lahir</th>
              <th class="border px-3 py-2">SHDK</th>
            </tr>
          </thead>
          <tbody>
            @for ($i = 1; $i <= 6; $i++)
            <tr>
              <td class="border px-3 py-2 text-center text-blue-700 font-semibold">{{ $i }}</td>
              <td class="border px-3 py-2"><input type="text" class="w-full border-none outline-none text-black"></td>
              <td class="border px-3 py-2"><input type="text" class="w-full border-none outline-none text-black"></td>
              <td class="border px-3 py-2"><input type="date" class="w-full border-none outline-none text-black"></td>
              <td class="border px-3 py-2"><input type="text" class="w-full border-none outline-none text-black"></td>
            </tr>
            @endfor
          </tbody>
        </table>
      </div>
    </section>

    <!-- Tombol -->
    <div class="text-center mt-8 space-x-4">
      <button onclick="window.location.href='{{ url('/dashboard') }}'" 
        class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold hover:bg-gray-400 transition">
        Batal
      </button>
      <button onclick="handleSubmit(event)" 
        class="bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">
        Simpan
      </button>
    </div>

  </main>

  <script>
    // Tambahkan style global untuk semua input
    document.querySelectorAll('input, textarea, select').forEach(el => {
      el.classList.add(
        'border', 'border-blue-300', 'rounded-lg',
        'px-3', 'py-2', 'focus:ring-2', 'focus:ring-blue-500',
        'focus:outline-none', 'w-full', 'text-black'
      );
    });

    // Simulasi submit
    function handleSubmit(e) {
      e.preventDefault();
      alert('Form Surat Domisili berhasil disimpan (simulasi frontend)');
      window.location.href = "{{ url('/') }}";
    }
  </script>
</body>
</html>

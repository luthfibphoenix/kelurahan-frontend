<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Surat Kematian</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 font-sans min-h-screen">

  <!-- Tombol Kembali -->
  <div class="p-6">
    <a href="{{ url('dashboard') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md font-semibold hover:bg-gray-400 transition">
      KEMBALI
    </a>
  </div>

  <!-- Container Utama -->
  <main class="max-w-3xl mx-auto bg-white p-10 rounded-2xl shadow-lg mb-10">

    <!-- KOP SURAT -->
    <div class="text-center border-b pb-4 mb-6">
      <div class="flex justify-center items-center mb-2">
        <div class="w-12 h-12 bg-gray-300 rounded-md"></div>
      </div>
      <h1 class="text-xl font-bold uppercase tracking-wide">KOP SURAT</h1>
      <h2 class="text-lg font-semibold mt-2">Surat Keterangan Kematian</h2>
      <p class="text-sm mt-1">No : ............................................................</p>

      <div class="mt-4 space-y-3 text-left">
        <div>
          <label class="font-medium text-sm">Nama Kepala Keluarga</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label class="font-medium text-sm">Nomor Kartu Keluarga</label>
          <input type="text" class="input-field">
        </div>
      </div>
    </div>

    <!-- SECTION TEMPLATE -->
    <section class="bg-gray-50 p-6 rounded-xl border mb-8 space-y-3">
      <h3 class="text-lg font-bold text-center mb-4">Jenazah</h3>

      <div class="space-y-3">
        <div>
          <label>NIK</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Jenis Kelamin</label>
          <select class="input-field">
            <option value="">Pilih</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
        <div>
          <label>Tanggal Lahir</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Tempat Lahir</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Agama</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Pekerjaan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>
        <div>
          <label>Anak Ke</label>
          <input type="number" class="input-field">
        </div>
        <div>
          <label>Tanggal Kematian</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Pukul</label>
          <input type="time" class="input-field">
        </div>
        <div>
          <label>Sebab Kematian</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Tempat Kematian</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Yang Menerangkan</label>
          <input type="text" class="input-field">
        </div>
      </div>
    </section>

    <!-- AYAH -->
    <section class="bg-gray-50 p-6 rounded-xl border mb-8 space-y-3">
      <h3 class="text-lg font-bold text-center mb-4">Ayah</h3>
      <div class="space-y-3">
        <div>
          <label>NIK</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Tanggal Lahir</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Pekerjaan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>
      </div>
    </section>

    <!-- IBU -->
    <section class="bg-gray-50 p-6 rounded-xl border mb-8 space-y-3">
      <h3 class="text-lg font-bold text-center mb-4">Ibu</h3>
      <div class="space-y-3">
        <div>
          <label>NIK</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Tanggal Lahir</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Pekerjaan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>
      </div>
    </section>

    <!-- PELAPOR -->
    <section class="bg-gray-50 p-6 rounded-xl border mb-8 space-y-3">
      <h3 class="text-lg font-bold text-center mb-4">Pelapor</h3>
      <div class="space-y-3">
        <div>
          <label>NIK</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Tanggal Lahir</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Pekerjaan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>
      </div>
    </section>

    <!-- SAKSI I -->
    <section class="bg-gray-50 p-6 rounded-xl border mb-8 space-y-3">
      <h3 class="text-lg font-bold text-center mb-4">Saksi I</h3>
      <div class="space-y-3">
        <div>
          <label>NIK</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Tanggal Lahir</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Pekerjaan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>
      </div>
    </section>

    <!-- SAKSI II -->
    <section class="bg-gray-50 p-6 rounded-xl border mb-8 space-y-3">
      <h3 class="text-lg font-bold text-center mb-4">Saksi II</h3>
      <div class="space-y-3">
        <div>
          <label>NIK</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Nama Lengkap</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Tanggal Lahir</label>
          <input type="date" class="input-field">
        </div>
        <div>
          <label>Pekerjaan</label>
          <input type="text" class="input-field">
        </div>
        <div>
          <label>Alamat</label>
          <textarea rows="2" class="input-field"></textarea>
        </div>
      </div>
    </section>

    <!-- Tombol Simpan & Batal -->
    <div class="text-center space-x-4">
      <button onclick="window.location.href='{{ url('dashboard') }}'" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold hover:bg-gray-400 transition">Batal</button>
      <button onclick="handleSubmit(event)" class="bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">Simpan</button>
    </div>
  </main>

  <script>
    function handleSubmit(event) {
      event.preventDefault();
      alert("Form Surat Kematian berhasil disimpan (simulasi frontend).");
      window.location.href = "{{ url('dashboard') }}";
    }

    // Tambahan Style Input Otomatis
    document.querySelectorAll('input, textarea, select').forEach(el => {
      el.classList.add(
        'border', 'border-gray-300', 'rounded-lg',
        'px-3', 'py-2', 'focus:ring-2', 'focus:ring-blue-500',
        'focus:outline-none', 'w-full', 'text-gray-900'
      );
    });

    // Label jadi tebal
    document.querySelectorAll('label').forEach(el => {
      el.classList.add('block', 'font-semibold', 'text-gray-800', 'mb-1');
    });
  </script>

</body>
</html>

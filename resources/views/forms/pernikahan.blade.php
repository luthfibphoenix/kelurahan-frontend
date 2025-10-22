<!-- resources/views/pernikahan.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Pernikahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50">

    <!-- Navbar -->
    <nav class="bg-blue-700 px-6 py-3 flex justify-between items-center shadow-md">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/IDLogo.png') }}" alt="Logo Kelurahan" class="w-10 h-10 object-contain">
            <span class="text-white font-semibold text-lg">Kelurahan Ambarketawang</span>
        </div>
        <a href="{{ url('/dashboard') }}" class="text-white font-medium hover:underline">
            Dashboard
        </a>
    </nav>

    <!-- Tombol Kembali -->
    <div class="p-4">
        <a href="{{ url('/dashboard') }}" 
           class="inline-flex items-center bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            KEMBALI
        </a>
    </div>

    <!-- Container Form -->
    <div class="max-w-3xl mx-auto my-10 bg-white rounded-2xl shadow-md p-10 border-t-4 border-blue-700">
        
        <!-- Kop Surat -->
        <div class="text-center mb-6">
            <div class="text-sm text-gray-700 leading-tight">
                <p>KALURAHAN : AMBARKETAWANG</p>
                <p>KAPANEWON : GAMPING</p>
                <p>KABUPATEN/KOTA : SLEMAN</p>
            </div>
            <h1 class="text-xl font-bold mt-4 uppercase">Surat Keterangan Pernikahan</h1>
            <p class="text-gray-700">Nomor : 052/AMB/VI/2025</p>
            <div class="border-b border-gray-300 my-4"></div>
        </div>

        <form>
            <!-- Data Pemohon -->
            <div class="bg-gray-50 rounded-xl p-8 mb-8">
                <p class="font-semibold mb-6 text-gray-800">
                    Yang bertanda tangan di bawah ini menerangkan dengan sesungguhnya bahwa:
                </p>

                <div class="space-y-4">
                    @foreach ([
                        'Nama' => 'Masukkan nama lengkap',
                        'NIK' => 'Masukkan NIK',
                        'Jenis Kelamin' => 'Laki-laki / Perempuan',
                        'Tempat & Tanggal Lahir' => 'Contoh: Sleman, 1 Januari 2000',
                        'Kewarganegaraan' => 'Masukkan kewarganegaraan',
                        'Agama' => 'Masukkan agama',
                        'Pekerjaan' => 'Masukkan pekerjaan',
                        'Pendidikan Terakhir' => 'Masukkan pendidikan terakhir',
                        'Alamat' => 'Masukkan alamat lengkap',
                        'Status Perkawinan' => 'Belum Kawin / Duda / Janda',
                        'Nama Istri/Suami Terdahulu' => 'Isi jika ada',
                    ] as $label => $placeholder)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
                        @if ($label === 'Alamat')
                            <textarea placeholder="{{ $placeholder }}" class="w-full border-gray-300 rounded-lg shadow-sm mt-1"></textarea>
                        @else
                            <input type="text" placeholder="{{ $placeholder }}" class="w-full border-gray-300 rounded-lg shadow-sm mt-1" />
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Data Orang Tua Pria -->
            <div class="bg-gray-50 rounded-xl p-8 mb-8">
                <p class="font-semibold mb-6 text-gray-800">Adalah benar anak dari perkawinan seorang pria:</p>

                <div class="space-y-4">
                    @foreach ([
                        'Nama Lengkap' => 'Masukkan nama lengkap',
                        'NIK' => 'Masukkan NIK',
                        'Tempat & Tanggal Lahir' => 'Contoh: Sleman, 2 Februari 1970',
                        'Agama' => 'Masukkan agama',
                        'Pekerjaan' => 'Masukkan pekerjaan',
                        'Alamat' => 'Masukkan alamat lengkap',
                    ] as $label => $placeholder)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
                        @if ($label === 'Alamat')
                            <textarea placeholder="{{ $placeholder }}" class="w-full border-gray-300 rounded-lg shadow-sm mt-1"></textarea>
                        @else
                            <input type="text" placeholder="{{ $placeholder }}" class="w-full border-gray-300 rounded-lg shadow-sm mt-1" />
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Data Wanita -->
            <div class="bg-gray-50 rounded-xl p-8 mb-8">
                <p class="font-semibold mb-6 text-gray-800">Dengan seorang wanita:</p>

                <div class="space-y-4">
                    @foreach ([
                        'Nama Lengkap' => 'Masukkan nama lengkap',
                        'NIK' => 'Masukkan NIK',
                        'Tempat & Tanggal Lahir' => 'Contoh: Sleman, 5 Mei 1975',
                        'Agama' => 'Masukkan agama',
                        'Pekerjaan' => 'Masukkan pekerjaan',
                        'Alamat' => 'Masukkan alamat lengkap',
                    ] as $label => $placeholder)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
                        @if ($label === 'Alamat')
                            <textarea placeholder="{{ $placeholder }}" class="w-full border-gray-300 rounded-lg shadow-sm mt-1"></textarea>
                        @else
                            <input type="text" placeholder="{{ $placeholder }}" class="w-full border-gray-300 rounded-lg shadow-sm mt-1" />
                        @endif
                    </div>
                    @endforeach
                </div>

                <p class="mt-6 text-sm text-gray-700 leading-relaxed">
                    Demikianlah, Surat Pengantar ini dibuat dengan mengingat sumpah jabatan dan untuk dipergunakan sebagaimana mestinya.
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-center space-x-4 mt-10">
                <button type="reset" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg shadow hover:bg-gray-300 transition">
                    Batal
                </button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Lapor Hewan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-purple-600 to-indigo-500 min-h-screen">

<div class="max-w-3xl mx-auto py-16 px-4">

    <!-- JUDUL -->
    <div class="text-center text-white mb-10">
        <h1 class="text-4xl font-bold mb-3">
            📢 Lapor Hewan Terlantar
        </h1>
        <p class="opacity-90">
            Bantu mereka dengan melaporkan kondisi hewan yang membutuhkan bantuan
        </p>
    </div>

    <!-- FORM -->
    <form action="/lapor" method="POST" enctype="multipart/form-data"
          class="bg-white p-8 rounded-3xl shadow-xl">

        @csrf

        <!-- JUDUL -->
        <input type="text" name="judul"
               placeholder="Judul laporan"
               class="w-full border p-4 rounded-xl mb-4"
               required>

        <!-- JENIS -->
        <select name="jenis"
                class="w-full border p-4 rounded-xl mb-4"
                required>
            <option value="">Pilih Jenis Hewan</option>
            <option>Kucing</option>
            <option>Anjing</option>
            <option>Burung</option>
            <option>Lainnya</option>
        </select>

        <!-- LOKASI -->
        <input type="text" name="lokasi"
               placeholder="Lokasi penemuan"
               class="w-full border p-4 rounded-xl mb-4"
               required>

        <!-- DESKRIPSI -->
        <textarea name="deskripsi"
                  placeholder="Ceritakan kondisi hewan..."
                  class="w-full border p-4 rounded-xl mb-4"
                  required></textarea>

        <!-- FOTO -->
        <input type="file" name="foto"
               class="w-full mb-4">

        <!-- BUTTON -->
        <button
            class="w-full bg-yellow-400 hover:bg-yellow-500 text-black py-3 rounded-xl font-bold">
            🚀 Kirim Laporan
        </button>

    </form>

</div>

</body>
</html>
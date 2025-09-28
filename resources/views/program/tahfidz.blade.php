<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tahfidz Qur’an - Yayasan Permata Batulicin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="fixed top-0 left-0 w-full z-50 flex items-center justify-between px-10 py-6 
        bg-gradient-to-b from-green-900 to-green-900 backdrop-blur-md shadow-md">
    <div class="flex items-center gap-4 text-yellow-300">
      <!-- Menu Icon -->
      <a href="{{ route('menu') }}" class="text-3xl transition duration-300 hover:text-yellow-400 hover:scale-110">&#9776;</a>
      <!-- Logo -->
      <img src="{{ asset('Images/logo yayasan.png') }}" alt="Logo Yayasan" class="w-22 h-20">
      <!-- Nama Yayasan -->
      <a href="{{ route('landing') }}" class="font-bold uppercase text-lg tracking-wide hover:text-yellow-400 transition">
        Yayasan Permata Batulicin
      </a>
    </div>

    <!-- Menu Navigasi -->
    <div class="flex gap-10 text-base font-medium text-yellow-300">
      <a href="{{ route('tentang') }}" class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Tentang Kami</a>
      <a href="{{ route('berita.public') }}" class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Berita</a>
      <a href="{{ route('kontak') }}" class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Kontak</a>
    </div>
  </nav>

  <!-- Hero Section Fullscreen dengan tombol Kembali kecil di pojok -->
  <header class="h-screen w-full bg-cover bg-center relative bg-[url('{{ asset('Images/tahfidz.png') }}')]">

    <!-- Overlay hitam transparan -->
    <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center px-6">

      <!-- Judul di tengah -->
      <h1 class="text-5xl md:text-6xl font-extrabold text-yellow-300 text-center drop-shadow-lg mb-6">
        Tahfidz Qur’an TPA Kasturi
      </h1>

      <!-- Tombol Daftar Sekarang -->
      <a href="https://wa.me/6285349994825?text=Assalamu%27alaikum%2C%20saya%20ingin%20mendaftar%20program%20Tahfidz%20Qur%27an%20di%20Yayasan%20Permata%20Batulicin.%20Mohon%20informasi%20selengkapnya." 
         target="_blank"
         class="bg-yellow-300 text-green-900 font-bold px-6 py-3 rounded-lg shadow-lg hover:bg-yellow-400 transition text-lg md:text-xl">
         Daftar Sekarang
      </a>
    </div>
  </header>

  <!-- Tentang Program -->
  <section id="tentang" class="max-w-5xl mx-auto px-6 py-16 space-y-8">
    <h2 class="text-3xl font-bold text-green-900 text-center">Tentang Program</h2>
    <p class="text-lg leading-relaxed text-gray-700 text-center">
      Program pendidikan Al-Qur’an untuk anak-anak dan remaja guna membentuk generasi berakhlak mulia
      dan cinta Al-Qur’an. Pembelajaran dilakukan dengan metode 
      <span class="font-semibold">talaqqi</span> dan <span class="font-semibold">tahsin</span>.
    </p>

    <div class="flex flex-col md:flex-row gap-8 md:gap-12 items-center justify-center">
      <div class="bg-green-100 p-6 rounded-lg shadow-md w-full md:w-1/3 text-center">
        <h3 class="text-xl font-semibold text-green-900 mb-2">Metode Talaqqi</h3>
        <p class="text-gray-700">Belajar menghafal Al-Qur’an dengan guru secara langsung.</p>
      </div>
      <div class="bg-green-100 p-6 rounded-lg shadow-md w-full md:w-1/3 text-center">
        <h3 class="text-xl font-semibold text-green-900 mb-2">Tahsin</h3>
        <p class="text-gray-700">Perbaikan tajwid dan bacaan agar sesuai aturan Al-Qur’an.</p>
      </div>
    </div>
  </section>

  <!-- Fokus Kegiatan -->
  <section id="fokus" class="bg-yellow-50 py-16">
    <div class="max-w-5xl mx-auto px-6 space-y-8">
      <h2 class="text-3xl font-bold text-green-900 text-center">Fokus Kegiatan</h2>
      <div class="grid md:grid-cols-3 gap-8 mt-8">
        <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition-transform text-center">
          <div class="text-green-900 text-4xl mb-4">📖</div>
          <h3 class="font-semibold text-xl mb-2">Menghafal Al-Qur’an</h3>
          <p class="text-gray-700">Mendorong anak-anak untuk menghafal surah-surah pilihan setiap harinya.</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition-transform text-center">
          <div class="text-green-900 text-4xl mb-4">📝</div>
          <h3 class="font-semibold text-xl mb-2">Tahsin</h3>
          <p class="text-gray-700">Perbaikan bacaan agar tajwid dan suara sesuai Al-Qur’an.</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow hover:scale-105 transition-transform text-center">
          <div class="text-green-900 text-4xl mb-4">🌿</div>
          <h3 class="font-semibold text-xl mb-2">Penguatan Akhlak</h3>
          <p class="text-gray-700">Mendidik anak agar berakhlak mulia sesuai ajaran Islam.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Kontak / Footer -->
  <footer class="bg-green-900 text-yellow-300 mt-16">
    <div class="max-w-6xl mx-auto px-6 py-6 grid md:grid-cols-4 gap-6">

        <!-- Logo & Deskripsi -->
        <div class="text-center md:text-left">
            <div class="w-28 h-28 bg-white rounded-full flex items-center justify-center mx-auto md:mx-0 mb-3 shadow-md overflow-hidden">
                <img src="{{ asset('Images/logoyayasan.png') }}" alt="Logo Yayasan" 
                     class="w-24 h-auto object-contain object-top">
            </div>
            <h2 class="text-lg font-bold mb-1">Yayasan Permata Batulicin</h2>
            <p class="text-sm text-yellow-200 leading-snug">
                Yayasan yang bergerak di bidang pendidikan, lingkungan, sosial, dan pemberdayaan masyarakat.
            </p>
        </div>

        <!-- Navigasi -->
        <div>
            <h3 class="font-semibold mb-2">Navigasi</h3>
            <ul class="space-y-1 text-sm">
                <li><a href="{{ route('landing') }}" class="hover:text-yellow-400 transition">Beranda</a></li>
                <li><a href="{{ route('tentang') }}" class="hover:text-yellow-400 transition">Tentang Kami</a></li>
                <li><a href="{{ route('berita.public') }}" class="hover:text-yellow-400 transition">Berita</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:text-yellow-400 transition">Kontak</a></li>
            </ul>
        </div>

        <!-- Kontak -->
        <div>
            <h3 class="font-semibold mb-2">Kontak</h3>
            <p class="text-sm mb-1">📍 Gn. Besar, Simpang Empat,<br>Kabupaten Tanah Bumbu, Kalimantan Selatan</p>
            <p class="text-sm mb-1">📞 0853-4999-4825</p>
            <p class="text-sm">✉️ info@yayasanpermatabatulicin.org</p>
        </div>

        <!-- Maps -->
    <div>
        <h3 class="font-semibold mb-2">Lokasi</h3>
        <div class="relative w-full h-40 md:h-48 rounded-lg overflow-hidden shadow-md transition transform hover:scale-105 duration-300">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.882409180543!2d116.009747!3d-3.390694!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de8b500551d6723%3A0x95628482aa294e99!2sBatulicin%20Community%20Center%20(BCC)!5e0!3m2!1sid!2sid!4v1692200000000!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0; border-radius: 0.75rem;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <!-- Overlay Link -->
            <a href="https://www.google.com/maps/place/Batulicin+Community+Center+(BCC)/@-3.390694,116.0129764,17z/data=!4m6!3m5!1s0x2de8b500551d6723:0x95628482aa294e99!8m2!3d-3.390694!4d116.0129764!16s%2Fg%2F11xcqfnccs" 
                target="_blank" 
                rel="noopener noreferrer"
                class="absolute inset-0">
                <span class="sr-only">Lihat di Google Maps</span>
            </a>
        </div>
    </div>

    </div>
    <div class="border-t border-yellow-400 text-center text-sm text-yellow-200 py-3 mt-4">
    <p>
        &copy; 2025 Yayasan Permata Batulicin. Semua Hak Dilindungi. <br>
        Website dibuat oleh <span class="font-semibold text-yellow-400">Ilman Nafian</span>
    </p>
    </div>
</footer>

</body>
</html>

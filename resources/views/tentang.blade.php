<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Yayasan Permata Batulicin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans leading-relaxed text-gray-900">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full z-50 flex items-center justify-between px-10 py-6 
        bg-gradient-to-b from-green-900 to-green-900 backdrop-blur-md shadow-md">
        <div class="flex items-center gap-4 text-yellow-300">
            <!-- Menu Icon -->
            <a href="{{ route('menu') }}" 
               class="text-3xl transition duration-300 hover:text-yellow-400 hover:scale-110">
                &#9776;
            </a>

            <!-- Logo -->
            <img src="{{ asset('Images/logo yayasan.png') }}" alt="Logo Yayasan" class="w-22 h-20">

            <!-- Nama Yayasan -->
            <a href="{{ route('landing') }}" 
                class="font-bold uppercase text-lg tracking-wide hover:text-yellow-400 transition">
                Yayasan Permata Batulicin
            </a>
        </div>

        <!-- Menu Navigasi -->
        <div class="flex gap-10 text-base font-medium text-yellow-300">
            <a href="{{ route('tentang') }}" 
               class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">
               Tentang Kami
            </a>
            <a href="{{ route('berita.public') }}" 
               class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">
               Berita
            </a>
            <a href="{{ route('kontak') }}" 
               class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">
               Kontak
            </a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="relative bg-green-900 text-white py-28 text-center mt-[88px]">
        <h1 class="text-4xl md:text-5xl font-bold">Tentang Kami</h1>
        <p class="mt-4 text-lg">Profil singkat Yayasan Permata Batulicin</p>
    </section>

    <!-- PROFIL YAYASAN -->
    <section class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <img src="{{ asset('Images/logoyayasan.png') }}" alt="Logo Yayasan"
                 class="w-64 mx-auto md:mx-0">
        </div>
        <div>
            <h2 class="text-3xl font-bold text-green-800 mb-4">Profil Yayasan</h2>
            <p class="mb-4">
                Yayasan Permata Batulicin adalah organisasi sosial yang bergerak di bidang pendidikan,
                lingkungan, pemberdayaan masyarakat, serta UMKM. Kami hadir untuk memberikan kontribusi nyata
                bagi masyarakat Batulicin dan sekitarnya.
            </p>
            <p>
                Dengan semangat gotong royong dan kebersamaan, yayasan ini berkomitmen untuk meningkatkan
                kualitas hidup masyarakat melalui berbagai program dan kegiatan yang berkelanjutan.
            </p>
        </div>
    </section>

    <!-- VISI & MISI -->
    <section class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-green-800 mb-8 text-center">Visi & Misi</h2>
            <div class="grid md:grid-cols-2 gap-10">
                <!-- Visi -->
                <div class="bg-green-100 p-8 rounded-2xl shadow-md">
                    <h3 class="text-xl font-semibold mb-4">Visi</h3>
                    <p>
                        Menjadi yayasan yang mampu menciptakan masyarakat yang mandiri, berdaya saing,
                        dan peduli terhadap lingkungan serta pendidikan.
                    </p>
                </div>
                <!-- Misi -->
                <div class="bg-green-100 p-8 rounded-2xl shadow-md">
                    <h3 class="text-xl font-semibold mb-4">Misi</h3>
                    <ul class="list-disc list-inside space-y-2">
                        <li>Meningkatkan akses pendidikan untuk anak-anak.</li>
                        <li>Mendorong pelestarian lingkungan hidup.</li>
                        <li>Mengembangkan potensi UMKM lokal.</li>
                        <li>Memberikan dukungan sosial kepada masyarakat.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>


    <!-- KONTAK -->
    <section class="bg-green-900 text-white py-16">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
         <div class="relative transition transform hover:scale-105 duration-300">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.882409180543!2d116.009747!3d-3.390694!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de8b500551d6723%3A0x95628482aa294e99!2sBatulicin%20Community%20Center%20(BCC)!5e0!3m2!1sid!2sid!4v1692200000000!5m2!1sid!2sid" 
                width="100%" 
                height="350" 
                style="border:0; border-radius: 1rem;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

    <!-- Overlay Link (klik arahkan ke Maps asli) -->
        <a href="https://www.google.com/maps/place/Batulicin+Community+Center+(BCC)/@-3.390694,116.0129764,17z/data=!4m6!3m5!1s0x2de8b500551d6723:0x95628482aa294e99!8m2!3d-3.390694!4d116.0129764!16s%2Fg%2F11xcqfnccs" 
            target="_blank" 
            rel="noopener noreferrer"
            class="absolute inset-0">
            <span class="sr-only">Lihat di Google Maps</span>
        </a>
    </div>


            <!-- Alamat & Kontak -->
             <div class="text-center md:text-left">
            <h2 class="text-2xl font-semibold mb-4">Hubungi Kami</h2>
            <p class="mb-4">
                <strong>Alamat:</strong><br>
                Batulicin Community Center (BCC)<br>
                J257+P5H, Gn. Besar, Kec. Simpang Empat,<br>
                Kabupaten Tanah Bumbu, Kalimantan Selatan
            </p>
            <a href="{{ route('kontak') }}"
               class="px-6 py-3 bg-yellow-400 text-green-900 font-semibold rounded-xl shadow-md hover:bg-yellow-300 transition">
                Kontak Kami
            </a>
        </div>
        </div>
    </section>

</body>
<!-- FOOTER -->
<footer class="bg-green-900 text-yellow-300 mt-16">
    <div class="max-w-6xl mx-auto px-6 py-6 grid md:grid-cols-3 gap-6">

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
    </div>

    <!-- Credit -->
     <div class="border-t border-yellow-400 text-center text-sm text-yellow-200 py-3 mt-4">
    <p>
        &copy; 2025 Yayasan Permata Batulicin. Semua Hak Dilindungi. <br>
        Website dibuat oleh <span class="font-semibold text-yellow-400">Ilman Nafian</span>
    </p>
    </div>
</footer>
</html>

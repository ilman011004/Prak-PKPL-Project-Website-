<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yayasan Permata Batulicin</title>

    <!-- Import Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                },
            },
        }
    </script>
</head>
<body class="font-sans bg-white text-gray-900">


<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 bg-green-900/30 backdrop-blur-md shadow-md">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-4 sm:px-6 md:px-10 py-4">
        <div class="flex items-center gap-3 sm:gap-4 text-yellow-300">
            <a href="{{ route('menu') }}" class="text-2xl sm:text-3xl transition duration-300 hover:text-yellow-400 hover:scale-110 relative z-10">&#9776;</a>
            <div class="relative w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20 flex items-center justify-center">
                <div class="absolute inset-0 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.15),transparent,transparent)]"></div>
                <img src="{{ asset('Images/logoyayasan.png') }}" alt="Logo Yayasan" class="w-full h-full relative z-10">
            </div>

            <span class="font-bold uppercase text-xs sm:text-sm md:text-lg tracking-wide hidden sm:block relative z-10">Yayasan Permata Batulicin</span>
        </div>
        <div class="flex gap-3 sm:gap-4 md:gap-6 text-xs sm:text-sm md:text-base font-medium text-yellow-300">
            <a href="{{ route('tentang') }}" class="px-2 sm:px-3 md:px-4 py-1 sm:py-2 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Tentang Kami</a>
            <a href="{{ route('berita.public') }}" class="px-2 sm:px-3 md:px-4 py-1 sm:py-2 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Berita</a>
            <a href="{{ route('kontak') }}" class="px-2 sm:px-3 md:px-4 py-1 sm:py-2 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Kontak</a>
        </div>
    </div>
</nav>








<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<section class="relative h-[850px] text-center text-white overflow-hidden font-[Poppins] select-none">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('Images/FotoDepan.png') }}" alt="Header" 
             class="w-full h-full object-cover object-center">
        <!-- Overlay gelap -->
        <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <!-- Teks di atas -->
    <div class="relative z-10 px-4 pt-56 md:pt-64 text-center"> 
        <p class="text-base md:text-lg text-yellow-400 font-medium drop-shadow-md font-[Poppins] animate-fadeInDown mb-3">
            The Best Learning Batulicin Community Center
        </p>
    <h1 class="text-4xl md:text-6xl font-extrabold text-white drop-shadow-lg tracking-wide font-[Poppins] animate-fadeInUp leading-tight mb-2">
        Welcome The Next Generation
    </h1>
        <p class="text-2xl md:text-4xl font-bold text-white drop-shadow-md font-[Poppins] animate-fadeInUp leading-snug">
            Education & Learning Providing System
        </p>
    </div>
</section>


<style>
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 1.2s ease-out forwards;
}
</style>


<!-- TENTANG -->
<section class="flex flex-col md:flex-row items-center gap-8 md:gap-12 px-6 md:px-16 py-12 md:py-20 bg-white">
    <div class="flex gap-6 md:gap-8 items-start">
        <div class="bg-yellow-300 h-65 w-56 md:h-80 md:w-65 flex items-center justify-center mt-4 md:mt-6 overflow-hidden rounded-lg shadow-md">
            <img src="{{ asset('Images/peresmianSalut.jpg') }}" 
                 alt="Foto 1" 
                 class="h-full w-full object-cover">
        </div>
        <div class="bg-yellow-300 h-75 w-56 md:h-80 md:w-65 flex items-center justify-center overflow-hidden rounded-lg shadow-md">
            <img src="{{ asset('Images/salut.jpg') }}" 
                 alt="Foto 2" 
                 class="h-full w-full object-cover">
        </div>
    </div>
    <div class="md:w-2/3 mt-8 md:mt-0">
        <h2 class="text-xl md:text-3xl lg:text-4xl font-extrabold leading-snug md:leading-tight mb-4 md:mb-8 text-green-900 tracking-wide font-serif">
            Memberdayakan Hari Ini, <br>Membangun Masa Depan Mandiri
        </h2>
        <p class="text-gray-700 leading-relaxed text-justify text-sm md:text-base lg:text-lg">
            Yayasan PERMATA (Pemberdayaan Masyarakat Tambang) Batulicin, lembaga nirlaba yang didirikan sebagai wujud 
            komitmen PT Arutmin Indonesia – Tambang Batulicin terhadap pembangunan berkelanjutan. Kami fokus memberdayakan 
            masyarakat melalui program strategis di bidang pendidikan, ekonomi, kesehatan, lingkungan, dan sosial.
            Bersama para mitra, kami berupaya menciptakan perubahan nyata dan membangun fondasi kemandirian yang akan terus tumbuh bahkan pascatambang, demi mewujudkan masa depan yang lebih sejahtera bagi generasi mendatang.
        </p>
    </div>
</section>



<!-- PROGRAM -->
<!-- PROGRAM -->
<section class="bg-green-900 text-white px-6 md:px-12 py-16 mt-16 md:mt-20 mb-16 md:mb-20">
    <h2 class="font-bold text-4xl md:text-3xl text-yellow-300 text-center tracking-wide pt-4 pb-8 md:pb-10">
        Program Pengembangan dan Pemberdayaan <br>Masyarakat Tambang Batulicin</br>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-12 mt-4">
        
        <!-- Tahfidz -->
        <div class="group cursor-pointer flex flex-col items-center text-center">
            <div class="overflow-hidden rounded-xl shadow-lg w-full">
                <img src="{{ asset('Images/tahfidz.png') }}" 
                     class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
            <div class="mt-6 w-full">
                <div class="border-t-4 border-yellow-300 w-0 group-hover:w-20 mx-auto transition-all duration-500 mb-4"></div>
                <h3 class="font-bold text-2xl mb-3 transition-colors duration-300 group-hover:text-yellow-300">
                    Tahfidz Qur’an TPA Kasturi
                </h3>
                <p class="text-lg mb-5 text-gray-200 leading-relaxed">
                    Program pendidikan Al-Qur’an untuk anak-anak dan remaja guna membentuk generasi berakhlak mulia dan cinta Al-Qur’an.
                </p>
                <a href="{{ route('program.tahfidz') }}" class="text-yellow-300 font-semibold hover:underline">Read More</a>
            </div>
        </div>

        <!-- Supercamp -->
        <div class="group cursor-pointer flex flex-col items-center text-center">
            <div class="overflow-hidden rounded-xl shadow-lg w-full">
                <img src="{{ asset('Images/komputer.jpg') }}" alt="Supercamp Komputer" 
                     class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
            <div class="mt-6 w-full">
                <div class="border-t-4 border-yellow-300 w-0 group-hover:w-20 mx-auto transition-all duration-500 mb-4"></div>
                <h3 class="font-bold text-2xl mb-3 transition-colors duration-300 group-hover:text-yellow-300">
                    Supercamp “Komputer”
                </h3>
                <p class="text-lg mb-5 text-gray-200 leading-relaxed">
                    Pelatihan intensif keterampilan komputer untuk meningkatkan kemampuan teknologi masyarakat lokal.
                </p>
                <a href="{{ route('program.supercamp') }}" class="text-yellow-300 font-semibold hover:underline">Read More</a>
            </div>
        </div>

        <!-- English -->
        <div class="group cursor-pointer flex flex-col items-center text-center">
            <div class="overflow-hidden rounded-xl shadow-lg w-full">
                <img src="{{ asset('Images/inggris.jpg') }}" alt="BCC English Class" 
                     class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
            <div class="mt-6 w-full">
                <div class="border-t-4 border-yellow-300 w-0 group-hover:w-20 mx-auto transition-all duration-500 mb-4"></div>
                <h3 class="font-bold text-2xl mb-3 transition-colors duration-300 group-hover:text-yellow-300">
                    BCC English Class
                </h3>
                <p class="text-lg mb-5 text-gray-200 leading-relaxed">
                    Kelas bahasa Inggris untuk meningkatkan kemampuan komunikasi global bagi generasi muda Batulicin.
                </p>
                <a href="{{ route('program.english') }}" class="text-yellow-300 font-semibold hover:underline">Read More</a>
            </div>
        </div>

    </div>
</section>

<!-- BERITA -->
<section class="p-8">
    <h2 class="font-bold text-3xl mb-8 text-green-900 text-center">Berita Terkini</h2>

    <!-- Slider Container -->
    <div class="relative overflow-hidden">
        <div id="newsSlider" class="flex transition-transform duration-500">
            @forelse($berita as $item)
            <!-- Card Berita -->
            <div class="flex-shrink-0 w-full sm:w-1/2 md:w-1/3 p-3">
                <a href="{{ route('berita.public.show', $item) }}" class="group block bg-white rounded-lg shadow-lg h-96 overflow-hidden hover:shadow-xl transition-shadow duration-300 focus:outline-none focus:ring-2 focus:ring-green-500 border border-gray-200">
                    @php $gambar = $item->gambar ? asset('storage/' . $item->gambar) : asset('Images/no-image.svg'); @endphp
                    <div class="h-56 overflow-hidden">
                        <img src="{{ $gambar }}" 
                             alt="{{ $item->judul }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg mb-3 line-clamp-2 text-green-900 group-hover:text-green-700 transition">{{ Str::limit($item->judul, 60) }}</h3>
                        <p class="text-sm text-gray-600 flex-1 mb-4 line-clamp-1">{{ Str::limit(strip_tags($item->isi), 80) }}</p>
                        <div class="flex justify-between items-center text-sm">
                            <small class="text-gray-500">{{ $item->created_at->format('d M Y') }}</small>
                            <span class="text-green-900 group-hover:text-green-700 font-semibold inline-flex items-center gap-1">Baca Selengkapnya <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></span>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="flex-shrink-0 w-full p-4">
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl shadow-lg h-96 flex flex-col items-center justify-center relative overflow-hidden border border-gray-200">
                    <div class="absolute top-4 right-4 w-16 h-16 bg-green-200/30 rounded-full animate-pulse"></div>
                    <div class="absolute bottom-4 left-4 w-12 h-12 bg-green-200/20 rounded-full animate-pulse delay-300"></div>
                    <div class="absolute top-1/2 left-8 w-8 h-8 bg-green-200/25 rounded-full animate-pulse delay-500"></div>
                    
                    <!-- Main content -->
                    <div class="text-center z-10 px-6">
                        <!-- Icon -->
                        <div class="mb-6 flex justify-center">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center border-2 border-green-200">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="text-xl font-bold text-green-900 mb-3 tracking-wide">
                            Berita Segera Hadir!
                        </h3>
                        
                        <!-- Description -->
                        <p class="text-sm text-gray-600 leading-relaxed mb-4 max-w-sm mx-auto">
                            Kami sedang menyiapkan berita terbaru tentang program dan kegiatan 
                            Yayasan Permata Batulicin untuk Anda.
                        </p>
                        
                        <div class="flex items-center justify-center text-xs text-green-600/80">
                            <svg class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span class="font-medium">Tunggu update selanjutnya...</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Tombol Navigasi -->
        @if($berita->count() > 3)
        <button id="prevBtn" class="absolute top-1/2 left-2 -translate-y-1/2 bg-green-900 text-white p-3 rounded-full shadow-lg hover:bg-green-800 transition-colors duration-300 z-10">
            &#10094;
        </button>
        <button id="nextBtn" class="absolute top-1/2 right-2 -translate-y-1/2 bg-green-900 text-white p-3 rounded-full shadow-lg hover:bg-green-800 transition-colors duration-300 z-10">
            &#10095;
        </button>
        @endif
    </div>

    @if($berita->count() > 0)
    <div class="text-center mt-8">
        <a href="{{ route('berita.public') }}" class="inline-flex items-center px-8 py-4 bg-green-900 text-white font-semibold rounded-lg hover:bg-green-800 transition-colors duration-300 shadow-lg">
            <span>Lihat Semua Berita</span>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </a>
    </div>
    @endif
</section>

<!-- Script Slider -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById("newsSlider");
        const prevBtn = document.getElementById("prevBtn");
        const nextBtn = document.getElementById("nextBtn");

        if (!slider) return;

        let scrollAmount = 0;
        let cardWidth = 0;
        let visibleCards = 1;
        let totalCards = slider.children.length;
        let maxScroll = 0;

        // Function to calculate dimensions
        function calculateDimensions() {
            if (slider.children.length === 0) return;
            
            cardWidth = slider.children[0]?.offsetWidth || 0;
            const containerWidth = slider.parentElement.offsetWidth;
            
            // Calculate visible cards based on screen size
            if (window.innerWidth >= 768) { // md breakpoint
                visibleCards = 3;
            } else if (window.innerWidth >= 640) { // sm breakpoint
                visibleCards = 2;
            } else {
                visibleCards = 1;
            }
            
            maxScroll = Math.max(0, (totalCards - visibleCards) * cardWidth);
        }

        // Update button visibility and state
        function updateButtons() {
            if (!prevBtn || !nextBtn) return;
            
            // With looping, buttons are always active
            if (totalCards > visibleCards) {
                prevBtn.style.opacity = '1';
                nextBtn.style.opacity = '1';
                prevBtn.disabled = false;
                nextBtn.disabled = false;
            } else {
                // Hide buttons if all items are visible
                prevBtn.style.opacity = '0.3';
                nextBtn.style.opacity = '0.3';
                prevBtn.disabled = true;
                nextBtn.disabled = true;
            }
        }

        // Initialize dimensions
        calculateDimensions();

       // Next button event - with looping
if (nextBtn) {
    nextBtn.addEventListener("click", () => {
        if (scrollAmount < maxScroll) {
            scrollAmount = Math.min(scrollAmount + cardWidth, maxScroll);
        } else {
            // Loop back to beginning
            scrollAmount = 0;
        }
        slider.style.transform = `translateX(-${scrollAmount}px)`; // ✅ pakai backtick
        updateButtons();
    });
}


if (prevBtn) {
    prevBtn.addEventListener("click", () => {
        if (scrollAmount > 0) {
            scrollAmount = Math.max(scrollAmount - cardWidth, 0);
        } else {
            // Loop to end
            scrollAmount = maxScroll;
        }
        slider.style.transform = `translateX(-${scrollAmount}px)`; // ✅ pakai backtick
        updateButtons();
    });
}


window.addEventListener('resize', () => {
    calculateDimensions();
    scrollAmount = Math.min(scrollAmount, maxScroll);
    slider.style.transform = `translateX(-${scrollAmount}px)`; // ✅ pakai backtick
    updateButtons();
});

        updateButtons();
    });
</script>

<!-- FOTO BERSAMA -->
<section class="relative h-[400px] md:h-[500px] flex items-center justify-center overflow-hidden">
    <img src="{{ asset('Images/bersama.jpg') }}" 
         alt="Foto Bersama"
         class="absolute inset-0 w-full h-full object-cover object-[center_85%] scale-105 transition-transform duration-700 hover:scale-110">

    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 text-center px-6 animate-fadeIn">
        <h2 class="text-4xl md:text-5xl font-bold text-yellow-300 drop-shadow-lg mb-4">
            Kebersamaan Membangun Kekuatan
        </h2>
        <p class="text-xl md:text-2xl text-white italic max-w-3xl mx-auto drop-shadow-md">
            “Bersama kita bisa, bersama kita kuat, dan bersama kita wujudkan masa depan yang lebih baik.”
        </p>
    </div>
</section>

<style>
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 1.2s ease-out forwards;
}
</style>


<!-- FOOTER -->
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
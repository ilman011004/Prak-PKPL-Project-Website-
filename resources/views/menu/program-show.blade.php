<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $program->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-gray-50">

    <!-- Navbar -->
    <header class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <!-- Logo / Brand -->
        <a href="{{ route('menu') }}" class="text-xl font-bold text-[#006d9d]">
            Batulicin Community Center
        </a>

        <!-- Navigation -->
        <nav class="hidden md:flex">
            <ul class="flex space-x-6">
                <li>
                    <a href="{{ route('landing') }}" class="text-gray-700 hover:text-[#006d9d] transition">
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="#program" class="text-gray-700 hover:text-[#006d9d] transition">
                        Berita
                    </a>
                </li>
                <li>
                    <a href="#footer" class="text-gray-700 hover:text-[#006d9d] transition">
                        Kontak
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>

    <!-- Wrapper -->
    <div class="max-w-6xl mx-auto px-6 py-10">

        <!-- Tombol Kembali -->
        <a href="{{ route('menu') }}" 
           class="text-[#006d9d] hover:underline flex items-center mb-6">
            ← Kembali ke Daftar
        </a>

        <!-- Bagian Utama (Info + Foto) -->
        <div id="program" class="grid md:grid-cols-2 gap-12 items-start">
            
            <!-- Info Program -->
            <div>
                <h1 class="text-4xl font-extrabold text-[#006d9d] mb-4">
                    {{ $program->title }}
                </h1>

                <p class="text-sm text-gray-500 mb-3">
                    Kategori: 
                    <span class="font-semibold">
                        {{ $program->category->name ?? '-' }}
                    </span>
                </p>

                <p class="text-gray-700 leading-relaxed mb-6 text-justify">
                    {{ $program->description ?? 'Belum ada deskripsi untuk program ini.' }}
                </p>

                <div class="flex flex-wrap gap-2">
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Diposting: {{ $program->created_at->format('d M Y') }}
                    </span>
                    <span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                        Update: {{ $program->updated_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            <!-- Gambar Utama -->
            <div class="flex justify-center">
                @if($program->image)
                    <img src="{{ asset('storage/'.$program->image) }}" 
                         alt="{{ $program->title }}" 
                         class="w-full max-w-lg h-[350px] object-cover rounded-xl shadow-md">
                @else
                    <div class="w-full max-w-lg h-[350px] flex items-center justify-center bg-gray-200 rounded-xl text-gray-500">
                        FOTO
                    </div>
                @endif
            </div>
        </div>

        <!-- Foto Kegiatan -->
        <div id="foto" class="mt-16">
            <h2 class="text-2xl font-semibold mb-6 text-[#006d9d]">📸 Foto Kegiatan</h2>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($program->fotos as $foto)
                    <div class="rounded-lg overflow-hidden bg-white shadow hover:shadow-lg transition">
                        <img src="{{ asset('storage/'.$foto->image) }}" 
                             alt="Foto kegiatan" 
                             class="h-40 w-full object-cover">
                        @if($foto->caption)
                            <div class="p-3 text-sm text-gray-600">
                                {{ $foto->caption }}
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada foto kegiatan untuk program ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Program Lainnya -->
        <div id="lainnya" class="mt-16">
            <h2 class="text-2xl font-semibold mb-6 text-[#006d9d]">📌 Program Lainnya</h2>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($otherPrograms as $other)
                    <a href="{{ route('programs.show', $other->id) }}"
                       class="block bg-white rounded-lg shadow p-4 hover:shadow-lg hover:scale-105 transform transition duration-300">
                        
                        @if($other->image)
                            <img src="{{ asset('storage/'.$other->image) }}" 
                                 alt="{{ $other->title }}" 
                                 class="h-32 w-full object-cover rounded mb-3">
                        @else
                            <div class="h-32 w-full bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-500">
                                FOTO
                            </div>
                        @endif

                        <h3 class="font-semibold text-gray-800 line-clamp-1">
                            {{ $other->title }}
                        </h3>
                        <p class="text-sm text-gray-500 line-clamp-2">
                            {{ $other->description }}
                        </p>
                    </a>
                @empty
                    <p class="text-gray-500">Belum ada program lainnya dalam kategori ini.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Footer -->
   <footer class="bg-[#006d9d] text-white mt-16">
    <div class="max-w-6xl mx-auto px-6 py-6 grid md:grid-cols-4 gap-6">

      <!-- Logo & Deskripsi -->
<div class="text-center md:text-left">
    <img src="{{ asset('Images/logoyayasan.png') }}" 
         alt="Logo Yayasan" 
         class="w-28 h-auto mx-auto md:mx-0 mb-3 object-contain object-top">

    <h2 class="text-lg font-bold mb-1">Yayasan Permata Batulicin</h2>
    <p class="text-sm text-white leading-snug">
        Yayasan yang bergerak di bidang pendidikan, lingkungan, sosial, dan pemberdayaan masyarakat.
    </p>
</div>
        <!-- Navigasi -->
        <div>
            <h3 class="font-semibold mb-2 text-white">Navigasi</h3>
            <ul class="space-y-1 text-sm">
                <li><a href="{{ route('landing') }}" class="hover:text-yellow-300 transition">Beranda</a></li>
                <li><a href="{{ route('tentang') }}" class="hover:text-yellow-300 transition">Tentang Kami</a></li>
                <li><a href="{{ route('berita.public') }}" class="hover:text-yellow-300 transition">Berita</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:text-yellow-300 transition">Kontak</a></li>
            </ul>
        </div>

        <!-- Kontak -->
        <div>
            <h3 class="font-semibold mb-2 text-white">Kontak</h3>
            <p class="text-sm mb-1">📍 Gn. Besar, Simpang Empat,<br>Kabupaten Tanah Bumbu, Kalimantan Selatan</p>
            <p class="text-sm mb-1">📞 0853-4999-4825</p>
            <p class="text-sm">✉️ info@yayasanpermatabatulicin.org</p>
        </div>

        <!-- Maps -->
        <div>
            <h3 class="font-semibold mb-2 text-white">Lokasi</h3>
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
    <div class="border-t border-[#00567d] text-center text-sm text-blue-100 py-3 mt-4">
        <p>
            &copy; 2025 Yayasan Permata Batulicin. Semua Hak Dilindungi. <br>
            Website dibuat oleh <span class="font-semibold text-yellow-300">Ilman Nafian</span>
        </p>
    </div>
</footer>

</body>
</html>

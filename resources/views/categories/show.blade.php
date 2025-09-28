@extends('layouts.app')

@section('title', $category->name)

@section('content')
<body class="font-sans bg-gray-50 text-gray-800">

    <!-- Header -->
    <header class="flex items-center justify-between px-6 py-4 bg-white shadow-md">
        <h1 class="text-lg font-bold text-[#006d9d]">{{ $category->name }}</h1>
        <div class="flex gap-10 text-base font-medium text-[#006d9d]">
            <a href="#" class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Berita</a>
            <a href="#" class="px-6 py-3 rounded hover:bg-yellow-400 hover:text-green-900 transition font-semibold">Kontak</a>
        </div>
    </header>

    <!-- Tombol kembali -->
    <div class="pl-6 mt-6">
        <a href="{{ route('menu') }}" 
           class="inline-flex items-center gap-2 text-[#006d9d] hover:underline text-sm font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    <!-- Konten -->
    <main class="max-w-6xl mx-auto px-6 py-10">
        <!-- Profil Logo + Deskripsi -->
        <section class="flex flex-col md:flex-row items-center md:items-center gap-20 mb-14">
            <!-- Deskripsi -->
            <div class="flex-1 flex flex-col justify-center">
                <h2 class="text-[#006d9d] text-xl mb-2 font-semibold">PROFILE</h2>
                <h3 class="text-[#006d9d] text-3xl mb-10 font-bold">{{ $category->name }}</h3>
                <p class="text-gray-700 leading-relaxed text-justify">
                    {{ $category->description ?? 'Belum ada deskripsi kategori ini.' }}
                </p>
            </div>

            <!-- Logo -->
            @if($category->image)
            <div class="flex-shrink-0 w-64 h-64 rounded-full flex items-center justify-center shadow-md overflow-hidden">
                <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
            </div>
            @endif
        </section>

        <!-- Foto Bersama (Swiper Slider) -->
        @if($category->gallery && count($category->gallery) > 0)
        <div class="swiper mySwiper mb-20 relative">
            <div class="swiper-wrapper">
                @foreach($category->gallery as $photo)
                <div class="swiper-slide">
                    <img src="{{ asset('storage/'.$photo) }}" 
                         alt="Foto {{ $category->name }}" 
                         class="w-full h-[550px] object-cover rounded-lg shadow-md">
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
        @endif

        <!-- Fasilitas -->
        @if($category->facilities && count($category->facilities) > 0)
        <section class="mb-14">
            <h3 class="text-2xl font-semibold text-[#006d9d] mb-6">Fasilitas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($category->facilities as $facility)
                    <div class="bg-gray-200 h-40 rounded-lg flex items-center justify-center shadow-md text-[#006d9d] font-semibold">
                        {{ $facility }}
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Program -->
        <section>
            <h3 class="text-2xl font-semibold text-[#006d9d] mb-6">Program</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($programs as $program)
                    <div class="bg-white p-5 rounded-xl shadow-md hover:shadow-lg transition">
                        @if($program->image)
                            <div class="w-full h-32 flex items-center justify-center rounded-md mb-4 overflow-hidden">
                                <img src="{{ asset('storage/'.$program->image) }}" 
                                     class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="bg-blue-100 w-full h-32 flex items-center justify-center rounded-md mb-4 text-[#006d9d] font-semibold">
                                FOTO
                            </div>
                        @endif
                        <p class="font-semibold text-center mb-3 text-[#006d9d]">{{ $program->title }}</p>
                        <a href="{{ route('programs.show', $program) }}" 
                           class="block w-full text-center bg-[#006d9d] text-white px-4 py-2 rounded-full shadow hover:bg-blue-500 transition">
                            Readmore
                        </a>
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada program untuk kategori ini.</p>
                @endforelse
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#006d9d] py-6 mt-16 text-white text-center font-semibold">
        &copy; {{ date('Y') }} {{ $category->name }}
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
    </script>

</body>
@endsection

<div class="bg-white p-4 sm:p-6 lg:p-8 rounded-xl shadow-md">
    <!-- Nama Kategori -->
    <h2 class="text-[#006d9d] text-2xl sm:text-3xl mb-3 sm:mb-4 font-bold">
        {{ $cat->name }}
    </h2>

    <!-- Deskripsi kategori (diisi admin lewat CRUD) -->
    <p class="text-black text-sm sm:text-base lg:text-lg leading-relaxed mb-4 sm:mb-5">
        {{ $cat->description && $cat->description !== '' ? $cat->description : 'Belum ada deskripsi.' }}
    </p>

    <!-- Daftar Program (klik langsung ke detail program) -->
    <div class="border-t border-gray-300 pt-3 sm:pt-4">
        @forelse($cat->programs as $program)
            <a href="{{ route('programs.show', $program) }}" 
               class="block text-[#006d9d] text-sm sm:text-base mb-1.5 sm:mb-2 font-medium hover:underline">
                {{ $program->title }} →
            </a>
        @empty
            <p class="text-gray-500 text-xs sm:text-sm">Belum ada program.</p>
        @endforelse
    </div>
</div>

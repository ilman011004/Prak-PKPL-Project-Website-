<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Semua Berita - Yayasan Permata Batulicin</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
	<script>
		tailwind.config = { theme: { extend: { fontFamily: { sans: ['Poppins','sans-serif'] } } } }
	</script>
	<style>
		@keyframes fadeIn {0%{opacity:0;transform:translateY(20px)}100%{opacity:1;transform:translateY(0)}}
		.animate-fadeIn{animation:fadeIn 0.8s ease-out both}
		.line-clamp-3{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
	</style>
</head>
<body class="font-sans bg-white text-gray-900 min-h-screen flex flex-col">

	<!-- NAVBAR removed as requested -->

	<!-- HEADER -->
	<header class="relative h-64 md:h-72 flex items-center justify-center text-center text-white overflow-hidden">
		<img src="{{ asset('Images/navbar.png') }}" alt="Header" class="absolute inset-0 w-full h-full object-cover object-center">
		<div class="absolute inset-0 bg-black/50"></div>
		<div class="relative z-10 px-4 animate-fadeIn flex flex-col items-center">
			<h1 class="text-4xl md:text-5xl font-extrabold mb-2 text-yellow-300 tracking-wide">Semua Berita</h1>
			<p class="text-white text-lg md:text-xl mb-6">Informasi terbaru dari program & kegiatan</p>
			<a href="{{ url('/') }}" class="inline-block px-6 py-3 bg-green-900/80 hover:bg-green-900 text-yellow-300 font-semibold rounded-md border border-yellow-300 transition shadow">
				Kembali ke Halaman Awal
			</a>
		</div>
	</header>

	<!-- CONTENT -->
	<main class="flex-1 px-6 md:px-12 lg:px-16 py-10" id="berita">
		@if($berita->count())
			<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
				@foreach($berita as $item)
					<article class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group flex flex-col overflow-hidden border border-gray-200 transform hover:-translate-y-2">
						<div class="relative h-56 w-full overflow-hidden">
							@if($item->gambar)
								<img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
							@else
								<img src="{{ asset('Images/no-image.svg') }}" alt="No image" class="w-full h-full object-cover p-6 bg-gray-100">
							@endif
						</div>
						<div class="p-6 flex flex-col flex-1">
							<h2 class="font-bold text-xl mb-3 leading-tight text-green-900 group-hover:text-green-700 transition">{{ $item->judul }}</h2>
							<p class="text-base text-gray-600 line-clamp-3 mb-4 leading-relaxed">{{ Str::limit(strip_tags($item->isi), 140) }}</p>
							<div class="mt-auto flex items-center justify-between text-base">
								<span class="text-gray-500 font-medium">{{ $item->created_at->format('d M Y') }}</span>
								<a href="{{ route('berita.public.show', $item) }}" class="inline-flex items-center gap-2 font-semibold text-green-900 group-hover:text-green-700 transition">
									Baca Selengkapnya <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
								</a>
							</div>
						</div>
					</article>
				@endforeach
			</div>

			<!-- Pagination -->
			<div class="mt-12">
				{{ $berita->onEachSide(1)->links('pagination::tailwind') }}
			</div>
		@else
			<div class="text-center py-24">
				<div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl shadow-xl h-96 flex flex-col items-center justify-center relative overflow-hidden border border-gray-200 max-w-md mx-auto">
					<!-- Decorative elements -->
					<div class="absolute top-6 right-6 w-20 h-20 bg-green-200/30 rounded-full animate-pulse"></div>
					<div class="absolute bottom-6 left-6 w-16 h-16 bg-green-200/20 rounded-full animate-pulse delay-300"></div>
					<div class="absolute top-1/2 left-10 w-12 h-12 bg-green-200/25 rounded-full animate-pulse delay-500"></div>
					
					<!-- Main content -->
					<div class="text-center z-10 px-8">
						<!-- Icon -->
						<div class="mb-8 flex justify-center">
							<div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center border-2 border-green-200">
								<svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
								</svg>
							</div>
						</div>
						
						<!-- Title -->
						<h2 class="text-2xl font-bold text-green-900 mb-4 tracking-wide">Belum ada berita</h2>
						
						<!-- Description -->
						<p class="text-base text-gray-600 leading-relaxed mb-6">Silakan kembali lagi nanti untuk informasi terbaru.</p>
						
						<!-- Button -->
						<a href="{{ url('/') }}" class="inline-flex items-center px-8 py-4 bg-green-900 text-white font-semibold rounded-xl hover:bg-green-800 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
							<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
							</svg>
							Kembali ke Beranda
						</a>
					</div>
				</div>
			</div>
		@endif
	</main>

	<!-- FOOTER -->
	<footer class="bg-green-800 text-center text-yellow-300 p-4 text-sm mt-12">
		&copy; 2025 Yayasan Permata Batulicin. Semua Hak Dilindungi.
	</footer>

</body>
</html>
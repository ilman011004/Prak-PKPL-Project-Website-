<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $berita->judul }} - Yayasan Permata Batulicin</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
	<script>
		tailwind.config = { theme: { extend: { fontFamily: { sans: ['Poppins','sans-serif'] } } } }
	</script>
	<style>
		@keyframes fadeIn {0%{opacity:0;transform:translateY(20px)}100%{opacity:1;transform:translateY(0)}}
		.animate-fadeIn{animation:fadeIn 0.9s ease-out both}
		.prose-custom p{margin-bottom:1em}
		.prose-custom img{max-width:100%;border-radius:0.5rem;margin:1rem auto}
	</style>
</head>
<body class="font-sans bg-white text-gray-900 min-h-screen flex flex-col">

	<!-- HEADER (Hero) -->
	<header class="relative h-48 sm:h-56 md:h-64 lg:h-80 flex items-center justify-center text-center text-white overflow-hidden">
		<img src="{{ asset('Images/navbar.png') }}" alt="Header" class="absolute inset-0 w-full h-full object-cover">
		<div class="absolute inset-0 bg-black/60"></div>
		<div class="relative z-10 px-4 sm:px-6 max-w-4xl animate-fadeIn">
			<h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-3 text-yellow-300 leading-snug">{{ $berita->judul }}</h1>
			<div class="flex flex-wrap items-center justify-center gap-2 sm:gap-4 text-yellow-200 text-xs sm:text-sm">
				<span class="bg-green-900/60 px-2 sm:px-3 py-1 rounded">Dipublikasikan: {{ $berita->created_at->format('d M Y') }}</span>
				@if($berita->updated_at && $berita->updated_at->gt($berita->created_at))
					<span class="bg-green-900/60 px-2 sm:px-3 py-1 rounded">Diperbarui: {{ $berita->updated_at->format('d M Y') }}</span>
				@endif
			</div>
			@if($berita->sumber && $berita->judul_sumber)
				<div class="mt-2 sm:mt-3 text-yellow-200 text-xs sm:text-sm">
					<span class="bg-green-900/60 px-2 sm:px-3 py-1 rounded">
						Sumber: 
						<a href="{{ $berita->sumber }}" 
						   target="_blank" 
						   rel="noopener noreferrer"
						   class="text-yellow-300 hover:text-yellow-100 underline transition-colors">
							{{ $berita->judul_sumber }}
						</a>
					</span>
				</div>
			@endif
		</div>
	</header>

	<!-- MAIN CONTENT -->
	<main class="flex-1 px-4 sm:px-6 md:px-12 lg:px-20 py-8 sm:py-10">
		<div class="max-w-5xl mx-auto">
			<!-- Featured Image -->
			<div class="mb-8 sm:mb-10 rounded-xl overflow-hidden shadow-lg bg-green-900">
				@if($berita->gambar)
					<img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-48 sm:h-72 md:h-[420px] object-cover bg-gray-100">
				@else
					<div class="h-48 sm:h-72 flex items-center justify-center text-yellow-300 font-semibold">Tidak ada gambar</div>
				@endif
			</div>

			<!-- Article Body -->
		<article class="prose-custom text-gray-700 leading-loose text-justify bg-white p-6 sm:p-8 md:p-10 rounded-xl shadow-md text-lg w-full">
    {!! nl2br(e($berita->isi)) !!}
</article>

			<!-- Back / More -->
			<div class="mt-8 sm:mt-12 flex flex-col sm:flex-row gap-3 sm:gap-4 sm:items-center justify-between">
				<a href="{{ route('berita.public') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-3 bg-green-900 text-yellow-300 rounded-md font-semibold hover:bg-green-800 transition text-sm sm:text-base">
					<span>&larr;</span> <span>Kembali ke Semua Berita</span>
				</a>
				<a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-3 bg-yellow-300 text-green-900 rounded-md font-semibold hover:bg-yellow-400 transition text-sm sm:text-base">
					<span>&#8962;</span> <span>Halaman Awal</span>
				</a>
			</div>
		</div>
	</main>

	<!-- RELATED -->
	@php $recent = \App\Models\Berita::latest()->where('id','!=',$berita->id)->take(3)->get(); @endphp
	@if($recent->count())
	<section class="px-4 sm:px-6 md:px-12 lg:px-20 pb-12 sm:pb-16 -mt-2 sm:-mt-4">
		<div class="max-w-5xl mx-auto">
			<h2 class="text-xl sm:text-2xl font-bold text-green-900 mb-4 sm:mb-6">Berita Lainnya</h2>
			<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
				@foreach($recent as $r)
					<a href="{{ route('berita.public.show', $r) }}" class="group rounded-xl overflow-hidden bg-green-900 shadow hover:shadow-lg transition flex flex-col">
						<div class="h-32 sm:h-36 overflow-hidden bg-green-800">
							@if($r->gambar)
								<img src="{{ asset('storage/' . $r->gambar) }}" alt="{{ $r->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
							@else
								<div class="w-full h-full flex items-center justify-center text-yellow-300 text-xs sm:text-sm bg-green-800">No Image</div>
							@endif
						</div>
						<div class="p-3 sm:p-4 flex flex-col flex-1 text-yellow-300">
							<h3 class="font-semibold text-xs sm:text-sm leading-snug mb-1 sm:mb-2 group-hover:text-yellow-200 transition">{{ Str::limit($r->judul, 60) }}</h3>
							<span class="mt-auto text-[10px] sm:text-[11px] text-yellow-200/80">{{ $r->created_at->format('d M Y') }}</span>
						</div>
					</a>
				@endforeach
			</div>
		</div>
	</section>
	@endif

	<!-- FOOTER -->
	<footer class="bg-green-800 text-center text-yellow-300 p-3 sm:p-4 text-xs sm:text-sm mt-auto">
		&copy; 2025 Yayasan Permata Batulicin. Semua Hak Dilindungi.
	</footer>

</body>
</html>

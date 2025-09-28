<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="m-0 font-sans flex h-screen overflow-hidden">

<!-- Sidebar -->
<div class="w-1/3 sm:w-1/4 lg:w-1/4 bg-[#006d9d] text-white p-4 sm:p-6 lg:p-8 flex flex-col text-sm sm:text-base lg:text-lg">
  <a href="{{ url('/') }}" id="closeBtn"
     class="font-bold no-underline flex items-center gap-2 mb-6 sm:mb-8 lg:mb-10 px-2 sm:px-3 py-1.5 sm:py-2 rounded-md transition-all duration-300 hover:bg-white/20 hover:scale-105">
     ✕ Tutup
  </a>

  @foreach($categories as $category)
    <div class="menu-item font-bold py-2 sm:py-3 lg:py-4 cursor-pointer flex justify-between items-center tracking-wide hover:text-yellow-300"
         data-id="{{ $category->id }}">
        {{ $category->name }} <span>›</span>
    </div>
  @endforeach
</div>

<!-- Konten Tengah -->
<div id="contentBox" class="content flex-1 flex justify-center items-center bg-[#006d9d] relative overflow-hidden text-sm sm:text-base"></div>

<!-- Panel Kanan -->
<div id="rightPanel" class="w-1/3 sm:w-1/4 lg:w-1/4 relative overflow-hidden">

  <!-- Foto utama full cover -->
  <img id="rightImage" src="{{ asset('images/bersama.jpg') }}"
       alt="Foto Default"
       class="absolute inset-0 w-full h-full object-cover z-0"
       style="object-fit: cover; object-position: top;">

  <!-- Overlay gradasi -->
  <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent z-10"></div>

  <!-- Wave dekoratif bawah -->
  <div class="absolute bottom-0 left-0 w-full h-20 sm:h-24 lg:h-28 bg-yellow-400 z-20"
       style="clip-path: path('M0,32L60,48C120,64,240,96,360,101.3C480,107,600,85,720,85.3C840,85,960,107,1080,117.3C1200,128,1320,128,1380,128L1440,128L1440,320L0,320Z');">
  </div>
</div>

<script>
const contentBox = document.getElementById('contentBox');
const rightImage = document.getElementById('rightImage');
const menuItems = document.querySelectorAll('.menu-item');
const closeBtn = document.getElementById('closeBtn');

// Data kategori & program dari Laravel
const menuData = @json(
    $categories->mapWithKeys(fn($cat) => [
        $cat->id => [
            'content' => view('menu.partials.content', ['cat' => $cat])->render(),
            'image'   => $cat->image ? asset('storage/'.$cat->image) : null
        ]
    ])
);

// Default view
function showDefault() {
    contentBox.className = 'content flex-1 flex justify-center items-center bg-[#006d9d] relative overflow-hidden';
    contentBox.innerHTML = '';
    rightImage.src = "{{ asset('images/salut.jpg') }}";
}

// Hover kategori
menuItems.forEach(item => {
    item.addEventListener('mouseenter', () => {
        const key = item.dataset.id;
        if (menuData[key]) {
            contentBox.className = 'content flex-1 flex flex-col items-center bg-white relative overflow-hidden pt-6 sm:pt-8 lg:pt-10';
            contentBox.innerHTML = '';

            // Wave biru
            const wave = document.createElement('div');
            wave.className = "absolute bottom-0 left-0 w-[200%] h-24 sm:h-32 lg:h-40 bg-[#006d9d] opacity-90";
            wave.style.clipPath = "path('M0,96L48,112C96,128,192,160,288,149.3C384,139,480,85,576,85.3C672,85,768,139,864,160C960,181,1056,171,1152,149.3C1248,128,1344,96,1392,80L1440,64L1440,320L0,320Z')";
            contentBox.appendChild(wave);

            // Konten dari Blade
            const wrapper = document.createElement('div');
            wrapper.className = "relative z-10 max-w-xs sm:max-w-md lg:max-w-xl w-full px-2 sm:px-4";
            wrapper.innerHTML = menuData[key].content;
            contentBox.appendChild(wrapper);

            // Ganti gambar kanan
            rightImage.src = menuData[key].image ? menuData[key].image : "{{ asset('images/default.jpg') }}";
        }
    });
});

// Tombol tutup
closeBtn.addEventListener('click', function(e) {
    e.preventDefault();
    document.body.style.transition = 'transform 0.6s ease';
    document.body.style.transform = 'translateX(-100%)';
    setTimeout(() => {
        window.location.href = "{{ url('/') }}";
    }, 600);
});

showDefault();
</script>
</body>
</html>

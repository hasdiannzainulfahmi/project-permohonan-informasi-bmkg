<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMKG | Permohonan Data</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    html { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
    .fade-in { opacity: 0; transform: translateY(20px); transition: .8s ease; }
    .fade-in.show { opacity: 1; transform: translateY(0); }
  </style>
</head>

<body class="bg-emerald-50 text-slate-800">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white/80 backdrop-blur-md border-b border-emerald-100 sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between h-16">

      <!-- LOGO -->
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl  from-emerald-600 to-teal-700 flex items-center justify-center shadow-md">
          <img src="{{ asset('logo/bmk.png') }}" class="w-7 h-7">
        </div>
        <div class="leading-tight">
          <h1 class="text-base font-extrabold text-slate-800">BMKG</h1>
          <p class="text-xs font-semibold text-emerald-700">Layanan Informasi BMKG Stasiun Meteorologi Zainuddin Abdul Madjid</p>
        </div>
      </div>

      <!-- MENU DESKTOP -->
      <div class="hidden md:flex items-center gap-3">
       <a href="#alur" class="text-sm font-semibold text-slate-600 hover:text-emerald-600">Alur</a> 
      <a href="#fitur" class="text-sm font-semibold text-slate-600 hover:text-emerald-600">Fitur</a>
       
        {{-- Tampilkan "Permohonan Anda" hanya jika user punya permohonan --}}
     {{-- Debuging --}}


        {{-- Tampilkan "Permohonan Anda" hanya jika user punya permohonan --}}
    <!-- Tampilkan "Permohonan Anda" hanya jika user punya permohonan -->
@php
    $permohonans = auth()->user()->permohonans()->latest()->get();
@endphp

@if($permohonans->count() > 0)
    <div class="relative">
        <button class="text-sm font-semibold text-slate-600 hover:text-emerald-600 px-3 py-2 rounded-xl bg-white/20" id="permohonanBtn">
            Permohonan Anda
        </button>

        <div id="permohonanMenu" class="hidden absolute mt-2 w-64 bg-white rounded-xl shadow-lg z-50 max-h-72 overflow-y-auto">
            @foreach($permohonans as $p)
                <a href="{{ route('permohonan.selesai', $p->id_permohonan) }}" 
                   class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50">
                    Permohonan #{{ $p->id_permohonan }} - {{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}
                </a>
            @endforeach
        </div>
    </div>
@endif

<!-- Script toggle dropdown -->
<script>
    const permohonanBtn = document.getElementById('permohonanBtn');
    const permohonanMenu = document.getElementById('permohonanMenu');

    permohonanBtn.addEventListener('click', function(e){
        e.stopPropagation();
        permohonanMenu.classList.toggle('hidden');
    });

    window.addEventListener('click', function(e){
        if (!permohonanBtn.contains(e.target) && !permohonanMenu.contains(e.target)) {
            permohonanMenu.classList.add('hidden');
        }
    });
</script>
        <a href="{{ route('permohonan.form') }}" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-emerald-600 to-teal-600 shadow hover:scale-105 transition">
          Ajukan Permohonan
        </a>

       <div class="relative">
    <button id="notifButton" class="relative p-2 rounded-xl hover:bg-emerald-50">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11
                 a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341
                 C7.67 6.165 6 8.388 6 11v3.159
                 c0 .538-.214 1.055-.595 1.436L4 17h5" />
        </svg>

        @if(auth()->user()->unreadNotifications->count())
            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px]
                         rounded-full flex items-center justify-center">
                {{ auth()->user()->unreadNotifications->count() }}
            </span>
        @endif
    </button>

    <div id="notifMenu" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg z-50 max-h-96 overflow-y-auto">

      @forelse(auth()->user()->notifications as $notif)
    <a href="{{ route('notif.read', $notif->id) }}"
       class="block p-4 border-b hover:bg-emerald-50 text-sm">

        <p class="font-semibold">{{ $notif->data['judul'] }}</p>
        <p class="text-slate-600">{{ $notif->data['pesan'] }}</p>
        <p class="text-xs text-slate-400 mt-1">
            {{ $notif->created_at->diffForHumans() }}
        </p>
    </a>
@empty
    <div class="p-4 text-center text-sm text-slate-500">
        Tidak ada notifikasi
    </div>
@endforelse
    </div>
</div>
        <!-- USER DROPDOWN -->
  <div class="relative">
          <button id="userDropdown" 
                  class="flex items-center p-2 rounded-xl hover:bg-emerald-50 focus:outline-none">
            <!-- Icon orang -->
       <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <!-- Lingkaran besar di belakang -->
  <circle cx="12" cy="12" r="10" stroke="currentColor" fill="none"/>
  
  <!-- Kepala user -->
  <circle cx="12" cy="9" r="3" stroke="currentColor" fill="currentColor"/>
  
  <!-- Bahu / badan user -->
  <path d="M6 19c0-3 4-5 6-5s6 2 6 5" stroke="currentColor" fill="currentColor"/>
</svg>

          </button>
          <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg overflow-hidden z-50">
            <div class="px-4 py-3 text-sm text-slate-700">Halo, {{ auth()->user()->name }}</div>
            <form action="{{ route('logout') }}" method="POST" class="border-t border-slate-100">
              @csrf
              <button type="submit"
                      class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- HAMBURGER MOBILE -->
      <div class="md:hidden flex items-center">
        <button id="hamburger" class="p-2 rounded-md hover:bg-emerald-50 focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>

    </div>
  </div>

  <!-- MOBILE MENU -->
  <div id="mobileMenu" class="hidden md:hidden bg-white/95 border-t border-emerald-100 shadow-lg">
   <a href="#alur" class="block px-6 py-3 text-slate-700 hover:bg-emerald-50">Alur</a>  
  <a href="#fitur" class="block px-6 py-3 text-slate-700 hover:bg-emerald-50">Fitur</a>
   
    <a href="{{ route('permohonan.form') }}" class="block px-6 py-3 text-white bg-gradient-to-r from-emerald-600 to-teal-600 mt-2 rounded-xl text-center font-semibold">Ajukan Permohonan</a>
  </div>
</nav>

<!-- ================= HERO ================= -->
<section class="pt-32 pb-28 relative text-white">
  <div 
    class="absolute inset-0 bg-cover bg-center"
    style="background-image: url('{{ asset('logo/rinjani.jpg') }}');"
  >
    <div class="absolute inset-0 bg-gradient-to-r from-emerald-800/60 to-teal-700/40"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    <div class="fade-in space-y-6">
      <span class="inline-block px-4 py-1 bg-white/20 rounded-full text-sm font-semibold tracking-wide">
        Resmi • Terpercaya
      </span>

      <h1 class="text-4xl md:text-4xl font-extrabold leading-tight">
        Sistem Permohonan Informasi Stasiun Meteorologi Zainuddin Abdul Madjid
      </h1>

      <p class="opacity-90 max-w-xl text-lg">
        Layanan digital resmi untuk pengajuan informasi meteorologi.
        Pantau status permohonan secara real-time dan unduh informasi resmi secara mudah.
      </p>

      <div class="flex gap-4">
       

        <a href="{{ route('permohonan.form') }}" 
          class="px-6 py-3 h-12 flex items-center justify-center rounded-xl font-semibold bg-gradient-to-r from-emerald-600 to-teal-600 shadow hover:scale-105 transition">
          Ajukan Permohonan
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ================= ALUR ================= -->
<section id="alur" class="py-24 bg-slate-100">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h3 class="text-3xl font-bold mb-16 fade-in">Alur Permohonan</h3>
    <div class="grid md:grid-cols-4 gap-8">
      <!-- Steps -->
      <div class="bg-white p-8 rounded-3xl shadow-lg fade-in relative">
        <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 w-12 h-12 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-lg">1</div>
        <p class="mt-6 font-semibold">Isi Formulir</p>
      </div>
      <div class="bg-white p-8 rounded-3xl shadow-lg fade-in relative">
        <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 w-12 h-12 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-lg">2</div>
        <p class="mt-6 font-semibold">Verifikasi</p>
      </div>
      <div class="bg-white p-8 rounded-3xl shadow-lg fade-in relative">
        <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 w-12 h-12 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-lg">3</div>
        <p class="mt-6 font-semibold">Proses Data</p>
      </div>
      <div class="bg-white p-8 rounded-3xl shadow-lg fade-in relative">
        <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 w-12 h-12 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-lg">4</div>
        <p class="mt-6 font-semibold">Unduh Data</p>
      </div>
    </div>
  </div>
</section>


<!-- ================= FITUR ================= -->
<section id="fitur" class="py-24 bg-emerald-50">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h3 class="text-3xl font-bold mb-16 fade-in">Fitur Unggulan</h3>
    <div class="grid md:grid-cols-3 gap-8">
      <!-- Feature 1 -->
      <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition fade-in">
        <div class="mb-4 text-emerald-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
        </div>
        <h4 class="font-semibold text-xl mb-3">Permohonan Online</h4>
        <p class="text-slate-600">Ajukan permohonan data secara digital tanpa harus datang langsung.</p>
      </div>
      <!-- Feature 2 -->
      <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition fade-in">
        <div class="mb-4 text-emerald-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h4 class="font-semibold text-xl mb-3">Tracking Status</h4>
        <p class="text-slate-600">Pantau status permohonan secara real-time dengan notifikasi otomatis.</p>
      </div>
      <!-- Feature 3 -->
      <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transform hover:-translate-y-3 transition fade-in">
        <div class="mb-4 text-emerald-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M3 18h18" />
          </svg>
        </div>
        <h4 class="font-semibold text-xl mb-3">Data Resmi</h4>
        <p class="text-slate-600">Data valid dan resmi sesuai standar nasional BMKG.</p>
      </div>
    </div>
  </div>
</section>



<!-- ================= WHATSAPP FLOATING BUTTON ================= -->
<a href="https://wa.me/6287859149013?text=Halo%20Admin%20BMKG,%20saya%20ingin%20bertanya%20tentang%20permohonan%20data."
   target="_blank"
   class="fixed bottom-6 right-6 z-50 group">

  <div class="flex items-center gap-3">
    
    <!-- Text Bubble -->
    <div class="hidden md:block bg-white text-slate-700 text-sm font-semibold px-4 py-2 rounded-full shadow-lg group-hover:scale-105 transition">
      Hubungi Admin
    </div>

    <!-- WA Icon -->
    <div class="w-14 h-14 rounded-full bg-green-500 flex items-center justify-center shadow-2xl hover:scale-110 transition animate-bounce">
      <svg xmlns="http://www.w3.org/2000/svg" 
           class="w-7 h-7 text-white" 
           fill="currentColor" 
           viewBox="0 0 24 24">
        <path d="M20.52 3.48A11.86 11.86 0 0012.01 0C5.38 0 .02 5.36.02 11.98c0 2.11.55 4.18 1.6 6.01L0 24l6.19-1.61a11.94 11.94 0 005.82 1.49h.01c6.63 0 11.99-5.36 11.99-11.99 0-3.2-1.25-6.21-3.49-8.41zM12 21.8c-1.85 0-3.66-.5-5.23-1.44l-.37-.22-3.67.96.98-3.58-.24-.37a9.79 9.79 0 01-1.5-5.18C1.97 6.47 6.48 1.96 12 1.96c2.67 0 5.17 1.04 7.06 2.93a9.9 9.9 0 012.93 7.06c0 5.52-4.51 10.03-9.99 10.03zm5.43-7.51c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.89-.8-1.49-1.79-1.66-2.09-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.46 0 1.45 1.07 2.85 1.22 3.05.15.2 2.1 3.2 5.09 4.49.71.31 1.26.5 1.69.64.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/>
      </svg>
    </div>

  </div>
</a>


<!-- ================= FOOTER ================= -->
<footer class="bg-gradient-to-r from-emerald-800 to-teal-900 text-white pt-6 pb-10">
  <div class="max-w-7xl mx-auto px-3 grid md:grid-cols-4 gap-10">

  </div>

  <!-- COPYRIGHT -->
  <div class="mt-12 border-t border-white/20 pt-6 text-center text-sm text-emerald-200">
    © 2026 Badan Meteorologi, Klimatologi, dan Geofisika • All rights reserved
  </div>
</footer>
<script>
const notifBtn = document.getElementById('notifButton');
const notifMenu = document.getElementById('notifMenu');

notifBtn.addEventListener('click', function(e){
    e.stopPropagation();
    notifMenu.classList.toggle('hidden');
});

window.addEventListener('click', function(e){
    if (!notifBtn.contains(e.target) && !notifMenu.contains(e.target)) {
        notifMenu.classList.add('hidden');
    }
});
</script>
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Selamat Datang 👋',
    html: '<b>{{ auth()->user()->name }}</b><br>Login berhasil!',
    background: '#f0fdf4',
    color: '#065f46',
    confirmButtonColor: '#059669',
    showConfirmButton: false,
    timer: 2200,
    timerProgressBar: true
});
</script>
@endif


<!-- ================= SCRIPT ================= -->
<script>
  // Fade-in
  const items = document.querySelectorAll('.fade-in');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('show'); observer.unobserve(e.target); }
    });
  }, { threshold: 0.2 });
  items.forEach(i => observer.observe(i));

  // Desktop user dropdown
  const dropdownBtn = document.getElementById('userDropdown');
  const dropdownMenu = document.getElementById('userMenu');
  dropdownBtn.addEventListener('click', () => dropdownMenu.classList.toggle('hidden'));
  window.addEventListener('click', (e) => { if(!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) dropdownMenu.classList.add('hidden'); });

  // Hamburger mobile
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  hamburger.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

  // Mobile user dropdown
  const dropdownBtnMobile = document.getElementById('userDropdownMobile');
  const dropdownMenuMobile = document.getElementById('userMenuMobile');
  dropdownBtnMobile.addEventListener('click', (e) => { e.stopPropagation(); dropdownMenuMobile.classList.toggle('hidden'); });
  window.addEventListener('click', (e) => { if(!dropdownBtnMobile.contains(e.target) && !dropdownMenuMobile.contains(e.target)) dropdownMenuMobile.classList.add('hidden'); });
</script>

</body>
</html>
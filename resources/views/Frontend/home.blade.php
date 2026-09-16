<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMKG | Permohonan Data</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <style>
    html { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
    .fade-in { opacity: 0; transform: translateY(20px); transition: .8s ease; }
    .fade-in.show { opacity: 1; transform: translateY(0); }
    
    /* Custom scrollbar halus agar tidak mencolok mata */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #E1EFEA; }
    ::-webkit-scrollbar-thumb { background: #A9CFC2; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #009A7A; }
  </style>
</head>

<!-- Mengubah background dasar menjadi warna mint pastel teduh (Muted & Matte) -->
<body class="bg-[#DCEFEA] text-slate-700 antialiased selection:bg-[#009A7A] selection:text-white">

<!-- ================= NAVBAR ================= -->
<!-- Mengubah background navbar menjadi putih pastel keruh lembut agar tidak memantulkan cahaya tajam -->
<nav class="bg-[#F2FAF7]/95 backdrop-blur-md border-b border-[#A9CFC2]/40 sticky top-0 z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">

      <!-- LOGO -->
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 bg-white/80 rounded-xl flex items-center justify-center p-2 border border-[#006854]/10 shadow-sm">
          <img src="{{ asset('logo/logo.png') }}" alt="Logo BMKG" class="w-full h-full object-contain">
        </div>
        <div class="leading-tight">
          <h2 class="text-sm font-extrabold text-[#006854] tracking-wide">BMKG</h2>
          <p class="text-[11px] font-bold text-[#009A7A] hidden sm:block">Stasiun Meteorologi Zainuddin Abdul Madjid</p>
        </div>
      </div>

      <!-- MENU DESKTOP -->
      <div class="hidden md:flex items-center gap-4">
        <a href="#alur" class="text-sm font-bold text-slate-600 hover:text-[#006854] transition">Alur</a> 
        <a href="#fitur" class="text-sm font-bold text-slate-600 hover:text-[#006854] transition">Fitur</a>
         
        <!-- Dropdown Permohonan Anda -->
        @php
            $permohonans = auth()->user()->permohonans()->latest()->get();
        @endphp

        @if($permohonans->count() > 0)
            <div class="relative">
                <button class="text-sm font-bold text-slate-600 hover:text-[#006854] px-3 py-2 rounded-xl transition flex items-center gap-1" id="permohonanBtn">
                    <span>Permohonan Anda</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Dropdown diubah ke warna lembut #F4FAF8 -->
                <div id="permohonanMenu" class="hidden absolute right-0 mt-2 w-64 bg-[#F4FAF8] rounded-xl shadow-xl border border-[#A9CFC2]/40 z-50 max-h-72 overflow-y-auto py-1">
                    @foreach($permohonans as $p)
                        <a href="{{ route('permohonan.selesai', $p->id_permohonan) }}" 
                           class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-[#DCEFEA] hover:text-[#006854] border-b border-slate-200/40 last:border-none">
                            Permohonan #{{ $p->id_permohonan }}
                            <span class="block text-[10px] text-slate-400 font-normal mt-0.5">{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Tombol Ajukan -->
        <a href="{{ route('permohonan.form') }}" class="px-5 py-2 rounded-xl text-sm font-bold text-white bg-[#009A7A] hover:bg-[#006854] shadow-md shadow-[#009A7A]/10 transition transform hover:-translate-y-0.5">
          Ajukan Permohonan
        </a>

        <!-- Dropdown Notifikasi -->
        <div class="relative">
            <button id="notifButton" class="relative p-2 rounded-xl text-slate-600 hover:text-[#006854] hover:bg-[#DCEFEA]/50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" />
                </svg>
                @if(auth()->user()->unreadNotifications->count())
                    <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center ring-2 ring-[#F2FAF7]">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </button>

            <div id="notifMenu" class="hidden absolute right-0 mt-2 w-80 bg-[#F4FAF8] rounded-xl shadow-xl border border-[#A9CFC2]/40 z-50 max-h-96 overflow-y-auto py-1">
              <div class="px-4 py-2 border-b border-slate-200/60 text-xs font-bold text-slate-400 uppercase tracking-wider">Notifikasi</div>
              @forelse(auth()->user()->notifications as $notif)
                    <a href="{{ route('notif.read', $notif->id) }}" class="block p-4 border-b border-slate-200/40 hover:bg-[#DCEFEA]/40 transition text-sm">
                        <p class="font-bold text-slate-800 text-xs sm:text-sm">{{ $notif->data['judul'] }}</p>
                        <p class="text-slate-600 text-xs mt-0.5 leading-relaxed">{{ $notif->data['pesan'] }}</p>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">{{ $notif->created_at->diffForHumans() }}</p>
                    </a>
              @empty
                    <div class="p-6 text-center text-xs font-semibold text-slate-400">Tidak ada notifikasi baru</div>
              @endforelse
            </div>
        </div>

        <!-- Dropdown User -->
        <div class="relative">
          <button id="userDropdown" class="flex items-center p-2 rounded-xl text-slate-600 hover:text-[#006854] hover:bg-[#DCEFEA]/50 transition focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <circle cx="12" cy="9" r="3" fill="currentColor"/>
              <path d="M6 19c0-3 4-5 6-5s6 2 6 5" fill="currentColor"/>
            </svg>
          </button>
          <div id="userMenu" class="hidden absolute right-0 mt-2 w-52 bg-[#F4FAF8] rounded-xl shadow-xl border border-[#A9CFC2]/40 overflow-hidden z-50 py-1">
            <div class="px-4 py-3 bg-slate-50/50 text-xs font-medium border-b border-slate-200/40">
              <span class="block text-slate-400">Masuk sebagai:</span>
              <span class="block font-bold text-slate-800 truncate mt-0.5">{{ auth()->user()->name }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2.5 text-xs sm:text-sm font-bold text-red-600 hover:bg-red-50/60 transition flex items-center gap-2">
                <span>🚪</span> Keluar Aplikasi
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- HAMBURGER MOBILE -->
      <div class="md:hidden flex items-center">
        <button id="hamburger" class="p-2 rounded-xl hover:bg-[#DCEFEA] text-slate-700 focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>

    </div>
  </div>

  <!-- MOBILE MENU -->
  <div id="mobileMenu" class="hidden md:hidden bg-[#F2FAF7] border-t border-slate-200/60 shadow-lg px-4 py-3 space-y-2">
    <a href="#alur" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-[#DCEFEA] hover:text-[#006854]">Alur</a>  
    <a href="#fitur" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-[#DCEFEA] hover:text-[#006854]">Fitur</a>
    <div class="border-t border-slate-200/60 my-2 pt-2">
      <a href="{{ route('permohonan.form') }}" class="block px-4 py-3 text-center text-sm font-bold text-white bg-[#009A7A] rounded-xl shadow-md">
        Ajukan Permohonan
      </a>
    </div>
  </div>
</nav>

<!-- ================= HERO ================= -->
<section class="relative min-h-[55vh] flex items-center py-16 px-4 sm:px-6 lg:px-8 overflow-hidden bg-cover bg-top bg-no-repeat"
         style="background-image: url('{{ asset('logo/rinjani.jpg') }}'); bg-blend-mode: multiply;">
    
    <!-- Darker Muted Gradient Overlay untuk meredam kecerahan gambar latar belakang -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#2C4A41]/30 via-[#DCEFEA]/85 to-[#DCEFEA] z-0"></div>

    <div class="relative z-10 max-w-4xl mx-auto text-center space-y-6">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#EBF4F1] border border-[#BCD5CD] rounded-full text-xs font-bold text-[#006854] tracking-wide shadow-sm">
        <span class="w-1.5 h-1.5 rounded-full bg-[#009A7A] animate-pulse"></span> Ruang Layanan Pemohon
      </span>

      <h1 class="text-2xl sm:text-3xl md:text-5xl font-black leading-tight text-slate-800 tracking-tight">
        Selamat Datang di Portal Data <br>
        <span class="text-[#006854] drop-shadow-sm">Stamet Zainuddin Abdul Madjid</span>
      </h1>

      <p class="text-slate-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed font-medium">
        Pantau seluruh status pengajuan permohonan informasi meteorologi Anda secara *real-time*, aman, transparan, dan terverifikasi secara resmi.
      </p>

      <div class="pt-4 flex flex-col sm:flex-row gap-3 justify-center max-w-sm mx-auto">
        <a href="{{ route('permohonan.form') }}" 
           class="inline-flex items-center justify-center px-6 py-3.5 rounded-2xl font-bold bg-[#009A7A] text-white hover:bg-[#006854] shadow-lg shadow-[#009A7A]/20 transition transform hover:-translate-y-0.5">
          Buat Permohonan Baru 🚀
        </a>
      </div>
    </div>
</section>

<!-- ================= ALUR ================= -->
<!-- Mengubah background section alur dari putih silau menjadi putih krem buram lembut (#F4FAF8) -->
<section id="alur" class="py-20 bg-[#F4FAF8] border-t border-[#A9CFC2]/30">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
    <div class="space-y-2">
      <h3 class="text-xs font-bold tracking-widest text-[#009A7A] uppercase">Prosedur Operasional</h3>
      <h2 class="text-2xl sm:text-3xl font-black text-slate-800">4 Langkah Alur Pengajuan</h2>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
      <!-- Step 1 -->
      <div class="bg-[#E1ECE8]/60 border border-[#BCD5CD]/70 p-6 rounded-2xl shadow-sm fade-in relative group hover:border-[#009A7A]/40 transition">
        <div class="mx-auto w-10 h-10 rounded-full bg-[#006854] text-white font-bold flex items-center justify-center text-sm shadow-sm">1</div>
        <h4 class="mt-4 font-bold text-slate-800 text-sm sm:text-base">Isi Formulir</h4>
        <p class="text-xs text-slate-500 mt-1">Lengkapi berkas identitas & rincian data.</p>
      </div>
      <!-- Step 2 -->
      <div class="bg-[#E1ECE8]/60 border border-[#BCD5CD]/70 p-6 rounded-2xl shadow-sm fade-in relative group hover:border-[#009A7A]/40 transition">
        <div class="mx-auto w-10 h-10 rounded-full bg-[#006854] text-white font-bold flex items-center justify-center text-sm shadow-sm">2</div>
        <h4 class="mt-4 font-bold text-slate-800 text-sm sm:text-base">Verifikasi</h4>
        <p class="text-xs text-slate-500 mt-1">Validasi kelayakan berkas oleh petugas.</p>
      </div>
      <!-- Step 3 -->
      <div class="bg-[#E1ECE8]/60 border border-[#BCD5CD]/70 p-6 rounded-2xl shadow-sm fade-in relative group hover:border-[#009A7A]/40 transition">
        <div class="mx-auto w-10 h-10 rounded-full bg-[#006854] text-white font-bold flex items-center justify-center text-sm shadow-sm">3</div>
        <h4 class="mt-4 font-bold text-slate-800 text-sm sm:text-base">Proses Data</h4>
        <p class="text-xs text-slate-500 mt-1">Ekstraksi dan kendali mutu internal.</p>
      </div>
      <!-- Step 4 -->
      <div class="bg-[#E1ECE8]/60 border border-[#BCD5CD]/70 p-6 rounded-2xl shadow-sm fade-in relative group hover:border-[#009A7A]/40 transition">
        <div class="mx-auto w-10 h-10 rounded-full bg-[#009A7A] text-white font-bold flex items-center justify-center text-sm shadow-md">4</div>
        <h4 class="mt-4 font-bold text-[#006854] text-sm sm:text-base">Unduh Data</h4>
        <p class="text-xs text-slate-500 mt-1">Data resmi siap diunduh melalui sistem.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= FITUR ================= -->
<!-- Mengubah warna latar fitur agar kontrasnya seimbang dengan alur -->
<section id="fitur" class="py-20 bg-[#DCEFEA] border-t border-[#A9CFC2]/20">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-12">
    <div class="space-y-2">
      <h3 class="text-xs font-bold tracking-widest text-[#009A7A] uppercase">Keunggulan Layanan</h3>
      <h2 class="text-2xl sm:text-3xl font-black text-slate-800">Efisiensi Dalam Satu Genggaman</h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
      <!-- Card 1 -->
      <div class="bg-[#F4FAF8] border border-[#BCD5CD] p-8 rounded-3xl shadow-sm hover:shadow-md transform hover:-translate-y-1 transition text-center space-y-4 fade-in">
        <div class="w-12 h-12 bg-[#E1ECE8] text-[#009A7A] rounded-xl flex items-center justify-center mx-auto text-xl font-bold shadow-sm border border-[#A9CFC2]/20">💻</div>
        <h4 class="font-extrabold text-lg text-slate-800">Permohonan Mandiri</h4>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Pengisian form serta unggah prasyarat berkas secara digital tanpa tatap muka fisik langsung.</p>
      </div>
      <!-- Card 2 -->
      <div class="bg-[#F4FAF8] border border-[#BCD5CD] p-8 rounded-3xl shadow-sm hover:shadow-md transform hover:-translate-y-1 transition text-center space-y-4 fade-in">
        <div class="w-12 h-12 bg-[#E1ECE8] text-[#009A7A] rounded-xl flex items-center justify-center mx-auto text-xl font-bold shadow-sm border border-[#A9CFC2]/20">🔔</div>
        <h4 class="font-extrabold text-lg text-slate-800">Notifikasi Terbuka</h4>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Sistem pelacakan *real-time* yang memberikan informasi transparan di setiap tahap verifikasi data.</p>
      </div>
      <!-- Card 3 -->
      <div class="bg-[#F4FAF8] border border-[#BCD5CD] p-8 rounded-3xl shadow-sm hover:shadow-md transform hover:-translate-y-1 transition text-center space-y-4 fade-in">
        <div class="w-12 h-12 bg-[#E1ECE8] text-[#009A7A] rounded-xl flex items-center justify-center mx-auto text-xl font-bold shadow-sm border border-[#A9CFC2]/20">✅</div>
        <h4 class="font-extrabold text-lg text-slate-800">Sertifikasi Dokumen</h4>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Seluruh arsip keluaran dijamin keaslian dan legalitas hukumnya berdasarkan standar nasional BMKG.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= WHATSAPP FLOATING BUTTON ================= -->
<a href="https://wa.me/6287859149013?text=Halo%20Admin%20BMKG,%20saya%20ingin%20bertanya%20tentang%20permohonan%20data."
   target="_blank"
   class="fixed bottom-6 right-6 z-50 group flex items-center gap-2">
  <div class="max-w-0 overflow-hidden group-hover:max-w-xs transition-all duration-300 ease-out bg-[#F4FAF8] text-slate-700 text-xs font-bold px-3 py-2 rounded-full shadow-lg border border-[#BCD5CD] whitespace-nowrap">
    Hubungi Admin ZAM
  </div>
  <div class="w-12 h-12 rounded-full bg-green-600 flex items-center justify-center shadow-lg hover:bg-green-700 transition duration-300 text-white">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
      <path d="M20.52 3.48A11.86 11.86 0 0012.01 0C5.38 0 .02 5.36.02 11.98c0 2.11.55 4.18 1.6 6.01L0 24l6.19-1.61a11.94 11.94 0 005.82 1.49h.01c6.63 0 11.99-5.36 11.99-11.99 0-3.2-1.25-6.21-3.49-8.41zM12 21.8c-1.85 0-3.66-.5-5.23-1.44l-.37-.22-3.67.96.98-3.58-.24-.37a9.79 9.79 0 01-1.5-5.18C1.97 6.47 6.48 1.96 12 1.96c2.67 0 5.17 1.04 7.06 2.93a9.9 9.9 0 012.93 7.06c0 5.52-4.51 10.03-9.99 10.03zm5.43-7.51c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.89-.8-1.49-1.79-1.66-2.09-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3 Prasetyo-.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.46 0 1.45 1.07 2.85 1.22 3.05.15.2 2.1 3.2 5.09 4.49.71.31 1.26.5 1.69.64.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/>
    </svg>
  </div>
</a>

<!-- ================= FOOTER ================= -->
<!-- Mengubah background footer menjadi warna kelabu mint tipis agar serasi dan adem di bagian akhir -->
<footer class="bg-[#F2FAF7] py-8 px-4 sm:px-6 lg:px-8 border-t border-[#A9CFC2]/30">
  <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-600 font-medium">
    <div class="flex flex-wrap justify-center md:justify-start gap-x-4 gap-y-1">
      <span><strong class="text-[#006854]">Hubungi Kami:</strong> 08113901079</span>
      <span>•</span>
      <span><strong class="text-[#006854]">Email:</strong> bmkgstametzam@gmail.com</span>
      <span>•</span>
      <span><strong class="text-[#006854]">Medsos:</strong> @infobmkgntb</span>
    </div>
    <div class="text-slate-400 text-center md:text-right">
      © 2026 BMKG Stamet ZAM. All rights reserved.
    </div>
  </div>
</footer>

<!-- ================= SCRIPTS ================= -->
<script>
  // Toggles Dropdowns
  function setupDropdown(buttonId, menuId) {
    const button = document.getElementById(buttonId);
    const menu = document.getElementById(menuId);
    if (!button || !menu) return;

    button.addEventListener('click', function(e) {
      e.stopPropagation();
      menu.classList.toggle('hidden');
    });

    window.addEventListener('click', function(e) {
      if (!button.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
      }
    });
  }

  setupDropdown('permohonanBtn', 'permohonanMenu');
  setupDropdown('notifButton', 'notifMenu');
  setupDropdown('userDropdown', 'userMenu');

  // Hamburger Mobile Menu
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  if(hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
  }

  // Fade-in Interaction Observer
  const items = document.querySelectorAll('.fade-in');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { 
        e.target.classList.add('show'); 
        observer.unobserve(e.target); 
      }
    });
  }, { threshold: 0.1 });
  items.forEach(i => observer.observe(i));
</script>

<!-- SweetAlert2 Login Success Pop Up -->
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Selamat Datang 👋',
    html: '<b>{{ auth()->user()->name }}</b><br>Login berhasil!',
    background: '#ffffff',
    confirmButtonColor: '#009A7A',
    showConfirmButton: false,
    timer: 2200,
    timerProgressBar: true,
    customClass: {
      popup: 'rounded-2xl shadow-xl border border-slate-100 text-slate-800'
    }
});
</script>
@endif

</body>
</html>
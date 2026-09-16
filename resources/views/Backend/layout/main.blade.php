<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMKG | Portal Layanan Integrasi Data Meteorologi Multi-User</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    html { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
    
    /* Smooth custom animations */
    @keyframes bounce-slow {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(5px); }
    }
    .animate-bounce-slow { animation: bounce-slow 2.5s infinite; }

    @keyframes pulse-glow {
      0%, 100% { opacity: 0.5; transform: scale(1); }
      50% { opacity: 0.8; transform: scale(1.03); }
    }
    .animate-pulse-glow { animation: pulse-glow 4s infinite ease-in-out; }
  </style>
</head>

<body class="bg-gradient-to-br from-[#DCEFEA] via-[#EAF6F3] to-[#DCEFEA] text-slate-700 antialiased selection:bg-[#009A7A] selection:text-white">

  <div class="sticky top-0 z-50 w-full px-4 sm:px-6 lg:px-8 pt-4">
    <nav class="max-w-7xl mx-auto bg-white/75 backdrop-blur-xl border border-white/50 rounded-[1.5rem] shadow-[0_12px_40px_-12px_rgba(0,60,40,0.08)] transition-all duration-300 hover:shadow-[0_16px_40px_-8px_rgba(0,60,40,0.12)] hover:border-amber-500/20">
      <div class="px-6 sm:px-8 flex items-center justify-between h-16 sm:h-20">
        
        <div class="flex items-center gap-3 group cursor-pointer">
          <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white rounded-xl sm:rounded-2xl flex items-center justify-center p-2 border border-[#006854]/10 shadow-sm transition-transform group-hover:scale-105 duration-300">
            <img src="{{ asset('logo/logo.png') }}" alt="Logo BMKG" class="w-full h-full object-contain">
          </div>
          <div>
            <h1 class="text-xs sm:text-sm font-black text-[#006854] tracking-wider uppercase leading-tight">BMKG</h1>
            <p class="text-[9px] sm:text-[10px] font-black bg-gradient-to-r from-[#009A7A] to-[#006854] bg-clip-text text-transparent leading-tight mt-0.5">Stasiun Meteorologi Zainuddin Abdul Madjid</p>
          </div>
        </div>

        <div class="hidden md:flex items-center gap-10 text-xs font-extrabold text-slate-600 tracking-wider">
          <a href="#" class="relative text-[#009A7A] transition-colors after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-[2px] after:bg-[#009A7A] after:rounded-full">Beranda</a>
          <a href="#download-center" class="hover:text-[#009A7A] transition-colors relative group">Unduh Berkas<span class="absolute bottom-[-4px] left-0 w-0 h-[2px] bg-[#009A7A] rounded-full transition-all group-hover:w-full"></span></a>
          <a href="#standar-pelayanan" class="hover:text-[#009A7A] transition-colors relative group">Regulasi Pelayanan<span class="absolute bottom-[-4px] left-0 w-0 h-[2px] bg-[#009A7A] rounded-full transition-all group-hover:w-full"></span></a>
        </div>

        <div class="flex items-center gap-3">
          <a href="{{ route('login') }}" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl font-extrabold text-xs text-[#006854] bg-white/60 border border-[#BCDDD2] hover:bg-[#E6F2EE] transition-all shadow-sm">
            Masuk
          </a>
          <a href="{{ route('register') }}" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl font-extrabold text-xs bg-gradient-to-r from-[#009A7A] to-[#006854] text-white hover:from-[#006854] hover:to-[#004D3E] transition-all shadow-md shadow-[#009A7A]/10 hover:scale-[1.02]">
            Daftar
          </a>
        </div>

      </div>
    </nav>
  </div>

  <section class="relative min-h-[calc(100vh-6rem)] flex flex-col items-center justify-center py-8 px-4 sm:px-6 lg:px-8 overflow-hidden bg-cover bg-top bg-no-repeat"
           style="background-image: url('{{ asset('logo/rinjani.jpg') }}'); bg-blend-mode: multiply;">
    
    <div class="absolute inset-0 bg-gradient-to-b from-[#0F1E1A]/60 via-[#F4FAF8]/90 to-[#DCEFEA] z-0"></div>

    <div class="absolute top-1/4 left-1/4 w-80 h-80 bg-[#00B38E]/10 rounded-full blur-[100px] pointer-events-none animate-pulse-glow"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-amber-500/5 rounded-full blur-[100px] pointer-events-none animate-pulse-glow" style="animation-delay: 2s;"></div>

    <div class="relative z-10 max-w-4xl w-full px-2 my-auto">
      <div class="bg-white/85 backdrop-blur-2xl rounded-[2.5rem] shadow-[0_25px_50px_-12px_rgba(0,40,30,0.06)] border border-white/60 p-6 sm:p-10 md:p-12 text-center space-y-8 relative overflow-hidden">
        
        <div class="space-y-4 relative z-10">
          <h1 class="text-2xl sm:text-4xl md:text-5xl font-black leading-[1.15] text-slate-800 tracking-tight">
            Sistem Permohonan Informasi <br>
            <span class="bg-gradient-to-r from-[#006854] via-[#009A7A] to-[#00B38E] bg-clip-text text-transparent">
              Stasiun Meteorologi Zainuddin Abdul Madjid
            </span>
          </h1>
          <p class="text-slate-500 text-xs sm:text-sm leading-relaxed font-medium max-w-2xl mx-auto">
            Ajukan permohonan informasi meteorologi secara online, cepat, aman, dan terverfikasi resmi.
          </p>
        </div>


        <div class="pt-1 flex flex-col sm:flex-row gap-3 max-w-md mx-auto relative z-10">
          <a href="{{ route('login') }}"
             class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-extrabold text-xs sm:text-sm bg-gradient-to-r from-[#009A7A] to-[#006854] text-white hover:from-[#006854] hover:to-[#004D3E] shadow-lg shadow-[#009A7A]/10 transition transform hover:-translate-y-0.5 w-full sm:w-1/2 group">
            Mulai Pengajuan <span class="ml-1.5 group-hover:translate-x-1 transition-transform">→</span>
          </a>
          <a href="{{ route('register') }}"
             class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-extrabold text-xs sm:text-sm text-[#006854] bg-white border border-[#BCDDD2] hover:bg-[#E6F2EE] transition transform hover:-translate-y-0.5 w-full sm:w-1/2">
            Registrasi Pemohon
          </a>
        </div>
      </div>
    </div>

    <div class="relative z-10 w-full text-center pt-8 pb-2">
      <a href="#download-center" class="inline-flex flex-col items-center gap-1.5 group text-[#006854] font-bold text-xs transition duration-300">
        <span class="bg-white/80 backdrop-blur-md px-4 py-2 rounded-full shadow-sm border border-white/40 tracking-wide text-[10px] text-slate-600 group-hover:text-[#009A7A] transition-all">Lihat Formulir Acuan & Berkas Resmi</span>
        <svg class="w-4 h-4 animate-bounce-slow text-[#009A7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
      </a>
    </div>

  </section>

  <section id="download-center" class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 scroll-mt-24">
    <div class="bg-white/75 backdrop-blur-2xl rounded-[2rem] shadow-[0_20px_40px_-12px_rgba(0,30,20,0.04)] border border-white/60 p-5 sm:p-8 space-y-6 relative overflow-hidden">
      
      <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-slate-200/50 pb-4 gap-3 text-center md:text-left relative z-10">
        <div>
          <h2 class="text-base sm:text-lg font-black text-slate-800 tracking-tight flex items-center justify-center md:justify-start gap-2">
            📂 Pusat Unduhan Dokumen & Berkas Acuan Resmi
          </h2>
          <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Disarankan mengunduh untuk mengetahui kelengkapan berkas administrasi pengajuan.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 relative z-10">
        @if(isset($templates) && $templates->count() > 0)
          @foreach($templates as $t)
            <div class="p-4 sm:p-5 bg-white border border-white rounded-[1.25rem] shadow-sm flex flex-col justify-between hover:border-[#009A7A]/50 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 group">
              
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-rose-600 text-white rounded-xl flex items-center justify-center font-black text-[10px] shrink-0 shadow-sm shadow-rose-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  <span class="px-2 py-0.5 bg-amber-500/10 text-amber-700 font-black text-[8px] rounded uppercase tracking-wider">
                    E-FORM
                  </span>
                </div>
                
                <div class="space-y-1">
                  <h4 class="font-black text-slate-800 text-xs sm:text-sm tracking-tight leading-snug group-hover:text-[#006854] transition-colors line-clamp-2 min-h-[36px] text-left">
                    {{ $t->nama_dokumen }}
                  </h4>
                  <p class="text-[9px] text-[#009A7A] font-extrabold uppercase tracking-wider">Verified System Document</p>
                </div>
              </div>

              <div class="flex items-center justify-between border-t border-slate-100 pt-3 mt-3 text-xs">
                <span class="text-[10px] text-slate-400 font-bold">
                  💾 Size: <b class="text-slate-600 font-black">{{ $t->ukuran_file }}</b>
                </span>
                <a href="{{ asset('storage/templates/' . $t->file_pdf) }}" download="{{ $t->nama_dokumen }}.pdf"
                   class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 bg-gradient-to-r from-[#009A7A] to-[#006854] text-white font-black text-[11px] rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                   Unduh Berkas
                </a>
              </div>

            </div>
          @endforeach
        @else
          <div class="col-span-1 sm:col-span-2 lg:col-span-3 p-6 bg-white/40 rounded-xl border border-dashed border-[#BCD5CD] text-center flex items-center justify-center gap-2.5 mx-auto w-full max-w-xl shadow-inner">
            <span class="text-xl">✨</span>
            <span class="text-xs font-bold text-slate-500 tracking-wide text-left">Belum ada formulir acuan yang diunggah oleh administrator stasiun.</span>
          </div>
        @endif
      </div>

    </div>
  </section>

  <section id="standar-pelayanan" class="flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8 border-t border-[#A9CFC2]/10 scroll-mt-24">
    <div class="max-w-6xl w-full space-y-8">
      
      <div class="text-center space-y-2">
        <h2 class="text-[10px] font-black tracking-widest text-[#009A7A] uppercase">REGULASI TRANSPARANSI PUBLIK</h2>
        <h3 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Standar Pelayanan Operasional</h3>
        <p class="text-slate-400 text-xs max-w-xl mx-auto font-medium">Mekanisme permohonan diproses akuntabel berdasarkan landasan hukum nasional.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        
        <div class="lg:col-span-7 bg-white border border-white/80 p-5 sm:p-6 rounded-[1.75rem] shadow-sm space-y-4 flex flex-col justify-between">
          <h4 class="text-sm font-black text-[#006854] flex items-center gap-2">
            <span class="p-2 bg-[#E6F2EE] text-[#009A7A] rounded-lg text-sm shadow-sm">📋</span>
            Kelengkapan Dokumen Sesuai Kategori Segmen
          </h4>
          <ul class="space-y-3 text-xs text-slate-600 font-medium">
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-[#009A7A] mt-1.5 shrink-0"></span>
              <p><strong class="text-slate-800 block">Surat Permohonan Resmi (Semua User):</strong> Memuat kop surat instansi/umum resmi, parameter data cuaca, dan tujuan penggunaan.</p>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-[#009A7A] mt-1.5 shrink-0"></span>
              <p><strong class="text-slate-800 block">Identitas & Slip PNBP (User Umum/Bisnis):</strong> Menyertakan pindaian KTP/Paspor serta bukti setoran kas negara perbendaharaan PNBP.</p>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-[#009A7A] mt-1.5 shrink-0"></span>
              <p><strong class="text-slate-800 block">Dispensasi Riset Pendidikan (User Akademik):</strong> Wajib melampirkan Surat Pengantar Kampus, Proposal Riset, dan Surat Pernyataan Non-Komersil.</p>
            </li>
          </ul>
        </div>

        <div class="lg:col-span-5 grid grid-cols-1 gap-3">
          <div class="bg-white border border-white/60 p-4 rounded-xl shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-[#006854] to-[#008166] text-white rounded-lg flex items-center justify-center font-bold text-lg shadow-sm">🕒</div>
            <div>
              <h5 class="text-[9px] font-black text-[#006854] uppercase tracking-wider">Jam Operasional</h5>
              <p class="text-sm font-black text-slate-800">Senin - Jumat (08.00 - 16.00 WITA)</p>
            </div>
          </div>
          <div class="bg-white border border-white/60 p-4 rounded-xl shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-[#009A7A] to-[#00B38E] text-white rounded-lg flex items-center justify-center font-black text-sm shadow-sm">14H</div>
            <div>
              <h5 class="text-[9px] font-black text-[#009A7A] uppercase tracking-wider">Durasi Waktu</h5>
              <p class="text-sm font-black text-slate-800">Maksimal 14 Hari Kerja Proses</p>
            </div>
          </div>
          <div class="bg-white border border-white/60 p-4 rounded-xl shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-slate-700 to-slate-800 text-white rounded-lg flex items-center justify-center font-black text-sm shadow-sm">Rp</div>
            <div>
              <h5 class="text-[9px] font-black text-slate-400 uppercase tracking-wider">Ketetapan Hukum</h5>
              <p class="text-sm font-black text-slate-800">PP No. 47 Tahun 2018 (Acuan Tarif)</p>
            </div>
          </div>
        </div>

      </div>

      <div class="bg-white border border-white/60 p-5 sm:p-6 rounded-[1.75rem] shadow
      -sm space-y-4">
        <h4 class="text-xs font-black tracking-widest uppercase text-[#006854] flex items-center gap-1.5">
          <span class="w-1.5 h-3.5 bg-[#006854] rounded"></span> Alur Tahapan Verifikasi Berkas Pemohon
        </h4>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2 text-center text-[10px] font-extrabold text-slate-600">
          <div class="bg-[#EBF4F1]/40 p-2.5 rounded-lg border border-slate-100"><span class="block font-black text-[#006854] text-xs mb-0.5">01</span>Pengajuan Permohonan</div>
          <div class="bg-[#EBF4F1]/40 p-2.5 rounded-lg border border-slate-100"><span class="block font-black text-[#006854] text-xs mb-0.5">02</span>Pemeriksaan berkas dan ketersediaan informasi</div>
          <div class="bg-[#EBF4F1]/40 p-2.5 rounded-lg border border-slate-100"><span class="block font-black text-[#006854] text-xs mb-0.5">03</span>pembuatan dan pengiriman kode billing</div>
          <div class="bg-[#EBF4F1]/40 p-2.5 rounded-lg border border-slate-100"><span class="block font-black text-[#006854] text-xs mb-0.5">04</span>pembayaran dan pembuatan kuitansi</div>
          <div class="bg-[#EBF4F1]/40 p-2.5 rounded-lg border border-slate-100"><span class="block font-black text-[#006854] text-xs mb-0.5">05</span>Proses pengolahan informasi oleh petugas</div>
          <div class="bg-[#EBF4F1]/40 p-2.5 rounded-lg border border-slate-100"><span class="block font-black text-[#006854] text-xs mb-0.5">06</span>Proses quality control</div>
          <div class="bg-gradient-to-br from-[#E1EFEA] to-[#DCEFEA] border border-[#009A7A] text-[#006854] shadow-sm p-2.5 rounded-lg font-black">
            <span class="block font-black text-[#009A7A] text-xs mb-0.5">07</span>Pengiriman data/informasi yang diajukan
          </div>
        </div>
      </div>

      <footer class="pt-6 border-t border-[#A9CFC2]/20 flex flex-col md:flex-row items-center justify-between gap-3 text-[11px] text-slate-500 font-medium">
        <div class="flex flex-wrap justify-center gap-x-4 gap-y-0.5">
          <span><strong class="text-[#006854]">Hubungi Kami:</strong> 08113901079</span>
          <span class="text-slate-300">•</span>
          <span><strong class="text-[#006854]">E-Mail:</strong> bmkgstametzam@gmail.com</span>
          <span class="text-slate-300">•</span>
          <span><strong class="text-[#006854]">Instagram:</strong> @infobmkgntb</span>
        </div>
        <div class="text-slate-400 font-semibold tracking-wide">
          © 2026 BMKG Stamet ZAM. All Rights Reserved.
        </div>
      </footer>

    </div>
  </section>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMKG | Daftar Akun</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    html { font-family: 'Inter', sans-serif; }
  </style>
</head>

<!-- Mengubah background dasar menjadi warna mint pastel teduh (Muted & Matte) -->
<body class="min-h-screen bg-[#DCEFEA] text-slate-700 antialiased selection:bg-[#009A7A] selection:text-white flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden bg-cover bg-top bg-no-repeat"
      style="background-image: url('{{ asset('logo/rinjani.jpg') }}'); bg-blend-mode: multiply;">

  <!-- Darker Muted Gradient Overlay untuk meredam pendaran cahaya dari background -->
  <div class="absolute inset-0 bg-gradient-to-b from-[#2C4A41]/30 via-[#DCEFEA]/85 to-[#DCEFEA] z-0"></div>

  <!-- Container Utama dengan Efek Matte Soft-Mint-Grey (Tidak Silau) -->
  <div class="relative z-10 w-full max-w-4xl bg-[#F4FAF8]/95 backdrop-blur-md rounded-3xl shadow-xl border border-[#A9CFC2]/40 overflow-hidden grid md:grid-cols-2">

    <!-- LEFT INFO SECTION -->
    <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-[#006854] to-[#004D3E] text-white p-10 relative overflow-hidden">
      <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/5 rounded-full blur-2xl"></div>
      <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-[#009A7A]/20 rounded-full blur-2xl"></div>

      <div class="space-y-6 relative z-10">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-white/80 rounded-xl flex items-center justify-center p-2 border border-[#006854]/10 shadow-sm">
            <img src="{{ asset('logo/logo.png') }}" class="w-full h-full object-contain" alt="Logo BMKG">
          </div>
          <div>
            <h2 class="text-sm font-extrabold tracking-wide text-white">BMKG</h2>
            <p class="text-[11px] font-bold text-[#E8F7F4]/80">Stasiun Meteorologi Zainuddin Abdul Madjid</p>
          </div>
        </div>

        <h2 class="text-2xl font-black leading-tight tracking-tight pt-4">
          Sistem Permohonan Informasi <br>
          <span class="text-[#E8F7F4] drop-shadow-sm">Stasiun Meteorologi Zainuddin Abdul Madjid</span>
        </h2>

        <p class="text-[#E8F7F4]/90 text-xs sm:text-sm leading-relaxed font-medium">
          Daftar akun untuk mengakses layanan permohonan informasi meteorologi secara online. Proses pembuatan akun gratis, aman, dan selesai dalam 1 menit.
        </p>
      </div>

      <div class="relative z-10 pt-6 border-t border-white/20 flex items-center justify-between">
        <span class="text-[10px] font-extrabold text-[#006854] px-2.5 py-1 bg-[#E8F7F4] rounded-md uppercase tracking-wider shadow-sm">
          Budaya Kerja BerAKHLAK
        </span>
        <span class="text-[10px] text-[#E8F7F4]/60 font-semibold">© 2026 BMKG Stamet ZAM</span>
      </div>
    </div>


    <!-- RIGHT FORM SECTION -->
    <!-- Mengubah background form dari putih silau menjadi putih krem buram lembut (#F4FAF8) -->
    <div class="p-8 sm:p-10 flex flex-col justify-center bg-[#F4FAF8] overflow-y-auto max-h-[90vh] md:max-h-none">
      
      <div class="flex md:hidden items-center justify-center gap-3 mb-4">
        <div class="w-10 h-10 bg-white/80 rounded-xl flex items-center justify-center p-2 border border-[#006854]/10 shadow-sm">
          <img src="{{ asset('logo/logo.png') }}" class="w-full h-full object-contain" alt="Logo BMKG">
        </div>
        <div class="text-left">
          <h2 class="text-xs font-extrabold tracking-wide text-[#006854]">BMKG INDONESIA</h2>
          <p class="text-[10px] font-bold text-[#009A7A]">Stamet Zainuddin Abdul Madjid</p>
        </div>
      </div>

      <div class="text-center md:text-left mb-5">
        <h3 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Daftar Akun Baru</h3>
        <p class="text-slate-500 text-xs sm:text-sm font-medium mt-1">Lengkapi data di bawah untuk membuat akun baru</p>
      </div>

      {{-- GLOBAL ERROR --}}
      @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-sm">
          <span>⚠️</span> {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('register.process') }}" method="POST" class="space-y-3.5">
        @csrf

        <!-- Nama Lengkap Field -->
        <div>
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Nama Lengkap</label>
          <input type="text" name="name" value="{{ old('name') }}" required
            placeholder="Masukkan nama lengkap Anda"
            class="w-full mt-1 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
          @error('name')
            <small class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</small>
          @enderror
        </div>

        <!-- Email Field -->
        <div>
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required
            placeholder="contoh@email.com"
            class="w-full mt-1 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
          @error('email')
            <small class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</small>
          @enderror
        </div>

        <!-- Password Field -->
        <div>
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Password</label>
          <input type="password" name="password" required
            placeholder="••••••••"
            class="w-full mt-1 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
          @error('password')
            <small class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</small>
          @enderror
        </div>

        <!-- Konfirmasi Password Field -->
        <div>
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Konfirmasi Password</label>
          <input type="password" name="password_confirmation" required
            placeholder="••••••••"
            class="w-full mt-1 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          class="w-full py-3 mt-2 rounded-xl bg-[#009A7A] text-white font-bold text-sm hover:bg-[#006854] shadow-md shadow-[#009A7A]/10 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-[#009A7A]/30">
          Daftar Akun
        </button>

        <!-- Login Link -->
        <p class="text-center text-xs sm:text-sm text-slate-500 mt-4 font-medium">
          Sudah punya akun?
          <a href="{{ route('login') }}" class="text-[#006854] font-bold hover:text-[#009A7A] hover:underline transition">
            Login di sini
          </a>
        </p>
      </form>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @if (session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil 🎉',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false,
        background: '#ffffff',
        iconColor: '#009A7A',
        customClass: {
          title: 'font-extrabold text-slate-900',
          popup: 'rounded-2xl shadow-xl border border-slate-100'
        }
      });
    });
  </script>
  @endif

</body>
</html>
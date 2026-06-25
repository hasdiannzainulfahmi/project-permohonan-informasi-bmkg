<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMKG | Register</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    html { font-family: 'Inter', sans-serif; }
  </style>
</head>

<body class="min-h-screen bg-emerald-50 flex items-center justify-center px-6">

<div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

  <!-- LEFT INFO -->
<div class="hidden md:flex flex-col justify-center bg-gradient-to-br from-emerald-700 to-teal-800 text-white p-12">
  <div class="space-y-6">
    <div class="flex items-center gap-3">
      <!-- Logo lebih jelas: putih kecil, logo besar, ring bulat warna -->
      <div class="w-20 h-12 rounded-md bg-white flex items-center justify-center shadow-sm ring-1 ring-emerald-400">
        <img src="{{ asset('logo/bmk.png') }}" 
             class="w-8 h-8 object-contain rounded-full" 
             alt="Logo BMKG">
      </div>

      <div>
        <h2 class="text-xl font-extrabold">BMKG</h2>
        <p class="text-sm text-emerald-200">Layanan Informasi BMKG Stasiun meteorologi Zainudin Abdul Majid</p>
      </div>
    </div>

    <h1 class="text-3xl font-extrabold leading-tight">
      Sistem Permohonan Informasi Stasiun Meteorologi Zainuddin Abdul Madjid
    </h1>
    <p class="text-emerald-100 text-sm leading-relaxed">
      Daftar akun untuk mengakses layanan permohonan data meteorologi secara online.
    </p>
  </div>
</div>


  <!-- RIGHT FORM -->
  <div class="p-10">
    <h3 class="text-2xl font-bold text-slate-800 mb-6 text-center">Daftar Akun</h3>

    {{-- GLOBAL ERROR --}}
    @if ($errors->any())
      <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-xl text-sm">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST" class="space-y-5">
      @csrf

      <!-- Nama -->
      <div>
        <label class="text-sm font-semibold text-slate-600">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required
          placeholder="Nama Lengkap"
          class="w-full mt-1 px-4 py-3 rounded-xl border focus:ring-2 focus:ring-emerald-500 outline-none">
        @error('name')
          <small class="text-red-600">{{ $message }}</small>
        @enderror
      </div>

      <!-- Email -->
      <div>
        <label class="text-sm font-semibold text-slate-600">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required
          placeholder="contoh@email.com"
          class="w-full mt-1 px-4 py-3 rounded-xl border focus:ring-2 focus:ring-emerald-500 outline-none">
        @error('email')
          <small class="text-red-600">{{ $message }}</small>
        @enderror
      </div>

      <!-- Password -->
      <div>
        <label class="text-sm font-semibold text-slate-600">Password</label>
        <input type="password" name="password" required
          placeholder="••••••••"
          class="w-full mt-1 px-4 py-3 rounded-xl border focus:ring-2 focus:ring-emerald-500 outline-none">
        @error('password')
          <small class="text-red-600">{{ $message }}</small>
        @enderror
      </div>

      <!-- Konfirmasi Password -->
      <div>
        <label class="text-sm font-semibold text-slate-600">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required
          placeholder="••••••••"
          class="w-full mt-1 px-4 py-3 rounded-xl border focus:ring-2 focus:ring-emerald-500 outline-none">
      </div>

      <!-- Button -->
      <button
        type="submit"
        class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold hover:scale-105 transition">
        Daftar
      </button>

      <p class="text-center text-sm text-slate-500 mt-4">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-emerald-600 font-semibold hover:underline">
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
      showConfirmButton: false
    });
  });
</script>
@endif

</body>
</html>

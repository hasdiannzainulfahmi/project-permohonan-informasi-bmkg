<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMKG | Sistem Permohonan Data</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    html { font-family: 'Inter', sans-serif; }
  </style>
</head>

<body class="min-h-screen bg-emerald-50 text-slate-800">

<!-- ================= HERO LANDING ================= -->
<section class="min-h-screen relative flex items-center justify-center text-white overflow-hidden">
  <!-- Background image -->
<div class="absolute inset-0 bg-cover bg-center"
     style="background-image: url('{{ asset('logo/rinjani.jpg') }}');">

    <!-- Overlay lebih transparan -->
    <div class="absolute inset-0 bg-gradient-to-br 
                from-emerald-900/50 
                via-emerald-800/40 
                to-teal-700/30">
    </div>
</div>

  <!-- Glass card (lebih transparan) -->
  <div class="relative z-10 max-w-3xl mx-auto px-6">
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-3xl shadow-2xl p-8 md:p-12 text-center">

     <div class="flex justify-center mb-6">
  <div class="w-20 h-20 flex items-center justify-center">

       <a href="" class="d-flex align-items-center">
                <img src="{{ asset('logo/logo.png') }}"
                     alt="Logo"
                     style="width:90px; height:90px; object-fit:contain;">
            </a>
         
  </div>
</div>

      <h1 class="text-3xl md:text-3xl font-extrabold leading-tight">
      Sistem Permohonan Informasi Stasiun Meteorologi Zainuddin Abdul Madjid
      </h1>

      <p class="mt-4 text-emerald-100 max-w-xl mx-auto text-base md:text-lg">
        Ajukan permohonan informasi meteorologi secara online.
        Cepat, aman, dan terverifikasi resmi.
      </p>

      <!-- CTA -->
      <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('login') }}"
           class="inline-flex items-center justify-center px-7 py-3 rounded-xl font-semibold bg-white text-emerald-700
                  hover:bg-emerald-50 shadow-lg transition transform hover:scale-[1.02]
                  focus:outline-none focus:ring-4 focus:ring-white/40">
          Masuk
        </a>

        <a href="{{ route('register') }}"
           class="inline-flex items-center justify-center px-7 py-3 rounded-xl font-semibold text-white
                  bg-gradient-to-r from-emerald-600 to-teal-600 shadow-lg transition transform hover:scale-[1.02]
                  focus:outline-none focus:ring-4 focus:ring-emerald-300/60">
          Daftar Akun
        </a>
      </div>

      <p class="mt-5 text-sm text-emerald-200">
        Baru pertama kali? Daftar gratis, cuma 1 menit 🚀
      </p>
    </div>
  </div>
</section>

</body>
</html>

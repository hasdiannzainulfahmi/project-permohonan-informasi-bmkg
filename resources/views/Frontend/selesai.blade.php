<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>BMKG | Monitoring Status Permohonan Data</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    html { font-family: 'Inter', sans-serif; }
    /* Custom scrollbar halus anti-silau */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #E1EFEA; }
    ::-webkit-scrollbar-thumb { background: #A9CFC2; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #009A7A; }
  </style>
</head>

<body class="min-h-screen bg-[#DCEFEA] text-slate-700 antialiased selection:bg-[#009A7A] selection:text-white flex items-center justify-center p-4 sm:p-6 lg:p-8 relative bg-cover bg-top bg-no-repeat"
      style="background-image: url('{{ asset('logo/rinjani.jpg') }}'); bg-blend-mode: multiply;">

  <div class="absolute inset-0 bg-gradient-to-b from-[#2C4A41]/30 via-[#DCEFEA]/85 to-[#DCEFEA] z-0"></div>

  <div class="relative z-10 w-full max-w-3xl bg-[#F4FAF8]/95 backdrop-blur-md rounded-3xl shadow-xl border border-[#A9CFC2]/40 p-6 sm:p-8 md:p-10">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-[#D1E6DF] pb-5 mb-8">
      <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#E6F2EE] border border-[#BCDDD2] text-[#006854] font-bold text-xs sm:text-sm rounded-xl shadow-sm hover:bg-[#D1E6DF] transition transform hover:-translate-y-0.5">
          ⬅ Kembali ke Home
        </a>
      </div>
      
      <div class="flex items-center gap-3 self-end sm:self-auto">
        <div class="w-10 h-10 bg-white/80 rounded-xl flex items-center justify-center p-1.5 border border-[#006854]/10 shadow-sm">
          <img src="{{ asset('logo/logo.png') }}" alt="Logo BMKG" class="w-full h-full object-contain">
        </div>
        <div class="text leading-tight">
          <h2 class="text-xs font-extrabold text-[#006854] tracking-wide">BMKG</h2>
          <p class="text-[10px] font-bold text-[#009A7A]">Stamet Zainuddin Abdul Madjid</p>
        </div>
      </div>
    </div>

    <div class="text-center sm:text-left mb-6">
      <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">
        Monitoring Status Permohonan Data
      </h1>
      <p class="text-slate-500 text-xs sm:text-sm font-medium mt-1">
        Periksa berkas pemrosesan data meteorologi Anda secara aktual di bawah ini.
      </p>
    </div>

    {{-- CARD STATUS UTAMA --}}
    <div class="bg-[#EBF4F1]/70 border border-[#BCD5CD]/70 rounded-2xl p-6 sm:p-8 text-center shadow-sm">

        @if(isset($permohonan) && $permohonan)

            @php
                $status = strtolower($permohonan->status ?? '');
            @endphp

            {{-- STATUS: PENDING --}}
            @if($status === 'pending')
                <div class="space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-100/80 border border-amber-200 flex items-center justify-center text-3xl shadow-sm">
                        ⏳
                    </div>

                    <div class="space-y-1">
                        <h2 class="text-base sm:text-lg font-black text-amber-800 uppercase tracking-wide">
                            Menunggu Pembayaran
                        </h2>
                        <p class="text-slate-500 text-xs sm:text-sm font-medium max-w-md mx-auto leading-relaxed">
                            Permohonan Anda telah diverifikasi dan disetujui. Silakan selesaikan tagihan transaksi untuk mengunduh produk data.
                        </p>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('pembayaran.form', $permohonan->id) }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#009A7A] hover:bg-[#006854] text-white font-bold text-sm shadow-md shadow-[#009A7A]/10 transition transform hover:-translate-y-0.5">
                            💳 Lanjutkan Pembayaran
                        </a>
                    </div>
                </div>

            {{-- STATUS: DIPROSES --}}
            @elseif($status === 'proses' || $status === 'diproses')
                <div class="space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-sky-100/80 border border-sky-200 flex items-center justify-center text-3xl shadow-sm animate-pulse">
                        🔄
                    </div>
                    <div class="space-y-1">
                        <h2 class="text-base sm:text-lg font-black text-sky-800 uppercase tracking-wide">
                            Sedang Diproses
                        </h2>
                        <p class="text-slate-500 text-xs sm:text-sm font-medium max-w-md mx-auto leading-relaxed">
                            Tim teknis operasional kami sedang melakukan pengemasan dan kendali mutu (*quality control*) pada data Anda.
                        </p>
                    </div>
                </div>

            {{-- STATUS: SELESAI --}}
            @elseif($status === 'selesai')
                <div class="space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-100/80 border border-emerald-200 flex items-center justify-center text-3xl shadow-sm">
                        ✅
                    </div>
                    <div class="space-y-1">
                        <h2 class="text-base sm:text-lg font-black text-emerald-800 uppercase tracking-wide">
                            Permohonan Selesai
                        </h2>
                    </div>

                    <div class="pt-2">
                        @if($permohonan->file_hasil)
                            <a href="{{ asset('storage/'.$permohonan->file_hasil) }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#009A7A] hover:bg-[#006854] text-white font-bold text-sm shadow-md shadow-[#009A7A]/10 transition transform hover:-translate-y-0.5">
                                ⬇️ Download File Hasil Data
                            </a>
                        @else
                            <p class="text-slate-400 text-xs sm:text-sm font-semibold bg-slate-100 py-2.5 px-4 rounded-xl border border-slate-200 inline-block">
                                ⚠️ Dokumen hasil sedang diunggah oleh admin.
                            </p>
                        @endif
                    </div>
                </div>

            {{-- STATUS: DITOLAK (DENGAN ALASAN PENOLAKAN DARI ADMIN) --}}
            @elseif($status === 'ditolak')
                <div class="space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-red-100/80 border border-red-200 flex items-center justify-center text-3xl shadow-sm">
                        ❌
                    </div>
                    <div class="space-y-1">
                        <h2 class="text-base sm:text-lg font-black text-red-800 uppercase tracking-wide">
                            Permohonan Ditolak / Dibatalkan
                        </h2>
                        <p class="text-slate-500 text-xs sm:text-sm font-medium max-w-md mx-auto leading-relaxed">
                            Mohon maaf, pengajuan berkas permohonan informasi meteorologi Anda tidak dapat kami proses karena alasan teknis berikut:
                        </p>
                    </div>

                    <div class="mt-4 p-4 rounded-xl bg-red-50 border border-red-200 text-left max-w-md mx-auto shadow-xs">
                        <span class="text-[10px] font-extrabold text-red-800 uppercase tracking-wider block">Catatan / Alasan dari Petugas:</span>
                        <p class="text-xs sm:text-sm font-semibold text-red-700 mt-1 leading-relaxed">
                            "{{ $permohonan->alasan_ditolak ?? 'Berkas tidak memenuhi persyaratan dokumen administrasi BMKG.' }}"
                        </p>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('permohonan.form') }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-red-300 text-red-700 text-xs font-bold shadow-sm hover:bg-red-50 transition transform hover:-translate-y-0.5">
                            🔄 Ajukan Ulang Permohonan Baru
                        </a>
                    </div>
                </div>

            {{-- STATUS TIDAK DIKENALI --}}
            @else
                <p class="text-slate-400 text-xs sm:text-sm font-semibold">
                    Status rekam jejak permohonan belum diterbitkan.
                </p>
            @endif

        {{-- TIDAK ADA DATA PERMOHONAN --}}
        @else
            <div class="space-y-3 py-4">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-3xl shadow-sm">
                    📄
                </div>
                <h2 class="text-base sm:text-lg font-black text-slate-400 uppercase tracking-wide">
                    Belum Ada Riwayat
                </h2>
                <p class="text-slate-400 text-xs sm:text-sm font-medium">
                    Anda belum memiliki riwayat pengajuan permohonan informasi data cuaca.
                </p>
            </div>
        @endif

    </div>

    @if(isset($permohonan) && $permohonan && $permohonan->status !== 'ditolak')
        <div class="mt-6 flex justify-center sm:justify-end">
            <a href="{{ route('invoice.data', $permohonan->id_permohonan) }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-[#BCD5CD] text-[#006854] text-xs font-bold shadow-sm hover:bg-[#E6F2EE] transition transform hover:-translate-y-0.5">
               📄 Unduh Cetakan Invoice
            </a>
        </div>
    @endif
  </div>

  {{-- SWEETALERT POPUP HANDLER (Anti-Silau Matte Theme) --}}
  <script>
    const swalConfig = {
      background: '#ffffff',
      confirmButtonColor: '#009A7A',
      customClass: { popup: 'rounded-2xl shadow-xl border border-slate-100 text-slate-800' }
    };

    @if(session('success'))
      Swal.fire({ ...swalConfig, icon: 'success', title: 'Berhasil!', text: @json(session('success')) });
    @endif

    @if(session('error'))
      Swal.fire({ ...swalConfig, icon: 'error', title: 'Gagal!', text: @json(session('error')) });
    @endif
  </script>

</body>
</html>
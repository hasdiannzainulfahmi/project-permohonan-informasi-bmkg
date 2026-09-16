<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>BMKG | Monitoring Status Permohonan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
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

  <div class="relative z-10 w-full max-w-5xl bg-[#F4FAF8]/95 backdrop-blur-md rounded-3xl shadow-xl border border-[#A9CFC2]/40 p-5 sm:p-7 md:p-9">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-[#D1E6DF] pb-5 mb-6">
      <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('home') }}" 
           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#E6F2EE] border border-[#BCDDD2] text-[#006854] font-bold text-xs sm:text-sm rounded-xl shadow-sm hover:bg-[#D1E6DF] transition transform hover:-translate-y-0.5">
          <svg xmlns="http://www.w3.org/2000/xl" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
          </svg>
          Kembali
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

    <div class="text-center mb-6">
      <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">
        Monitoring Status Permohonan Data
      </h1>
    </div>

    @if($permohonan)

      {{-- STATUS BADGE --}}
      <div class="text-center mb-8">
        <span class="inline-flex px-5 py-1.5 rounded-full text-xs font-bold tracking-wide shadow-sm uppercase
          @if($permohonan->status == 'pending')
            bg-amber-100 text-amber-800 border border-amber-200
          @elseif($permohonan->status == 'diproses')
            bg-sky-100 text-sky-800 border border-sky-200
          @elseif($permohonan->status == 'selesai')
            bg-emerald-100 text-emerald-800 border border-emerald-200
          @endif">
          Status: {{ $permohonan->status }}
        </span>
      </div>

      {{-- ================= CARD STATUS FILE BILLING ================= --}}
      <div class="flex justify-center mb-8">
        @if(!$permohonan->file_billing)
          <div class="bg-[#EBF4F1] border border-[#BCD5CD] rounded-2xl p-6 text-center w-full max-w-md shadow-sm">
            <div class="text-4xl mb-2">⏳</div>
            <h3 class="font-extrabold text-[#006854] text-base mb-1">Permohonan Sedang Ditinjau</h3>
            <p class="text-xs text-slate-500 leading-relaxed font-medium">
              Berkas Anda sedang diverifikasi oleh petugas operasional. Silakan periksa halaman ini secara berkala sampai file nota billing diterbitkan.
            </p>
          </div>
        @else
          <div class="bg-[#F4FAF8] border border-[#A9CFC2] rounded-2xl p-6 text-center w-full max-w-lg shadow-sm space-y-4">
            <div class="flex items-center justify-center mx-auto w-12 h-12 rounded-xl bg-[#E1ECE8] text-xl">📄</div>
            
            <div>
              <h3 class="font-black text-slate-800 text-base">Nota Billing Penerimaan Negara Terbit</h3>
              <p class="text-xs text-slate-500 mt-0.5 leading-relaxed font-medium">
                Silakan unduh file billing resmi, kemudian selesaikan transaksi sesuai dengan nominal instruksi pembayaran.
              </p>
            </div>

            <div class="flex flex-wrap gap-2 justify-center pt-1">
              <a href="{{ asset('storage/'.$permohonan->file_billing) }}" target="_blank"
                 class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#006854] hover:bg-[#004D3E] text-white text-xs font-bold rounded-xl shadow-sm transition">
                📥 Unduh Berkas Billing
              </a>
              
              <button type="button" onclick="openTransferFoto()"
                      class="px-4 py-2.5 rounded-xl text-xs font-bold text-white transition shadow-sm
                      {{ $permohonan->bukti_pembayaran ? 'bg-sky-600 hover:bg-sky-700' : 'bg-[#009A7A] hover:bg-[#006854]' }}">
                {{ $permohonan->bukti_pembayaran ? '🔄 Perbarui Bukti Bayar' : '📤 Unggah Bukti Bayar' }}
              </button>
            </div>

            <div class="border-t border-[#D1E6DF] pt-3 text-left bg-[#EBF4F1]/60 px-4 py-3 rounded-xl">
              <span class="text-[10px] font-bold text-[#006854] uppercase tracking-wider block">Rekening Tujuan Transaksi:</span>
              <p class="text-sm font-extrabold text-slate-800 mt-0.5">
                {{ optional($permohonan->pembayaran)->no_pembayaran }}
                <span class="text-xs font-bold text-[#009A7A] ml-1">({{ optional($permohonan->pembayaran)->metode_pembayaran }})</span>
              </p>
            </div>
          </div>
        @endif
      </div>

      {{-- DETAIL INFORMASI GRID --}}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-8">
        <div class="bg-[#EBF4F1]/60 border border-[#BCD5CD]/70 rounded-2xl p-5 shadow-sm space-y-3">
          <h3 class="text-xs font-bold text-[#006854] uppercase tracking-wider border-b border-[#D1E6DF] pb-1.5">Detail Pengajuan</h3>
          <ul class="text-xs sm:text-sm font-medium text-slate-600 space-y-2">
            <li class="flex justify-between"><span>Nomor Invoice:</span><strong class="text-slate-800">#{{ $permohonan->id_permohonan }}</strong></li>
            <li class="flex justify-between"><span>Tanggal Pengajuan:</span><span class="text-slate-800">{{ $permohonan->created_at->format('d-m-Y') }}</span></li>
            <li class="flex justify-between"><span>Rentang Periode:</span><span class="text-slate-800 font-semibold">{{ $permohonan->priode_mulai }} s/d {{ $permohonan->priode_sampai }}</span></li>
            
            @php
              // Hitung akumulasi total tarif dari seluruh parameter informasi yang diajukan
              $grandTotal = 0;
              $mulai = \Carbon\Carbon::parse($permohonan->priode_mulai);
              $sampai = \Carbon\Carbon::parse($permohonan->priode_sampai);
              $jumlahHari = $mulai->diffInDays($sampai) + 1;

              foreach($permohonan->informasis as $info) {
                  $tarifPerHari = (float) preg_replace('/[^0-9]/', '', $info->tarif);
                  $grandTotal += ($jumlahHari * $tarifPerHari);
              }
            @endphp
            
            <li class="flex justify-between items-center bg-[#006854]/5 px-2 py-1 rounded-lg border border-[#006854]/10 mt-1">
              <span>Estimasi Biaya:</span>
              <span class="text-[#006854] font-extrabold text-sm">
                Rp {{ number_format($grandTotal, 0, ',', '.') }}.00
              </span>
            </li>
          </ul>
        </div>

        <div class="bg-[#EBF4F1]/60 border border-[#BCD5CD]/70 rounded-2xl p-5 shadow-sm flex flex-col justify-between space-y-4">
          <div class="space-y-3">
            <h3 class="text-xs font-bold text-[#006854] uppercase tracking-wider border-b border-[#D1E6DF] pb-1.5">Profil Data Pemohon</h3>
            <ul class="text-xs sm:text-sm font-medium text-slate-600 space-y-2">
              <li class="flex justify-between"><span>Nama Lengkap:</span><span class="text-slate-800 truncate max-w-[180px]">{{ $permohonan->nama }}</span></li>
              <li class="flex justify-between"><span>Nama Instansi:</span><span class="text-slate-800 truncate max-w-[180px]">{{ $permohonan->instansi }}</span></li>
              <li class="flex justify-between"><span>Email Akun:</span><span class="text-slate-500 truncate max-w-[180px]">{{ auth()->user()->email }}</span></li>
              <li class="flex justify-between"><span>Kontak WA:</span><span class="text-slate-800">{{ $permohonan->no_hp }}</span></li>
            </ul>
          </div>
          
          <div class="pt-2">
            <a href="{{ route('invoice.data', $permohonan->id_permohonan) }}"
               class="inline-flex items-center justify-center w-full px-4 py-2 bg-white border border-[#BCD5CD] text-[#006854] text-xs font-bold rounded-xl shadow-sm hover:bg-[#E6F2EE] transition">
              📄 Cetak Dokumen Invoice
            </a>
          </div>
        </div>
      </div>

      {{-- DETAIL TABEL PARAMETER DATA --}}
      <div class="bg-white border border-[#BCD5CD]/70 rounded-2xl shadow-sm overflow-hidden">
        <h3 class="text-xs font-bold text-slate-700 px-5 py-3.5 bg-slate-50/80 border-b border-slate-100 uppercase tracking-wider">
          Rincian Parameter Layanan
        </h3>

        <div class="overflow-x-auto">
          <table class="w-full text-xs sm:text-sm text-left">
            <thead class="bg-[#EBF4F1]/60 text-[#006854] font-bold border-b border-slate-100">
              <tr>
                <th class="px-5 py-3">Nama Produk / Parameter</th>
                <th class="px-5 py-3">Jenis Layanan</th>
                <th class="px-5 py-3">Rentang Tanggal</th>
                <th class="px-5 py-3 text-right">Kalkulasi Tarif</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-600">
              @foreach($permohonan->informasis as $info)
                <tr class="hover:bg-slate-50/50 transition">
                  <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $info->nama_informasi }}</td>
                  <td class="px-5 py-3.5">{{ $permohonan->jenper->nama_jenper ?? '-' }}</td>
                  <td class="px-5 py-3.5 text-xs text-slate-500">{{ $permohonan->priode_mulai }} s/d {{ $permohonan->priode_sampai }}</td>
                  <td class="px-5 py-3.5 text-right">
                    @php
                      $tarifPerHari = (float) preg_replace('/[^0-9]/', '', $info->tarif);
                      $totalTarif = $jumlahHari * $tarifPerHari;
                    @endphp
                    <div class="font-bold text-slate-800">Rp {{ number_format($totalTarif, 0, ',', '.') }}.00</div>
                    <div class="text-[10px] text-slate-400 font-normal mt-0.5">{{ $jumlahHari }} Hari × Rp {{ number_format($tarifPerHari, 0, ',', '.') }}</div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    @else
      <div class="text-center py-16 text-slate-400 font-semibold text-sm">
        📭 Belum ditemukan rekaman berkas permohonan aktif.
      </div>
    @endif
  </div>

  {{-- ================= MODAL UPLOAD BUKTI (MATTE THEME) ================= --}}
  <div id="modalTransferFoto" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 p-4 backdrop-blur-xs">
    <div class="bg-[#F4FAF8] border border-[#A9CFC2] rounded-3xl w-full max-w-md p-6 shadow-2xl space-y-4 animate-scale-up">
      <h2 class="text-base font-black text-slate-800 text-center uppercase tracking-wide">Unggah Bukti Pembayaran</h2>

      @if($permohonan && $permohonan->bukti_pembayaran)
        <div class="text-center bg-[#E1ECE8] py-2 px-3 rounded-xl border border-[#BCD5CD]">
          <span class="text-[11px] font-bold text-slate-400 block">Berkas lama yang terunggah:</span>
          <a href="{{ asset('storage/'.$permohonan->bukti_pembayaran) }}" target="_blank"
             class="inline-block text-[#006854] text-xs font-bold underline hover:text-[#009A7A] mt-0.5">
            🔍 Pratinjau Dokumen Bukti
          </a>
        </div>
      @endif

      <form action="{{ route('permohonan.update.bukti', $permohonan->id_permohonan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block mb-1.5">Pilih File Bukti Pembayaran</label>
          <input type="file" name="bukti_pembayaran" accept="image/*,application/pdf" required
                 class="w-full text-xs font-semibold text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#CCE5DE] file:text-[#006854] hover:file:bg-[#009A7A] hover:file:text-white file:cursor-pointer border border-[#BCD5CD] rounded-xl p-1.5 bg-white">
        </div>

        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeTransferFoto()"
                  class="px-4 py-2 rounded-xl text-xs font-bold bg-[#EBF4F1] border border-[#BCD5CD] text-slate-600 hover:bg-[#DCEFEA]">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#009A7A] text-white hover:bg-[#006854] shadow-sm">
            Simpan Dokumen
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- SWEETALERT POPUP HANDLER --}}
  <script>
    const swalConfig = {
      background: '#ffffff',
      confirmButtonColor: '#009A7A',
      customClass: { popup: 'rounded-2xl shadow-xl border border-slate-100 text-slate-800' }
    };

    @if(session('success'))
      Swal.fire({ ...swalConfig, icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}" });
    @endif

    @if(session('error'))
      Swal.fire({ ...swalConfig, icon: 'error', title: 'Gagal!', text: "{{ session('error') }}" });
    @endif
  </script>

  <script>
    function openTransferFoto() {
      const modal = document.getElementById('modalTransferFoto');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeTransferFoto() {
      const modal = document.getElementById('modalTransferFoto');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  </script>

</body>
</html>
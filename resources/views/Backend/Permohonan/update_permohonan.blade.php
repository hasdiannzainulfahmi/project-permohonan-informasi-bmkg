<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>BMKG | Update Status Permohonan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    html { font-family: 'Inter', sans-serif; }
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
        <a href="{{ route('permohonan.index') }}" 
           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#E6F2EE] border border-[#BCDDD2] text-[#006854] font-bold text-xs sm:text-sm rounded-xl shadow-sm hover:bg-[#D1E6DF] transition transform hover:-translate-y-0.5">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
      </div>
      
      <div class="flex items-center gap-3 self-end sm:self-auto">
        <div class="w-10 h-10 bg-white/80 rounded-xl flex items-center justify-center p-1.5 border border-[#006854]/10 shadow-sm">
          <img src="{{ asset('logo/logo.png') }}" alt="Logo BMKG" class="w-full h-full object-contain">
        </div>
        <div class="text-right leading-tight">
          <h2 class="text-xs font-extrabold text-[#006854] tracking-wide">BMKG INDONESIA</h2>
          <p class="text-[10px] font-bold text-[#009A7A]">Stamet Zainuddin Abdul Madjid</p>
        </div>
      </div>
    </div>

    <div class="text-center mb-6">
      <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">
        Update Status Regulasi Permohonan
      </h1>
    </div>

    @php
      $currentStatus = trim(strtolower($p->status));
      $hasFileHasil = !empty($p->file_hasil); 
    @endphp

    @if($currentStatus != 'selesai')
      <form id="statusForm" action="{{ route('permohonan.updateStatus', $p->id_permohonan) }}" method="POST" enctype="multipart/form-data" class="space-y-6 mb-6">
        @csrf

        <div class="bg-[#EBF4F1]/60 border border-[#BCD5CD]/70 rounded-2xl p-5 shadow-sm">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            
            <div>
              <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block mb-1.5">Ubah Status</label>
              <select name="status" id="statusSelect" required
                      class="w-full px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-white cursor-pointer font-semibold text-slate-700">
                
                @if($currentStatus == 'pending')
                  <option value="pending" selected>Menunggu Pembayaran</option>
                @endif
                
                <option value="proses" {{ $currentStatus == 'proses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai">Selesai</option>
                <option value="ditolak" {{ $currentStatus == 'ditolak' ? 'selected' : '' }}>Tolak / Batalkan</option>
              </select>
            </div>

            <div id="dynamicInputContainer" class="md:col-span-1">
              
              <div id="wrapper_billing" class="hidden">
                <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block mb-1.5">Upload Billing (PDF)</label>
                <input type="file" name="file_billing" id="fileBillingInput" accept="application/pdf"
                       class="w-full text-xs font-semibold text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#CCE5DE] file:text-[#006854] hover:file:bg-[#009A7A] hover:file:text-white border border-[#BCD5CD] rounded-xl p-1.5 bg-white">
              </div>

              <div id="wrapper_hasil" class="hidden">
                <div id="errorHasilMsg" class="text-[11px] font-bold text-red-600 mb-1 hidden flex items-center gap-1">
                  <i class="bi bi-exclamation-circle-fill"></i> File hasil wajib diisi untuk status Selesai!
                </div>
                <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block mb-1.5">Upload File Hasil (PDF)</label>
                <input type="file" name="file_hasil" id="fileHasilInput" accept="application/pdf"
                       class="w-full text-xs font-semibold text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#CCE5DE] file:text-[#006854] hover:file:bg-[#009A7A] hover:file:text-white border border-[#BCD5CD] rounded-xl p-1.5 bg-white">
              </div>

              <div id="wrapper_ditolak" class="hidden">
                <label class="text-xs font-bold text-red-700 uppercase tracking-wider block mb-1.5">Alasan Penolakan Berkas</label>
                <input type="text" name="alasan_ditolak" id="alasanDitolakInput"
                       placeholder="Contoh: Berkas KTP buram / Surat tidak bertanda tangan"
                       class="w-full px-4 py-2.5 rounded-xl border border-red-300 text-sm focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none transition duration-200 bg-white text-slate-700 font-medium">
              </div>

            </div>

            <div>
              <button type="submit" id="submitBtn" class="w-full px-5 py-2.5 bg-[#009A7A] hover:bg-[#006854] text-white text-sm font-bold rounded-xl transition shadow-sm flex items-center justify-center gap-2 h-[45px]">
                <i class="bi bi-check-circle"></i> Perbarui Status Berkas
              </button>
            </div>

          </div>
        </div>
      </form>
    @else
      <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 mb-6 flex items-center gap-3 text-emerald-800 shadow-sm">
        <i class="bi bi-check-circle-fill text-xl text-emerald-600"></i>
        <div class="text-xs sm:text-sm font-semibold">
          Permohonan ini telah dinyatakan <span class="uppercase font-bold text-emerald-700">Selesai</span>. Seluruh dokumen hasil akhir telah dikirimkan kepada pemohon.
        </div>
      </div>
    @endif

    <div class="bg-[#EBF4F1]/60 border border-[#BCD5CD]/70 rounded-2xl p-5 shadow-sm space-y-3 mb-6">
      <h3 class="text-xs font-bold text-[#006854] uppercase tracking-wider border-b border-[#D1E6DF] pb-1.5">Informasi Profil Pemohon</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs sm:text-sm font-medium text-slate-600">
        <div class="flex justify-between border-b border-slate-200/50 py-1"><span>Nama Lengkap:</span><strong class="text-slate-800">{{ $p->nama ?? '-' }}</strong></div>
        <div class="flex justify-between border-b border-slate-200/50 py-1"><span>Nama Instansi:</span><span class="text-slate-800">{{ $p->instansi }}</span></div>
        <div class="flex justify-between border-b border-slate-200/50 py-1"><span>Nomor KTP/NIK:</span><span class="text-slate-800">{{ $p->no_kk }}</span></div>
        <div class="flex justify-between border-b border-slate-200/50 py-1"><span>Kontak WhatsApp:</span><span class="text-slate-800">{{ $p->no_hp }}</span></div>
        <div class="flex justify-between border-b border-slate-200/50 py-1"><span>Jenis Layanan:</span><span class="text-slate-800 font-bold">{{ $p->jenper->nama_jenper }}</span></div>
        <div class="flex justify-between border-b border-slate-200/50 py-1"><span>Rentang Periode:</span><span class="text-slate-800">{{ $p->priode_mulai }} s/d {{ $p->priode_sampai }}</span></div>
        <div class="sm:col-span-2 flex flex-col pt-1">
          <span class="text-slate-400 font-bold">Keterangan Tambahan Pemohon:</span>
          <p class="text-slate-700 bg-white border border-[#BCD5CD]/60 p-3 rounded-xl mt-1 leading-relaxed">{{ $p->keterangan }}</p>
        </div>
      </div>
    </div>

    <div class="bg-white border border-[#BCD5CD]/70 rounded-2xl p-5 shadow-sm space-y-4">
      <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider border-b border-slate-100 pb-1.5">Berkas Dokumen Pendukung</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 gap-4">
        
        <div class="bg-[#F4FAF8] border border-[#BCD5CD] p-4 rounded-xl text-center space-y-2">
          <i class="bi bi-image text-2xl text-blue-600"></i>
          <div class="text-xs font-bold text-slate-800">Foto Identitas KTP</div>
          @if($p->poto_ktp)
            <a href="{{ asset('storage/'.$p->poto_ktp) }}" target="_blank" class="inline-block w-full py-1 text-xs font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition">Pratinjau</a>
          @else
            <span class="text-xs text-slate-400 block font-semibold py-1">Tidak Lampir</span>
          @endif
        </div>

        <div class="bg-[#F4FAF8] border border-[#BCD5CD] p-4 rounded-xl text-center space-y-2">
          <i class="bi bi-file-earmark-text text-2xl text-emerald-600"></i>
          <div class="text-xs font-bold text-slate-800">Surat Permohonan</div>
          @if($p->surat_permohonan)
            <a href="{{ asset('storage/'.$p->surat_permohonan) }}" target="_blank" class="inline-block w-full py-1 text-xs font-bold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-lg border border-emerald-200 transition">Pratinjau</a>
          @else
            <span class="text-xs text-slate-400 block font-semibold py-1">Tidak Lampir</span>
          @endif
        </div>

        <div class="bg-[#F4FAF8] border border-[#BCD5CD] p-4 rounded-xl text-center space-y-2">
          <i class="bi bi-credit-card text-2xl text-cyan-600"></i>
          <div class="text-xs font-bold text-slate-800">Bukti Pembayaran</div>
          @if($p->bukti_pembayaran)
            <a href="{{ asset('storage/'.$p->bukti_pembayaran) }}" target="_blank" class="inline-block w-full py-1 text-xs font-bold text-cyan-600 bg-cyan-50 hover:bg-cyan-100 rounded-lg border border-cyan-200 transition">Pratinjau</a>
          @else
            <span class="text-xs text-amber-600 block font-bold py-1 bg-amber-50 rounded-lg border border-amber-100">Belum Transaksi</span>
          @endif
        </div>

        @if($hasFileHasil)
          <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl text-center space-y-2">
            <i class="bi bi-file-earmark-check-fill text-2xl text-emerald-600"></i>
            <div class="text-xs font-bold text-slate-800">Dokumen Hasil Akhir</div>
            <a href="{{ asset('storage/'.$p->file_hasil) }}" target="_blank" class="inline-block w-full py-1 text-xs font-bold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 rounded-lg border border-emerald-300 transition">Lihat Dokumen</a>
          </div>
        @endif

      </div>
    </div>

  </div>

  @if($currentStatus != 'selesai')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusForm = document.getElementById('statusForm');
        const statusSelect = document.getElementById('statusSelect');
        
        const wrapperBilling = document.getElementById('wrapper_billing');
        const wrapperHasil = document.getElementById('wrapper_hasil');
        const wrapperDitolak = document.getElementById('wrapper_ditolak');
        
        const fileBillingInput = document.getElementById('fileBillingInput');
        const fileHasilInput = document.getElementById('fileHasilInput');
        const alasanDitolakInput = document.getElementById('alasanDitolakInput');
        
        const serverHasFileHasil = {{ $hasFileHasil ? 'true' : 'false' }};
        const initialDbStatus = "{{ $currentStatus }}";
        const dbHasBuktiBayar = {{ $p->bukti_pembayaran ? 'true' : 'false' }};

        function checkHasilValidation() {
            const selectedStatus = statusSelect.value.trim().toLowerCase();
            const errorMsg = document.getElementById('errorHasilMsg');

            if (selectedStatus === 'selesai' && !serverHasFileHasil) {
                if (fileHasilInput.files.length === 0) {
                    if (errorMsg) errorMsg.classList.remove('hidden');
                    fileHasilInput.classList.add('border-red-500', 'focus:ring-red-500/10');
                    fileHasilInput.classList.remove('border-[#BCD5CD]', 'focus:ring-[#009A7A]/10');
                    return false;
                }
            }

            if (errorMsg) errorMsg.classList.add('hidden');
            fileHasilInput.classList.remove('border-red-500', 'focus:ring-red-500/10');
            fileHasilInput.classList.add('border-[#BCD5CD]', 'focus:ring-[#009A7A]/10');
            return true;
        }

        function toggleFormFields(status) {
            const cleanStatus = status.trim().toLowerCase();
            
            wrapperBilling.classList.add('hidden');
            wrapperHasil.classList.add('hidden');
            wrapperDitolak.classList.add('hidden');
            
            fileBillingInput.required = false;
            alasanDitolakInput.required = false;

            if (cleanStatus === 'ditolak') {
                wrapperDitolak.classList.remove('hidden');
                alasanDitolakInput.required = true;
            } else if (cleanStatus === 'proses' || cleanStatus === 'selesai') {
                wrapperHasil.classList.remove('hidden');
            } else {
                wrapperBilling.classList.remove('hidden');
                fileBillingInput.required = true;
            }
            
            checkHasilValidation();
        }

        function setInitialVisibility() {
            if (initialDbStatus === 'proses' || dbHasBuktiBayar) {
                statusSelect.value = initialDbStatus;
                toggleFormFields(initialDbStatus);
            } else {
                toggleFormFields('pending');
            }
        }

        statusSelect.addEventListener('change', function() {
            toggleFormFields(this.value);
        });

        fileHasilInput.addEventListener('change', checkHasilValidation);

        statusForm.addEventListener('submit', function(e) {
            if (!checkHasilValidation()) {
                e.preventDefault();
                fileHasilInput.focus();
            }
        });
        
        setInitialVisibility();
    });
  </script>
  @endif

</body>
</html>
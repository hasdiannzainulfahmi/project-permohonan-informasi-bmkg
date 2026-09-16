<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>BMKG | Permohonan Informasi Meteorologi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    html { font-family: 'Inter', sans-serif; }
    /* Custom scrollbar halus agar tidak mencolok */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #E1EFEA; }
    ::-webkit-scrollbar-thumb { background: #A9CFC2; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #009A7A; }
    
    /* Style untuk pesan error instan di bawah input */
    .error-message { color: #dc2626; font-size: 0.75rem; font-weight: 600; margin-top: 0.25rem; display: block; }
    .input-error { border-color: #ef4444 !important; focus-ring: #ef4444/10 !important; }
  </style>
</head>

<body class="min-h-screen bg-[#DCEFEA] text-slate-700 antialiased selection:bg-[#009A7A] selection:text-white flex items-center justify-center p-4 sm:p-6 lg:p-8 relative bg-cover bg-top bg-no-repeat"
      style="background-image: url('{{ asset('logo/rinjani.jpg') }}'); bg-blend-mode: multiply;">

  <div class="absolute inset-0 bg-gradient-to-b from-[#2C4A41]/30 via-[#DCEFEA]/85 to-[#DCEFEA] z-0"></div>

  <div class="relative z-10 w-full max-w-4xl bg-[#F4FAF8]/95 backdrop-blur-md rounded-3xl shadow-xl border border-[#A9CFC2]/40 p-6 sm:p-8 md:p-10">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-[#D1E6DF] pb-5 mb-6">
      <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-[#E6F2EE] border border-[#BCDDD2] text-[#006854] font-bold text-xs sm:text-sm rounded-xl shadow-sm hover:bg-[#D1E6DF] transition transform hover:-translate-y-0.5">
          ← Kembali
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

    <div class="text-center md:text-left mb-8">
      <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">
        Formulir Permohonan Informasi Meteorologi
      </h1>
      <p class="text-slate-500 text-xs sm:text-sm font-medium mt-1">
        Silakan lengkapi berkas dan rincian data informasi cuaca dengan benar. Kolom dengan tanda (<span class="text-red-500 font-bold">*</span>) wajib diisi.
      </p>
    </div>

    <form id="formPermohonan" action="{{ route('permohonan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">

        <input type="hidden" name="id_user" value="{{ auth()->user()->id_user }}">

        <div class="form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Nama Lengkap Pemohon <span class="text-red-500">*</span></label>
          <input type="text" name="nama" value="{{ old('nama') }}" required id="input_nama"
            placeholder="Masukkan nama sesuai KTP"
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
        </div>

        <div class="form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Nomor KTP / NIK <span class="text-red-500">*</span></label>
          <input type="text" name="no_kk" value="{{ old('no_kk') }}" required id="input_nik" maxlength="16"
            placeholder="Masukkan 16 digit NIK Anda"
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
        </div>

        <div class="form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
          <input type="text" name="no_hp" value="{{ old('no_hp') }}" required id="input_nohp" maxlength="15"
            placeholder="Contoh: 08123456xxx"
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
        </div>

        <div>
          <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Email (Terkunci)</label>
          <input type="email" value="{{ auth()->user()->email }}" readonly
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#C6DAD4] text-sm bg-[#E1ECE8] text-slate-500 outline-none cursor-not-allowed font-medium">
        </div>

        <div class="form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Nama Instansi / Universitas <span class="text-red-500">*</span></label>
          <input type="text" name="instansi" value="{{ old('instansi') }}" required id="input_instansi"
            placeholder="Contoh: Universitas Mataram / Umum"
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
        </div>

        <div class="form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Jenis Permohonan <span class="text-red-500">*</span></label>
          <select name="id_jenper" id="jenper" required
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/80 cursor-pointer font-medium text-slate-700">
            <option value="">Pilih Jenis Permohonan</option>
            @foreach($jenpers as $j)
              <option value="{{ $j->id_jenper }}" {{ old('id_jenper') == $j->id_jenper ? 'selected' : '' }}>
                {{ $j->nama_jenper }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="form-control md:col-span-2">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Alamat Lengkap <span class="text-red-500">*</span></label>
          <input type="text" name="alamat" value="{{ old('alamat') }}" required id="input_alamat"
            placeholder="Masukkan alamat tinggal saat ini"
            class="w-full mt-1.5 px-4 py-2.5 rounded-xl border border-[#BCD5CD] text-sm focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700">
        </div>

        <div class="bg-[#E6F1EE] border border-[#BCD5CD] p-4 rounded-2xl form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block">Surat Permohonan Resmi <span class="text-red-500">*</span></label>
          <span class="text-[11px] font-semibold text-slate-400 block mt-0.5 mb-2">Format: PDF (.pdf) | <b class="text-[#006854]">Ukuran Maks: 2 MB</b></span>
          <input type="file" name="surat_permohonan" id="input_file_surat" accept=".pdf" {{ old('nama') ? '' : 'required' }}
            class="w-full text-xs font-semibold text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#CCE5DE] file:text-[#006854] hover:file:bg-[#009A7A] hover:file:text-white file:transition file:cursor-pointer">
          @if(old('nama'))
            <span class="text-[10px] text-emerald-600 font-bold mt-1 block">✓ File sebelumnya sudah terunggah di sistem. Unggah lagi hanya jika ingin menggantinya.</span>
          @endif
        </div>

        <div class="bg-[#E6F1EE] border border-[#BCD5CD] p-4 rounded-2xl form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block">Foto Identitas KTP / Paspor <span class="text-red-500">*</span></label>
          <span class="text-[11px] font-semibold text-slate-400 block mt-0.5 mb-2">Format: Gambar (JPG, JPEG, PNG) | <b class="text-[#006854]">Ukuran Maks: 2 MB</b></span>
          <input type="file" name="poto_ktp" id="input_file_ktp" accept="image/*" {{ old('nama') ? '' : 'required' }}
            class="w-full text-xs font-semibold text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#CCE5DE] file:text-[#006854] hover:file:bg-[#009A7A] hover:file:text-white file:transition file:cursor-pointer">
          @if(old('nama'))
            <span class="text-[10px] text-emerald-600 font-bold mt-1 block">✓ Foto identitas sebelumnya sudah terunggah. Unggah lagi hanya jika ingin menggantinya.</span>
          @endif
        </div>

        <div class="md:col-span-2 form-control" id="parameterContainer">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider block mb-1.5">Parameter Informasi Meteorologi <span class="text-red-500">*</span></label>
          <div id="informasiBox"
               class="h-[180px] overflow-y-auto rounded-2xl border-2 border-dashed border-[#A4CDCE] bg-[#EAF4F1] p-4 space-y-1 text-slate-500 text-xs font-medium flex flex-col justify-center items-center">
            <span>📋 Silakan pilih jenis permohonan terlebih dahulu untuk memuat parameter data.</span>
          </div>
        </div>

        <div class="md:col-span-2 form-control">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Keterangan Tambahan / Spesifikasi Waktu Kejadian <span class="text-red-500">*</span></label>
          <textarea name="keterangan" id="input_keterangan" rows="3" required
            placeholder="Tuliskan secara spesifik rincian koordinat lokasi, rentang jam kejadian cuaca ekstrim, atau tujuan riset..."
            class="mt-1.5 w-full rounded-xl border border-[#BCD5CD] text-sm px-4 py-3 placeholder:text-slate-400 focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none transition duration-200 bg-[#EBF4F1]/60 text-slate-700"
          >{{ old('keterangan') }}</textarea>
        </div>

        <div class="form-control" id="periodeContainer">
          <label class="text-xs font-bold text-[#006854] uppercase tracking-wider">Rentang Periode Data Yang Diminta <span class="text-red-500">*</span></label>
          <div class="grid grid-cols-2 gap-2 mt-1.5">
            <input type="date" name="priode_mulai" id="input_tgl_mulai" value="{{ old('priode_mulai') }}" required
              class="rounded-xl border border-[#BCD5CD] text-sm px-3 py-2.5 focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none text-slate-600 font-medium bg-[#EBF4F1]/80">
            <input type="date" name="priode_sampai" id="input_tgl_sampai" value="{{ old('priode_sampai') }}" required
              class="rounded-xl border border-[#BCD5CD] text-sm px-3 py-2.5 focus:border-[#009A7A] focus:ring-4 focus:ring-[#009A7A]/10 outline-none text-slate-600 font-medium bg-[#EBF4F1]/80">
          </div>
        </div>

        <div id="pembayaranBox" class="hidden form-control">
          <input type="hidden" name="id_pembayaran" id="pembayaranSelect" value="">
        </div>

        <div class="md:col-span-2 mt-2 form-control">
          <label class="flex items-start gap-2.5 cursor-pointer text-xs sm:text-sm font-semibold text-slate-600 select-none hover:text-slate-900 transition">
            <input type="checkbox" id="input_persetujuan" required {{ old('nama') ? 'checked' : '' }}
              class="mt-0.5 w-4 h-4 rounded accent-[#009A7A] border-[#BCD5CD] shadow-sm cursor-pointer">
            <span>Dengan ini saya menyatakan bahwa seluruh berkas data yang dilampirkan adalah valid, benar, dan dapat dipertanggungjawabkan kesesuaian fungsinya. <span class="text-red-500">*</span></span>
          </label>
        </div>

      </div>

      <div class="mt-8 pt-5 border-t border-[#D1E6DF] flex justify-end">
        <button type="submit"
          class="px-8 py-3.5 rounded-xl bg-[#009A7A] text-white font-bold text-sm hover:bg-[#006854] shadow-md shadow-[#009A7A]/10 transition transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-[#009A7A]/30">
          Kirim Berkas Permohonan
        </button>
      </div>

    </form>
  </div>

  <script>
    let oldJenper = "{{ old('id_jenper') }}";
    let oldInformasi = @json(old('informasi', []));
    let oldPembayaran = "{{ old('id_pembayaran') }}";

    function loadData(idJenper, selectedText = null){
        let pembayaranHiddenInput = document.getElementById('pembayaranSelect');

        if(selectedText && selectedText.toUpperCase().includes('NON-PNBP')){
            pembayaranHiddenInput.value = ""; 
        } else {
            @if(isset($pembayarans) && $pembayarans->count() > 0)
                pembayaranHiddenInput.value = oldPembayaran ? oldPembayaran : "{{ $pembayarans->first()->id_pembayaran }}";
            @endif
        }

        fetch('/get-kategori-informasi/' + idJenper)
        .then(res => {
            if(!res.ok) throw new Error("Gagal mengambil data dari server");
            return res.json();
        })
        .then(data => {
            let box = document.getElementById('informasiBox');
            box.innerHTML = '';
            box.className = "h-[180px] overflow-y-auto rounded-2xl border border-[#BCD5CD] bg-[#EBF4F1]/60 p-4 space-y-2 flex flex-col justify-start items-stretch";

            if(data.informasis && data.informasis.length > 0) {
                data.informasis.forEach(i => {
                    let tarif = i.tarif;
                    if(tarif == null || tarif == ''){ tarif = '0'; }
                    tarif = tarif.toString().trim();

                    let tarifTampil = tarif;
                    if(/^\d+$/.test(tarif)){
                        tarifTampil = parseInt(tarif).toLocaleString('id-ID') + '.00';
                    }

                    box.innerHTML += `
                    <label class="flex items-center gap-2.5 text-xs sm:text-sm font-medium text-slate-700 hover:bg-[#DCEFEA] p-1.5 rounded-lg transition cursor-pointer select-none w-full">
                        <input type="checkbox" name="informasi[]" value="${i.id_informasi}"
                        class="w-4 h-4 accent-[#009A7A] rounded-md parameter-checkbox"
                        ${oldInformasi.includes(i.id_informasi.toString()) ? 'checked' : ''}>
                        <span>${i.nama_informasi} <b class="text-[#006854] ml-1">(Rp ${tarifTampil})</b></span>
                    </label>`;
                });
            } else {
                box.className = "h-[180px] overflow-y-auto rounded-2xl border-2 border-dashed border-[#BCD5CD] bg-[#EBF4F1]/60 p-4 flex items-center justify-center text-xs font-semibold text-slate-400";
                box.innerHTML = "⚠️ Tidak ada parameter informasi dalam jenis permohonan ini.";
            }
        })
        .catch(err => {
            console.error(err);
            let box = document.getElementById('informasiBox');
            box.className = "h-[180px] overflow-y-auto rounded-2xl border-2 border-dashed border-red-300 bg-red-50 p-4 flex items-center justify-center text-xs font-semibold text-red-500";
            box.innerHTML = "❌ Gagal memuat data parameter informasi cuaca.";
        });
    }

    document.getElementById('jenper').addEventListener('change', function(){
        let idJenper = this.value;
        let selectedText = this.options[this.selectedIndex].text;
        if(idJenper) {
            loadData(idJenper, selectedText);
        } else {
            let box = document.getElementById('informasiBox');
            document.getElementById('pembayaranSelect').value = ""; 
            box.className = "h-[180px] overflow-y-auto rounded-2xl border-2 border-dashed border-[#A4CDCE] bg-[#EAF4F1] p-4 text-slate-500 text-xs font-medium flex items-center justify-center";
            box.innerHTML = "📋 Silakan pilih jenis permohonan terlebih dahulu untuk memuat parameter data.";
        }
    });

    if(oldJenper){
        let select = document.getElementById('jenper');
        let selectedText = select.options[select.selectedIndex]?.text;
        loadData(oldJenper, selectedText);
    }

    // ===================================================
    // CLIENT SIDE SECURITY & SIZE FILE ACCURATE VALIDATION
    // ===================================================
    const form = document.getElementById('formPermohonan');
    const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 Megabytes

    function setInputError(inputElement, textMessage) {
        removeInputError(inputElement);
        inputElement.classList.add('input-error');
        const errSpan = document.createElement('span');
        errSpan.className = 'error-message';
        errSpan.innerText = textMessage;
        inputElement.closest('.form-control').appendChild(errSpan);
    }

    function removeInputError(inputElement) {
        inputElement.classList.remove('input-error');
        const existingError = inputElement.closest('.form-control').querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
    }

    // Validasi Instan untuk Batas Ukuran Dokumen
    document.getElementById('input_file_surat').addEventListener('change', function() {
        if(this.files.length > 0 && this.files[0].size > MAX_FILE_SIZE) {
            setInputError(this, "Ukuran file surat melebihi batas 2 MB. Silakan kompres berkas Anda.");
            this.value = ""; 
        } else {
            removeInputError(this);
        }
    });

    document.getElementById('input_file_ktp').addEventListener('change', function() {
        if(this.files.length > 0 && this.files[0].size > MAX_FILE_SIZE) {
            setInputError(this, "Ukuran foto identitas melebihi batas 2 MB. Silakan perkecil dimensi gambar.");
            this.value = ""; 
        } else {
            removeInputError(this);
        }
    });

    document.getElementById('input_nama').addEventListener('input', function() {
        if (this.value.trim().length < 3) {
            setInputError(this, "Nama harus minimal 3 karakter.");
        } else if (/[0-9_!@#$%^&*(),.?":{}|<>]/.test(this.value)) {
            setInputError(this, "Nama hanya boleh berisi huruf.");
        } else {
            removeInputError(this);
        }
    });

    document.getElementById('input_nik').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, ''); 
        if (this.value.length !== 16) {
            setInputError(this, `NIK harus tepat 16 digit (Saat ini: ${this.value.length} digit).`);
        } else {
            removeInputError(this);
        }
    });

    document.getElementById('input_nohp').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9+]/g, ''); 
        if (this.value.trim().length < 9) {
            setInputError(this, "Nomor HP tidak valid (minimal 9 digit).");
        } else {
            removeInputError(this);
        }
    });

    ['input_instansi', 'input_alamat', 'input_keterangan', 'jenper'].forEach(id => {
        const elem = document.getElementById(id);
        if(elem) {
            elem.addEventListener('change', function() {
                if (!this.value || this.value.trim() === "") {
                    setInputError(this, "Kolom ini wajib diisi, tidak boleh kosong.");
                } else {
                    removeInputError(this);
                }
            });
            elem.addEventListener('input', function() {
                if (this.value && this.value.trim() !== "") {
                    removeInputError(this);
                }
            });
        }
    });

    form.addEventListener('submit', function(event) {
        let hasError = false;
        let firstErrorElement = null;

        const nama = document.getElementById('input_nama');
        if (nama.value.trim().length < 3 || /[0-9_!@#$%^&*(),.?":{}|<>]/.test(nama.value)) {
            setInputError(nama, "Periksa kembali nama Anda. Jangan gunakan angka/simbol.");
            hasError = true; if(!firstErrorElement) firstErrorElement = nama;
        }

        const nik = document.getElementById('input_nik');
        if (nik.value.length !== 16) {
            setInputError(nik, "NIK tidak valid, pastikan berjumlah 16 digit.");
            hasError = true; if(!firstErrorElement) firstErrorElement = nik;
        }

        const nohp = document.getElementById('input_nohp');
        if (nohp.value.trim().length < 9) {
            setInputError(nohp, "Pastikan nomor HP yang dimasukkan aktif dan valid.");
            hasError = true; if(!firstErrorElement) firstErrorElement = nohp;
        }

        const requiredFields = [
            { id: 'input_instansi', msg: 'Instansi wajib diisi.' },
            { id: 'jenper', msg: 'Pilih jenis permohonan Anda.' },
            { id: 'input_alamat', msg: 'Alamat lengkap wajib diisi.' },
            { id: 'input_keterangan', msg: 'Berikan spesifikasi keterangan data.' }
        ];

        requiredFields.forEach(field => {
            const el = document.getElementById(field.id);
            if (!el.value || el.value.trim() === "") {
                setInputError(el, field.msg);
                hasError = true; if(!firstErrorElement) firstErrorElement = el;
            }
        });

        const fileSurat = document.getElementById('input_file_surat');
        if(fileSurat && fileSurat.hasAttribute('required') && fileSurat.files.length === 0) {
            setInputError(fileSurat, "File Surat Permohonan format PDF wajib diunggah.");
            hasError = true; if(!firstErrorElement) firstErrorElement = fileSurat;
        }

        const fileKtp = document.getElementById('input_file_ktp');
        if(fileKtp && fileKtp.hasAttribute('required') && fileKtp.files.length === 0) {
            setInputError(fileKtp, "Foto/Scan identitas KTP wajib dilampirkan.");
            hasError = true; if(!firstErrorElement) firstErrorElement = fileKtp;
        }

        const checkedParameters = document.querySelectorAll('.parameter-checkbox:checked');
        const containerParam = document.getElementById('parameterContainer');
        const existingParamErr = containerParam.querySelector('.error-message');
        if(existingParamErr) existingParamErr.remove();
        
        if (document.getElementById('jenper').value !== "" && checkedParameters.length === 0) {
            const errSpan = document.createElement('span');
            errSpan.className = 'error-message';
            errSpan.innerText = "Wajib memilih minimal satu parameter informasi cuaca.";
            containerParam.appendChild(errSpan);
            hasError = true;
        }

        const tglMulai = document.getElementById('input_tgl_mulai');
        const tglSampai = document.getElementById('input_tgl_sampai');
        const containerPeriode = document.getElementById('periodeContainer');
        const existingPeriodeErr = containerPeriode.querySelector('.error-message');
        if(existingPeriodeErr) existingPeriodeErr.remove();

        if(!tglMulai.value || !tglSampai.value) {
            const errSpan = document.createElement('span');
            errSpan.className = 'error-message';
            errSpan.innerText = "Rentang periode tanggal harus diisi lengkap.";
            containerPeriode.appendChild(errSpan);
            hasError = true;
        } else if (new Date(tglMulai.value) > new Date(tglSampai.value)) {
            const errSpan = document.createElement('span');
            errSpan.className = 'error-message';
            errSpan.innerText = "Tanggal mulai tidak boleh melebihi tanggal sampai!";
            containerPeriode.appendChild(errSpan);
            hasError = true;
        }

        const persetujuan = document.getElementById('input_persetujuan');
        if(!persetujuan.checked) {
            setInputError(persetujuan, "Anda harus menyetujui pernyataan integritas data.");
            hasError = true;
        }

        if (hasError) {
            event.preventDefault();

            Swal.fire({
                icon: 'error',
                title: 'Jangan Asal-asalan! ⚠️',
                text: 'Format pengisian formulir Anda tidak sesuai atau belum lengkap. Silakan periksa tanda merah pada kolom inputan Anda.',
                confirmButtonColor: '#009A7A',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            });

            if(firstErrorElement) {
                firstErrorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstErrorElement.focus();
            }
        }
    });

    const swalCustomClass = { popup: 'rounded-2xl shadow-xl border border-slate-100' };

    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil 🎉', text: "{{ session('success') }}", confirmButtonColor: '#009A7A', customClass: swalCustomClass });
    @endif

    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal', text: "{{ session('error') }}", confirmButtonColor: '#009A7A', customClass: swalCustomClass });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal ⚠️',
            html: `<div class="text-left text-xs sm:text-sm font-medium text-slate-600"><ul class="list-disc pl-4 space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>`,
            confirmButtonColor: '#009A7A',
            customClass: swalCustomClass
        });
    @endif
  </script>
</body>
</html>
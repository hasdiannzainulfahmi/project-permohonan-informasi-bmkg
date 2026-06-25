<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Permohonan Data Cuaca</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="min-h-screen bg-cover bg-center flex items-center justify-center py-10"
style="background-image:
linear-gradient(180deg, rgba(5,150,105,.65), rgba(13,148,136,.65)),
url('/img/bg-bmkg.jpg');">

<div class="w-[90%] max-w-4xl bg-white/85 backdrop-blur-xl rounded-2xl
shadow-[0_18px_50px_rgba(0,0,0,0.25)]
ring-1 ring-white/50
px-6 py-8 md:px-8 md:py-10 relative">

<!-- BUTTON KEMBALI -->
<div class="mb-6">
<a href="{{ route('home') }}"
class="inline-flex items-center gap-2 px-4 py-2 bg-white/90 backdrop-blur-md border border-emerald-200 text-emerald-700 font-semibold rounded-xl shadow-lg hover:scale-105 hover:bg-emerald-50 transition transform">
← Kembali
</a>
</div>

<!-- TITLE -->
<h1 class="text-2xl md:text-3xl font-bold text-center mb-8 text-slate-800">
Permohonan Informasi Meteorologi
</h1>

<!-- FORM -->
<form action="{{ route('permohonan.simpan') }}"
method="POST"
enctype="multipart/form-data">

@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">

<!-- HIDDEN USER -->
<input type="hidden" name="id_user" value="{{ auth()->user()->id_user }}">

<!-- NAMA -->
<div>
<label>Nama Lengkap</label>

<input type="text"
name="nama"
value="{{ old('nama') }}"
required
class="mt-1 w-full rounded-xl border px-4 py-2.5">
</div>

<!-- NIK -->
<div>
<label>Nomor KTP/NIK</label>

<input type="text"
name="no_kk"
value="{{ old('no_kk') }}"
required
class="mt-1 w-full rounded-xl border px-4 py-2.5">
</div>

<!-- HP -->
<div>
<label>Nomor HP</label>

<input type="text"
name="no_hp"
value="{{ old('no_hp') }}"
required
class="mt-1 w-full rounded-xl border px-4 py-2.5">
</div>

<!-- EMAIL -->
<div>
<label>Email</label>

<input type="email"
value="{{ auth()->user()->email }}"
readonly
class="mt-1 w-full rounded-xl border bg-slate-50 px-4 py-2.5">
</div>

<!-- INSTANSI -->
<div>
<label>Instansi</label>

<input type="text"
name="instansi"
value="{{ old('instansi') }}"
required
class="mt-1 w-full rounded-xl border px-4 py-2.5">
</div>

<!-- JENIS PERMOHONAN -->
<div>
<label>Jenis Permohonan</label>

<select name="id_jenper"
id="jenper"
required
class="mt-1 w-full rounded-xl border px-4 py-2.5">

<option value="">Pilih Jenis Permohonan</option>

@foreach($jenpers as $j)
<option value="{{ $j->id_jenper }}"
{{ old('id_jenper') == $j->id_jenper ? 'selected' : '' }}>

{{ $j->nama_jenper }}

</option>
@endforeach

</select>
</div>

<!-- ALAMAT -->
<div>
<label>Alamat</label>

<input type="text"
name="alamat"
value="{{ old('alamat') }}"
required
class="mt-1 w-full rounded-xl border px-4 py-2.5">
</div>

<!-- KATEGORI -->
<div>
<label>Kategori</label>

<select name="id_kategori"
id="kategori"
class="mt-1 w-full rounded-xl border px-4 py-2.5">

<option value="">Pilih Kategori</option>

</select>
</div>

<!-- SURAT -->
<div>
<label>Surat Permohonan</label>

<small class="text-gray-500 block mt-1">
File harus berupa PDF (.pdf)
</small>

<input type="file"
name="surat_permohonan"
accept=".pdf"
required
class="mt-1 w-full">
</div>

<!-- FOTO KTP -->
<div>
<label>Foto KTP</label>

<small class="text-gray-500 block mt-1">
File harus berupa gambar (JPG, JPEG, PNG)
</small>

<input type="file"
name="poto_ktp"
accept="image/*"
required
class="mt-1 w-full">
</div>

<!-- INFORMASI -->
<div class="md:col-span-2">
<label>Informasi Meteorologi</label>

<div id="informasiBox"
class="mt-1 h-[170px] overflow-y-auto rounded-2xl border-2 border-dashed border-emerald-300 bg-emerald-50 p-4">

<em>Pilih jenis permohonan terlebih dahulu</em>

</div>
</div>

<!-- KETERANGAN -->
<div class="md:col-span-2">
<label>Keterangan</label>

<textarea
name="keterangan"
rows="3"
placeholder="Tuliskan kejadian cuaca dan waktu kejadian (misalnya: pukul 13:00 sampai 16:00)."
class="mt-1 w-full rounded-xl border px-4 py-2.5 placeholder:text-gray-400"
>{{ old('keterangan') }}</textarea>

</div>

<!-- PERIODE -->
<div>
<label>Periode</label>

<div class="grid grid-cols-2 gap-2 mt-1">

<input type="date"
name="priode_mulai"
value="{{ old('priode_mulai') }}"
required
class="rounded-xl border px-3 py-2.5">

<input type="date"
name="priode_sampai"
value="{{ old('priode_sampai') }}"
required
class="rounded-xl border px-3 py-2.5">

</div>
</div>

<!-- PEMBAYARAN -->
<div id="pembayaranBox">
<label>Pembayaran</label>

<select name="id_pembayaran"
class="mt-1 w-full rounded-xl border px-4 py-2.5">

<option value="">Pilih Metode Transfer</option>

@foreach($pembayarans as $p)
<option value="{{ $p->id_pembayaran }}"
{{ old('id_pembayaran') == $p->id_pembayaran ? 'selected' : '' }}>

{{ $p->metode_pembayaran }} - {{ $p->no_pembayaran }}

</option>
@endforeach

</select>
</div>

<!-- CHECKBOX -->
<div class="md:col-span-2 mt-4">
<label class="flex items-center gap-2">

<input type="checkbox"
required
{{ old() ? 'checked' : '' }}>

<span>
Dengan ini saya menyatakan data benar dan sesuai
</span>

</label>
</div>

</div>

<!-- BUTTON -->
<div class="mt-10 flex justify-end">

<button type="submit"
class="px-8 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">

Kirim Permohonan

</button>

</div>

</form>
</div>

<script>

let oldJenper = "{{ old('id_jenper') }}";
let oldKategori = "{{ old('id_kategori') }}";
let oldInformasi = @json(old('informasi', []));

function loadData(idJenper, selectedText = null){

    let pembayaran = document.getElementById('pembayaranBox');

    // SEMBUNYIKAN PEMBAYARAN JIKA NON-PNBP
    if(selectedText && selectedText.toUpperCase().includes('NON-PNBP')){
        pembayaran.style.display = "none";
    }else{
        pembayaran.style.display = "block";
    }

    fetch('/get-kategori-informasi/' + idJenper)
    .then(res => res.json())
    .then(data => {

        let kategori = document.getElementById('kategori');
        let box = document.getElementById('informasiBox');

        kategori.innerHTML = `
        <option value="">
            Pilih Kategori
        </option>
        `;

        box.innerHTML = '';

        // LOAD KATEGORI
        data.kategoris.forEach(k => {

            kategori.innerHTML += `
            <option value="${k.id_kategori}"
            ${k.id_kategori == oldKategori ? 'selected' : ''}>

                ${k.nama_kategori}

            </option>
            `;

        });

        // LOAD INFORMASI
        data.informasis.forEach(i => {

            let tarif = i.tarif;

            if(tarif == null || tarif == ''){
                tarif = '0';
            }

            tarif = tarif.toString().trim();

            /*
            ==========================================
            FORMAT RUPIAH
            ==========================================
            */

            let tarifTampil = tarif;

            // JIKA HANYA ANGKA
            if(/^\d+$/.test(tarif)){

                tarifTampil =
                parseInt(tarif).toLocaleString('id-ID') + '.00';

            }

            box.innerHTML += `
            <label class="flex items-center gap-2 text-sm mb-1">

                <input type="checkbox"
                name="informasi[]"
                value="${i.id_informasi}"
                ${oldInformasi.includes(i.id_informasi.toString()) ? 'checked' : ''}>

                <span>
                    ${i.nama_informasi} - Rp ${tarifTampil}
                </span>

            </label>
            `;

        });

    });

}

// CHANGE JENIS PERMOHONAN
document.getElementById('jenper').addEventListener('change', function(){

    let idJenper = this.value;
    let selectedText = this.options[this.selectedIndex].text;

    loadData(idJenper, selectedText);

});

// AUTO LOAD SAAT VALIDASI ERROR
if(oldJenper){

    let select = document.getElementById('jenper');

    let selectedText =
    select.options[select.selectedIndex]?.text;

    loadData(oldJenper, selectedText);

}

// ALERT SUCCESS
@if(session('success'))

Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}'
});

@endif

// ALERT ERROR
@if(session('error'))

Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}'
});

@endif

// VALIDASI ERROR
@if($errors->any())

Swal.fire({
    icon: 'error',
    title: 'Terjadi Kesalahan',
    html: `
    <ul>
    @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
    </ul>
    `
});

@endif

</script>

</body>
</html>
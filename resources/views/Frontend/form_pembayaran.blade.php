<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Monitoring Status Permohonan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-cover bg-center flex items-center justify-center py-10"
style="background-image:
linear-gradient(180deg, rgba(5,150,105,.65), rgba(13,148,136,.65)),
url('{{ asset('img/bg-bmkg.jpg') }}');">

<div class="w-[95%] max-w-6xl bg-white/85 backdrop-blur-xl rounded-2xl 
shadow-[0_18px_50px_rgba(0,0,0,0.25)] 
ring-1 ring-white/50 px-6 py-8 md:px-10 md:py-10 relative">

  <!-- ================= BACK BUTTON ================= -->
  <div class="mb-4">
    <a href="{{ route('permohonan.form') }}" 
       class="inline-flex items-center gap-2 px-4 py-2 bg-white/90 backdrop-blur-md border border-emerald-200 text-emerald-700 font-semibold rounded-xl shadow-lg hover:scale-105 hover:bg-emerald-50 transition transform">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali
    </a>
  </div>

  <h1 class="text-2xl md:text-3xl font-bold text-center text-slate-800 mb-3">
    Monitoring Status Permohonan Data
  </h1>

@if($permohonan)

{{-- STATUS --}}
<div class="text-center mb-8">
  <span class="inline-block px-5 py-2 rounded-full 
    @if($permohonan->status == 'pending')
      bg-amber-100 text-amber-700
    @elseif($permohonan->status == 'diproses')
      bg-blue-100 text-blue-700
    @elseif($permohonan->status == 'selesai')
      bg-emerald-100 text-emerald-700
    @endif
    text-sm font-semibold shadow">

    {{ ucfirst($permohonan->status) }}
  </span>
</div>

{{-- CARD PEMBAYARAN --}}
@if($permohonan->pembayaran)
<div class="flex justify-center mb-10">
  <div class="bg-white rounded-2xl shadow-lg px-6 py-6 text-center w-full max-w-md">
    <div class="flex justify-center mb-3">
      <div class="w-14 h-14 rounded-xl bg-emerald-100 flex items-center justify-center">
        📄
      </div>
    </div>

    <p class="text-sm text-slate-600 mb-3">
      Silahkan lakukan pembayaran ke nomor rekening
    </p>

    <p class="font-semibold text-slate-800 mb-4">
      {{ $permohonan->pembayaran->no_pembayaran }}
      ({{ $permohonan->pembayaran->metode_pembayaran }})
    </p>

    <button type="button"
        onclick="openTransferFoto()"
        class="px-5 py-2.5 rounded-xl
        {{ $permohonan->bukti_pembayaran ? 'bg-blue-600 hover:bg-blue-700' : 'bg-emerald-600 hover:bg-emerald-700' }}
        text-white font-semibold transition shadow-lg">

      {{ $permohonan->bukti_pembayaran ? 'Edit Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
    </button>
  </div>
</div>
@endif

{{-- DETAIL --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

  <div class="bg-white rounded-xl p-5 shadow">
    <h3 class="font-semibold text-slate-700 mb-2">Detail Invoice</h3>
    <ul class="text-sm text-slate-600 space-y-1">
      <li><strong>Invoice:</strong> {{ $permohonan->id_permohonan }}</li>
      <li><strong>Dibuat:</strong> {{ $permohonan->created_at->format('d-m-Y') }}</li>
      <li><strong>Status:</strong> {{ $permohonan->status }}</li>
      <li><strong>Periode:</strong>
        {{ $permohonan->priode_mulai }} s/d {{ $permohonan->priode_sampai }}
      </li>
      <li><strong>Metode:</strong>
        {{ optional($permohonan->pembayaran)->metode_pembayaran }}
      </li>
    </ul>
  </div>

  <div class="bg-white rounded-xl p-5 shadow">
    <h3 class="font-semibold text-slate-700 mb-2">Informasi Pemohon</h3>
    <ul class="text-sm text-slate-600 space-y-1">
      <li><strong>Nama:</strong> {{ auth()->user()->name }}</li>
      <li><strong>Instansi:</strong> {{ $permohonan->instansi }}</li>
      <li><strong>Email:</strong> {{ auth()->user()->email }}</li>
      <li><strong>No HP:</strong> {{ $permohonan->no_hp }}</li>
    </ul>

    <a href="{{ route('invoice.data', $permohonan->id_permohonan) }}"
       class="inline-block mt-4 px-4 py-2 rounded-lg bg-blue-600 text-white 
       text-sm font-semibold hover:bg-blue-700 transition">
       Download Invoice
    </a>
  </div>
</div>

{{-- PRODUK --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
  <h3 class="font-semibold text-slate-700 px-5 py-3 border-b">
    Informasi Produk
  </h3>

  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-100 text-slate-600">
        <tr>
          <th class="px-4 py-2">Produk</th>
          <th class="px-4 py-2">Jenis Layanan</th>
          <th class="px-4 py-2">Periode</th>
          <th class="px-4 py-2">Tarif</th>
        </tr>
      </thead>

      <tbody class="divide-y">

@foreach($permohonan->informasis as $info)

<tr>

    <td class="px-4 py-2">
        {{ $info->nama_informasi }}
    </td>

    <td class="px-4 py-2">
        {{ $permohonan->jenper->nama_jenper ?? '-' }}
    </td>

    <td class="px-4 py-2">
        {{ $permohonan->priode_mulai }} - {{ $permohonan->priode_sampai }}
    </td>

    <td class="px-4 py-2">

        @php
            $tarif = trim($info->tarif);

            if(is_numeric($tarif)){

                $tarifFormat =
                    number_format((float)$tarif, 0, ',', '.')
                    . '.00';

            }else{

                $tarifFormat = $tarif;

            }
        @endphp

        Rp {{ $tarifFormat }}

    </td>

</tr>

@endforeach

</tbody>
</table>
  </div>
</div>

@else
<div class="text-center py-20 text-slate-600">
  Belum ada data permohonan
</div>
@endif

{{-- MODAL UPLOAD / EDIT BUKTI PEMBAYARAN --}}
<div id="modalTransferFoto"
     class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">

  <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">

    <h2 class="text-lg font-bold text-slate-800 mb-4 text-center">
      Upload / Edit Bukti Pembayaran
    </h2>

    @if($permohonan && $permohonan->bukti_pembayaran)
      <div class="mb-4 text-center">
        <p class="text-sm text-slate-600 mb-2">Bukti sebelumnya:</p>

        <a href="{{ asset('storage/'.$permohonan->bukti_pembayaran) }}"
           target="_blank"
           class="inline-block text-emerald-600 text-sm font-semibold underline">
          Lihat Bukti Pembayaran
        </a>
      </div>
    @endif

    <form action="{{ route('permohonan.update.bukti', $permohonan->id_permohonan) }}"
          method="POST"
          enctype="multipart/form-data">
      @csrf

      <label class="text-sm font-semibold text-slate-700 mb-1 block">
        Upload Bukti Baru
      </label>

      <input type="file"
             name="bukti_pembayaran"
             accept="image/*,application/pdf"
             required
             class="w-full border rounded-lg px-3 py-2 mb-4 text-sm">

      <div class="flex justify-end gap-3">
        <button type="button"
                onclick="closeTransferFoto()"
                class="px-4 py-2 rounded-lg bg-slate-200 text-slate-700">
          Batal
        </button>

        <button type="submit"
                class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-semibold">
          Simpan
        </button>
      </div>
    </form>

  </div>
</div>

{{-- SWEET ALERT --}}
@if (session('success'))
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  text: "{{ session('success') }}",
  confirmButtonColor: '#10b981'
});
</script>
@endif

@if (session('error'))
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal!',
  text: "{{ session('error') }}",
  confirmButtonColor: '#ef4444'
});
</script>
@endif

<script>
function openTransferFoto() {
  document.getElementById('modalTransferFoto').classList.remove('hidden');
  document.getElementById('modalTransferFoto').classList.add('flex');
}

function closeTransferFoto() {
  document.getElementById('modalTransferFoto').classList.add('hidden');
  document.getElementById('modalTransferFoto').classList.remove('flex');
}
</script>

</body>
</html>
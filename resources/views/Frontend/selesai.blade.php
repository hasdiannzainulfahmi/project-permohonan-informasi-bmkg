<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Monitoring Status Permohonan Data</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-cover bg-center flex items-center justify-center py-10"
      style="background-image:
      linear-gradient(180deg, rgba(5,150,105,.65), rgba(13,148,136,.65)),
      url('{{ asset('img/bg-bmkg.jpg') }}');">

<div class="w-[95%] max-w-4xl bg-white/90 backdrop-blur-xl rounded-2xl
            shadow-2xl px-8 py-10">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-800">
            Monitoring Status Permohonan Data
        </h1>

        <a href="{{ route('home') }}"
           class="text-sm font-medium text-emerald-600 hover:text-emerald-700 transition">
            ⬅ Kembali ke Home
        </a>
    </div>

    {{-- CARD STATUS --}}
    <div class="bg-white rounded-xl shadow-md p-8 text-center">

        @if(isset($permohonan) && $permohonan)

            @php
                $status = strtolower($permohonan->status ?? '');
            @endphp

            {{-- STATUS: PENDING --}}
            {{-- STATUS: PENDING --}}
@if($status === 'pending')
    <div class="space-y-4">
        <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 flex items-center justify-center text-2xl">
            ⏳
        </div>

        <h2 class="text-lg font-semibold text-slate-700">
            Menunggu Pembayaran
        </h2>

        <p class="text-slate-500 text-sm">
            Permohonan Anda telah diterima. Silakan lanjutkan ke tahap pembayaran untuk diproses.
        </p>

        <a href="{{ route('pembayaran.form', $permohonan->id) }}"
           class="inline-block mt-4 px-6 py-3 rounded-lg
                  bg-emerald-600 text-white font-semibold
                  hover:bg-emerald-700 transition shadow-lg">
            💳 Lanjutkan Pembayaran
        </a>
    </div>


            {{-- STATUS: DIPROSES --}}
            @elseif($status === 'proses')
                <div class="space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-full bg-amber-100 flex items-center justify-center text-2xl">
                        🔄
                    </div>
                    <h2 class="text-lg font-semibold text-amber-600">
                        Sedang Diproses
                    </h2>
                    <p class="text-slate-500 text-sm">
                        Permohonan Anda sedang diproses. Mohon tunggu hingga selesai.
                    </p>
                </div>

            {{-- STATUS: SELESAI --}}
            @elseif($status === 'selesai')
                <div class="space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 flex items-center justify-center text-2xl">
                        ✅
                    </div>
                    <h2 class="text-lg font-semibold text-emerald-600">
                        Permohonan Selesai
                    </h2>

                    @if($permohonan->file_hasil)
                        <a href="{{ asset('storage/'.$permohonan->file_hasil) }}"
                           class="inline-block mt-4 px-6 py-3 rounded-lg
                                  bg-emerald-600 text-white font-semibold
                                  hover:bg-emerald-700 transition shadow">
                            ⬇️ Download File Hasil
                        </a>
                    @else
                        <p class="text-slate-500 text-sm">
                            File hasil belum tersedia.
                        </p>
                    @endif
                </div>

            {{-- STATUS TIDAK DIKENALI --}}
            @else
                <p class="text-slate-500">
                    Status permohonan belum tersedia.
                </p>
            @endif

        {{-- TIDAK ADA PERMOHONAN --}}
        @else
            <div class="space-y-3">
                <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-2xl">
                    📄
                </div>
                <h2 class="text-lg font-semibold text-slate-700">
                    Belum Ada Permohonan
                </h2>
                <p class="text-slate-500 text-sm">
                    Anda belum mengajukan permohonan data.
                </p>
            </div>
        @endif

    </div>

    <a href="{{ route('invoice.data', $permohonan->id_permohonan) }}"
       class="inline-block mt-4 px-4 py-2 rounded-lg bg-blue-600 text-white 
       text-sm font-semibold hover:bg-blue-700 transition">
       Download Invoice
    </a>
</div>

{{-- SWEETALERT --}}
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: @json(session('success')),
    confirmButtonColor: '#10b981'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: @json(session('error')),
    confirmButtonColor: '#ef4444'
});
</script>
@endif

</body>
</html>

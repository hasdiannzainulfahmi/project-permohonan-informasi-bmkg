<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Status Permohonan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #e0e7ff, #f8fafc);
    padding: 40px;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: auto;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #1e293b, #2563eb);
    color: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    margin-bottom: 30px;
    position: relative;
}

.header h1 {
    font-size: 26px;
}

.btn-back {
    position: absolute;
    right: 30px;
    top: 30px;
    background: white;
    color: #1e293b;
    padding: 8px 18px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
}

/* CARD */
.card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

/* FORM */
.row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.col {
    flex: 1;
    min-width: 220px;
}

label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
}

.input-custom {
    width: 100%;
    height: 45px;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #ddd;
}

/* BUTTON */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: white;
    border: none;
    height: 45px;
    border-radius: 30px;
    padding: 0 25px;
    font-weight: 600;
    cursor: pointer;
}

.btn-primary:hover {
    opacity: 0.9;
}

/* DETAIL */
.detail-row {
    display: flex;
    padding: 12px 0;
    border-bottom: 1px dashed #ddd;
}

.detail-label {
    width: 160px;
    font-weight: 600;
    color: #475569;
}

/* FILE CARD */
.file-card {
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    background: white;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.file-card:hover {
    transform: translateY(-8px);
}

.file-card i {
    font-size: 32px;
    margin-bottom: 10px;
}

.file-card a {
    margin-top: 10px;
    display: block;
    padding: 8px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
}

/* COLORS */
.blue { color:#2563eb; }
.green { color:#16a34a; }
.orange { color:#f59e0b; }
.cyan { color:#06b6d4; }

.btn-outline-blue { border:2px solid #2563eb; color:#2563eb; }
.btn-outline-green { border:2px solid #16a34a; color:#16a34a; }
.btn-outline-orange { border:2px solid #f59e0b; color:#f59e0b; }
.btn-outline-cyan { border:2px solid #06b6d4; color:#06b6d4; }

@media(max-width:768px){
    .row { flex-direction: column; }
}
</style>
</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="header">
    <h1>Update Status Permohonan</h1>
    <a href="{{ route('permohonan.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('permohonan.updateStatus', $p->id_permohonan) }}" method="POST" enctype="multipart/form-data">
@csrf

<!-- FORM -->
<div class="card">
    <div class="row">

        <div class="col">
            <label>Status</label>
            <select name="status" class="input-custom">
                <option value="pending" {{ $p->status=='pending'?'selected':'' }}>Menunggu Pembayaran</option>
                <option value="proses" {{ $p->status=='proses'?'selected':'' }}>Diproses</option>
                <option value="selesai" {{ $p->status=='selesai'?'selected':'' }}>Selesai</option>
            </select>
        </div>

        <div class="col">
            <label>Upload File Hasil</label>
            <input type="file" name="file_hasil" class="input-custom">
        </div>

        <div class="col" style="display:flex; align-items:end;">
            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i> Update
            </button>
        </div>

    </div>
</div>

<!-- DETAIL -->
<div class="card">
    <h3 style="margin-bottom:15px;">Informasi Pemohon</h3>

    <div class="detail-row"><div class="detail-label">Nama</div><div>{{ $p->user->name ?? '-' }}</div></div>
    <div class="detail-row"><div class="detail-label">Instansi</div><div>{{ $p->instansi }}</div></div>
    <div class="detail-row"><div class="detail-label">No KK</div><div>{{ $p->no_kk }}</div></div>
    <div class="detail-row"><div class="detail-label">No HP</div><div>{{ $p->no_hp }}</div></div>
    <div class="detail-row"><div class="detail-label">Jenis</div><div>{{ $p->jenper->nama_jenper }}</div></div>
    <div class="detail-row"><div class="detail-label">Alamat</div><div>{{ $p->alamat }}</div></div>
    <div class="detail-row"><div class="detail-label">Periode</div><div>{{ $p->priode_mulai }} - {{ $p->priode_sampai }}</div></div>
    <div class="detail-row"><div class="detail-label">Keterangan</div><div>{{ $p->keterangan }}</div></div>
</div>

<!-- DOKUMEN -->
<div class="card">
    <h3 style="margin-bottom:20px;">Dokumen Pendukung</h3>

    <div class="row">

        <div class="col">
            <div class="file-card">
                <i class="bi bi-image blue"></i>
                <div>Foto KTP</div>
                @if($p->poto_ktp)
                    <a href="{{ asset('storage/'.$p->poto_ktp) }}" target="_blank" class="btn-outline-blue">Lihat</a>
                @else
                    <small>Tidak ada</small>
                @endif
            </div>
        </div>

        <div class="col">
            <div class="file-card">
                <i class="bi bi-file-earmark-text green"></i>
                <div>Surat Permohonan</div>
                @if($p->surat_permohonan)
                    <a href="{{ asset('storage/'.$p->surat_permohonan) }}" target="_blank" class="btn-outline-green">Lihat</a>
                @else
                    <small>Tidak ada</small>
                @endif
            </div>
        </div>

        <div class="col">
            <div class="file-card">
                <i class="bi bi-credit-card cyan"></i>
                <div>Bukti Pembayaran</div>
                @if($p->bukti_pembayaran)
                    <a href="{{ asset('storage/'.$p->bukti_pembayaran) }}" target="_blank" class="btn-outline-cyan">Lihat</a>
                @else
                    <small>Belum ada</small>
                @endif
            </div>
        </div>

    </div>
</div>

</form>
</div>

</body>
</html>
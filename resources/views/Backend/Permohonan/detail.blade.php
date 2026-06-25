<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Permohonan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #dbeafe, #eef2ff);
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            color: white;
            border-radius: 25px;
            padding: 45px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
            position: relative;
        }

        .btn-back {
            position: absolute;
            top: 25px;
            right: 25px;
            background: white;
            color: #0f172a;
            border-radius: 50px;
            padding: 8px 18px;
            font-weight: 500;
        }

        .floating-card {
            margin-top: -60px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.9);
            box-shadow: 0 30px 80px rgba(0,0,0,0.15);
        }

        .detail-box {
            background: white;
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .file-card {
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            background: white;
            transition: 0.3s;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .file-card:hover {
            transform: translateY(-8px) scale(1.02);
        }

        .timeline-line {
            height: 4px;
            margin-top: 25px;
        }

        .badge-circle {
            border-radius: 50%;
            padding: 12px 15px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- HEADER -->
    <div class="hero">
        <a href="{{ route('permohonan.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h3 class="fw-bold">Detail Permohonan</h3>
    </div>

    <div class="card floating-card p-4 mt-1">

   

        <!-- INFORMASI -->
        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="detail-box">
                    <small>User</small>
                    <div class="fw-semibold">{{ optional($permohonan->user)->name ?? '-' }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <small>Jenis Permohonan</small>
                    <div class="fw-semibold">{{ optional($permohonan->jenper)->nama_jenper ?? '-' }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <small>Instansi</small>
                    <div>{{ $permohonan->instansi }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <small>No HP</small>
                    <div>{{ $permohonan->no_hp }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <small>No KK</small>
                    <div>{{ $permohonan->no_kk }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <small>Alamat</small>
                    <div>{{ $permohonan->alamat }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-box">
                    <small>Periode</small>
                    <div>{{ $permohonan->priode_mulai }} - {{ $permohonan->priode_sampai }}</div>
                </div>
            </div>
        </div>

        <!-- TIMELINE -->
        <div class="detail-box mb-4">
            <small class="fw-bold d-block mb-3">
                <i class="bi bi-clock-history"></i> Progress Permohonan
            </small>

            <div class="d-flex align-items-center text-center">

                <!-- DIAJUKAN -->
                <div class="flex-fill">
                    <span class="badge-circle bg-secondary text-white">
                        <i class="bi bi-upload"></i>
                    </span>
                    <div class="mt-2">Diajukan</div>
                    <small class="text-muted">
                        {{ optional($permohonan->waktu_diajukan)->translatedFormat('l, d M Y H:i') ?? '-' }}
                    </small>
                </div>

                <div class="flex-fill timeline-line border-top border-3 
                    {{ $permohonan->waktu_diproses ? 'border-warning' : 'border-secondary' }}">
                </div>

                <!-- PROSES -->
                <div class="flex-fill">
                    <span class="badge-circle 
                        {{ $permohonan->waktu_diproses ? 'bg-warning text-dark' : 'bg-secondary text-white' }}">
                        <i class="bi bi-gear"></i>
                    </span>
                    <div class="mt-2">Diproses</div>
                    <small class="text-muted">
                        {{ optional($permohonan->waktu_diproses)->translatedFormat('l, d M Y H:i') ?? '-' }}
                    </small>
                </div>

                <div class="flex-fill timeline-line border-top border-3 
                    {{ $permohonan->waktu_selesai ? 'border-success' : 'border-secondary' }}">
                </div>

                <!-- SELESAI -->
                <div class="flex-fill">
                    <span class="badge-circle 
                        {{ $permohonan->waktu_selesai ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                        <i class="bi bi-check-circle"></i>
                    </span>
                    <div class="mt-2">Selesai</div>
                    <small class="text-muted">
                        {{ optional($permohonan->waktu_selesai)->translatedFormat('l, d M Y H:i') ?? '-' }}
                    </small>
                </div>

            </div>
        </div>

        <!-- DOKUMEN -->
        <h6 class="mb-3 fw-bold">Dokumen Pendukung</h6>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="file-card">
                    <i class="bi bi-image text-primary fs-3"></i>
                    <div>Foto KTP</div>
                    @if($permohonan->poto_ktp)
                        <a href="{{ asset('storage/'.$permohonan->poto_ktp) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2 w-100">Lihat</a>
                    @else
                        <div class="text-danger mt-2">Tidak Ada</div>
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="file-card">
                    <i class="bi bi-file-earmark-text text-success fs-3"></i>
                    <div>Surat Permohonan</div>
                    @if($permohonan->surat_permohonan)
                        <a href="{{ asset('storage/'.$permohonan->surat_permohonan) }}" target="_blank" class="btn btn-sm btn-outline-success mt-2 w-100">Lihat</a>
                    @else
                        <div class="text-danger mt-2">Tidak Ada</div>
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="file-card">
                    <i class="bi bi-credit-card text-info fs-3"></i>
                    <div>Bukti Pembayaran</div>
                    @if($permohonan->bukti_pembayaran)
                        <a href="{{ asset('storage/'.$permohonan->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-info mt-2 w-100">Lihat</a>
                    @else
                        <div class="text-danger mt-2">Belum Ada</div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
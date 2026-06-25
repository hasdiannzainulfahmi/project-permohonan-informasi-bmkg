@include('Backend.layout.navbar')

<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <h3>Dashboard Admin</h3>
    </div>

    <div class="page-content">
        <section class="row">

            <!-- ================= CARD STATISTIK ================= -->
            <div class="col-12">
                <div class="row">

                    <!-- Total Permohonan -->
                    <div class="col-6 col-lg-3 col-md-6 d-flex">
                        <div class="card shadow-sm w-100 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Total Permohonan</h6>
                                    <h4 class="fw-bold">{{ $totalPermohonan }}</h4>
                                </div>
                                <div class="stats-icon purple">
                                    <i class="bi bi-file-earmark-text-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                   <!-- Jumlah Permohonan Selesai -->
                    <div class="col-6 col-lg-3 col-md-6 d-flex">
                        <div class="card shadow-sm w-100 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Permohonan Selesai</h6>
                                    <h4 class="fw-bold">{{ $permohonanSelesai }}</h4>
                                </div>
                                <div class="stats-icon blue">
                                    <i class="bi bi-check-circle-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hari Ini -->
                    <div class="col-6 col-lg-3 col-md-6 d-flex">
                        <div class="card shadow-sm w-100 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Permohonan Hari Ini</h6>
                                    <h4 class="fw-bold">{{ $permohonanHariIni }}</h4>
                                </div>
                                <div class="stats-icon green">
                                    <i class="bi bi-calendar-check-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending -->
                    <div class="col-6 col-lg-3 col-md-6 d-flex">
                        <div class="card shadow-sm w-100 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted">Pending</h6>
                                    <h4 class="fw-bold">{{ $pending }}</h4>
                                </div>
                                <div class="stats-icon red">
                                    <i class="bi bi-hourglass-split fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ================= GRAFIK STATISTIK ================= -->
            <div class="col-12 mt-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4>Grafik Statistik Jenis Permohonan</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="jenisChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- ================= HISTORI PERMOHONAN ================= -->
            <div class="col-12 mt-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4>Histori Permohonan Terbaru</h4>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pemohon</th>
                                        <th>Jenis Permohonan</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($historiPermohonan as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->user->name ?? '-' }}</td>
                                            <td>{{ $item->jenper->nama_jenper ?? '-' }}</td>
                                           <td>{{ optional($item->created_at)->format('d M Y') ?? '-' }}</td>
                                            <td>
                                                @if($item->status == 'selesai')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @elseif($item->status == 'ditolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @elseif($item->status == 'proses')
                                                    <span class="badge bg-warning text-dark">Diproses</span>
                                                @elseif($item->status == 'pending')
                                                    <span class="badge bg-secondary">Pending</span>
                                                @else
                                                    <span class="badge bg-dark">Unknown</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                Belum ada data permohonan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

        </section>
    </div>
</div>

<!-- ================= CHART JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('jenisChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Jumlah Permohonan',
                data: {!! json_encode($chartData) !!},
                borderWidth: 3,
                fill: false,
                tension: 0.3,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

@include('Backend.layout.footer')

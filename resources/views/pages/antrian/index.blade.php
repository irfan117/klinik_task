<x-layouts.klinik>
    <x-slot name="header">Antrian</x-slot>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Antrian</div>
                        <div class="fs-4 fw-bold">24</div>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Menunggu</div>
                        <div class="fs-4 fw-bold">12</div>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Selesai</div>
                        <div class="fs-4 fw-bold">10</div>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Dibatalkan</div>
                        <div class="fs-4 fw-bold">2</div>
                    </div>
                    <div class="icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Sedang Dipanggil --}}
        <div class="col-lg-4">
            <div class="card-custom">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Sedang Dipanggil</h6>
                </div>
                <div class="card-body text-center py-5">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:100px;height:100px;font-size:2rem;">
                        <span class="fw-bold">A-05</span>
                    </div>
                    <h5 class="fw-bold mb-1">John Doe</h5>
                    <p class="text-muted mb-4">Pemeriksaan Umum</p>
                    <button class="btn btn-success">
                        <i class="bi bi-megaphone me-1"></i> Panggil Selanjutnya
                    </button>
                </div>
            </div>
        </div>

        {{-- Daftar Antrian --}}
        <div class="col-lg-8">
            <div class="card-custom">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold">Daftar Antrian Hari Ini</h6>
                    <button class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Antrian
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach([
                                ['no' => 'A-06', 'name' => 'Jane Smith', 'type' => 'Konsultasi Gigi', 'status' => 'waiting'],
                                ['no' => 'A-07', 'name' => 'Ahmad Ridwan', 'type' => 'Pemeriksaan Umum', 'status' => 'waiting'],
                                ['no' => 'A-08', 'name' => 'Siti Aminah', 'type' => 'Cek Lab', 'status' => 'waiting'],
                                ['no' => 'A-04', 'name' => 'Budi Santoso', 'type' => 'Pemeriksaan Umum', 'status' => 'done'],
                            ] as $queue)
                            <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                <div class="rounded {{ $queue['status'] == 'waiting' ? 'bg-warning bg-opacity-25 text-warning' : 'bg-success bg-opacity-25 text-success' }} d-flex align-items-center justify-content-center fw-bold" style="width:56px;height:56px;">
                                    {{ $queue['no'] }}
                                </div
                                   >
                                <div class="flex-grow-1">
                                    <div class="fw-medium">{{ $queue['name'] }}</div>
                                    <div class="text-muted small">{{ $queue['type'] }}</div>
                                </div>
                                <span class="badge {{ $queue['status'] == 'waiting' ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $queue['status'] == 'waiting' ? 'Menunggu' : 'Selesai' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.klinik>
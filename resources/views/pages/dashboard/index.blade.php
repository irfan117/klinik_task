<x-layouts.klinik>
    <x-slot name="header">Dashboard</x-slot>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Pasien</div>
                        <div class="fs-4 fw-bold">1,234</div>
                        <div class="text-success small"><i class="bi bi-arrow-up"></i> +12% bulan ini</div>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Antrian Hari Ini</div>
                        <div class="fs-4 fw-bold">42</div>
                        <div class="text-muted small">18 selesai, 24 menunggu</div>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Rekam Medis</div>
                        <div class="fs-4 fw-bold">156</div>
                        <div class="text-muted small">Bulan ini</div>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-file-medical"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Pendapatan</div>
                        <div class="fs-4 fw-bold">Rp 12,5M</div>
                        <div class="text-success small"><i class="bi bi-arrow-up"></i> +8% bulan ini</div>
                    </div>
                    <div class="icon-box bg-info bg-opacity-10 text-info">
                        <i class="bi bi-credit-card"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('pasien.index') }}" class="card-custom d-block text-decoration-none p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary"
                        style="width:40px;height:40px;font-size:1rem;">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <span class="fw-medium text-dark">Tambah Pasien</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('antrian.index') }}" class="card-custom d-block text-decoration-none p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-success bg-opacity-10 text-success"
                        style="width:40px;height:40px;font-size:1rem;">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <span class="fw-medium text-dark">Buat Antrian</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('rekam-medis.index') }}" class="card-custom d-block text-decoration-none p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning"
                        style="width:40px;height:40px;font-size:1rem;">
                        <i class="bi bi-file-plus"></i>
                    </div>
                    <span class="fw-medium text-dark">Rekam Medis</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('pembayaran.index') }}" class="card-custom d-block text-decoration-none p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box bg-info bg-opacity-10 text-info"
                        style="width:40px;height:40px;font-size:1rem;">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <span class="fw-medium text-dark">Pembayaran</span>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Antrian Terkini --}}
        <div class="col-lg-8">
            <div class="card-custom">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold">Antrian Terkini</h6>
                    <a href="{{ route('antrian.index') }}" class="text-primary text-decoration-none small">Lihat Semua
                        →</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach([
                                ['no' => 'A-05', 'name' => 'John Doe', 'type' => 'Pemeriksaan Umum', 'status' => 'current'],
                                ['no' => 'A-06', 'name' => 'Jane Smith', 'type' => 'Konsultasi Gigi', 'status' => 'waiting'],
                                ['no' => 'A-07', 'name' => 'Ahmad Ridwan', 'type' => 'Cek Lab', 'status' => 'waiting'],
                            ] as $queue)
                            <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                <div class="rounded {{ $queue['status'] == 'current' ? 'bg-primary text-white' : 'bg-light text-secondary' }} d-flex align-items-center justify-content-center fw-bold" style="width:48px;height:48px;">
                                    {{ $queue['no'] }}
                                </div>
                                <div 
                                   class="flex-grow-1">
                                    <div class="fw-medium">{{ $queue['name'] }}</div>
                                    <div class="text-muted small">{{ $queue['type'] }}</div>
                                </div>
                                <span class="badge {{ $queue['status'] == 'current' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                    {{ $queue['status'] == 'current' ? 'Dipanggil' : 'Menunggu' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="col-lg-4">
            <div class="card-custom">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Aktivitas Terbaru</h6>
                </div>

                                           <div class="card-body">
                    @foreach([
                            ['text' => 'Pasien baru terdaftar', 'name' => 'Dewi Lestari', 'time' => '5 menit lalu'],
                            ['text' => 'Rekam medis dibuat', 'name' => 'John Doe', 'time' => '15 menit lalu'],
                            ['text' => 'Pembayaran diterima', 'name' => 'Rp 350.000', 'time' => '30 menit lalu'],
                            ['text' => 'Antrian selesai', 'name' => 'Budi Santoso', 'time' => '45 menit lalu'],
                        ] as $activity)
                        <div class="d-flex gap-3 mb-3">
                            <div class="bg-primary rounded-circle" style="width:8px;height:8px;margin-top:6px;flex-shrink:0;"></div>
                            <div>
                                <div class="small fw-medium">{{ $activity['text'] }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">{{ $activity['name'] }} • {{ $activity['time'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.klinik>
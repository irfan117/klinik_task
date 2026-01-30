<x-layouts.klinik>
    <x-slot name="header">Pembayaran</x-slot>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Pendapatan Hari Ini</div>
                        <div class="fs-5 fw-bold">Rp 2.450.000</div>
                        <div class="text-success small"><i class="bi bi-arrow-up"></i> +12%</div>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Pendapatan Bulan Ini</div>
                        <div class="fs-5 fw-bold">Rp 45.800.000</div>
                        <div class="text-success small"><i class="bi bi-arrow-up"></i> +8%</div>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Transaksi Hari Ini</div>
                        <div class="fs-4 fw-bold">18</div>
                        <div class="text-muted small">3 belum lunas</div>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Piutang</div>
                        <div class="fs-5 fw-bold">Rp 1.250.000</div>
                        <div class="text-muted small">5 pasien</div>
                    </div>
                    <div class="icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-custom">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold">Riwayat Pembayaran</h6>
            <button class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Pembayaran Baru
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Pasien</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                                ['inv' => 'INV-2026-0125', 'patient' => 'John Doe', 'date' => '28 Jan 2026', 'total' => 350000, 'status' => 'paid'],
                                ['inv' => 'INV-2026-0124', 'patient' => 'Jane Smith', 'date' => '28 Jan 2026', 'total' => 275000, 'status' => 'paid'],
                                ['inv' => 'INV-2026-0123', 'patient' => 'Ahmad Ridwan', 'date' => '27 Jan 2026', 'total' => 500000, 'status' => 'unpaid'],
                                ['inv' => 'INV-2026-0122', 'patient' => 'Siti Aminah', 'date' => '27 Jan 2026', 'total' => 180000, 'status' => 'paid'],
                                ['inv' => 'INV-2026-0121', 'patient' => 'Budi Santoso', 'date' => '26 Jan 2026', 'total' => 425000, 'status' => 'unpaid'],
                            ] as $pay)
                            <tr>

                                                                   <td><span class="text-primary fw-medium">{{ $pay['inv'] }}</span></td>
                                <td>{{ $pay['patient'] }}</td>
                                <td>{{ $pay['date'] }}</td>
                                <td class="fw-bold">Rp {{ number_format($pay['total'], 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $pay['status'] == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $pay['status'] == 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1">Cetak</button>
                                    @if($pay['status'] == 'unpaid')
                                        <button class="btn btn-sm btn-success">Bayar</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.klinik>
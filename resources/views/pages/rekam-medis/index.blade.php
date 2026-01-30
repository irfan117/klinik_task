<x-layouts.klinik>
    <x-slot name="header">Rekam Medis</x-slot>

    {{-- Search --}}
    <div class="card-custom mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Cari Pasien</label>
                    <input type="text" class="form-control" placeholder="Masukkan nama atau No. RM...">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Info Pasien --}}
        <div class="col-lg-4">
            <div class="card-custom">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Informasi Pasien</h6>
                </div>
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:80px;height:80px;font-size:1.5rem;">
                        <span class="fw-bold">JD</span>
                    </div>
                    <h5 class="fw-bold mb-1">John Doe</h5>
                    <p class="text-muted mb-4">RM-2023-0001</p>

                    <div class="text-start">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Tanggal Lahir</span>
                            <span class="fw-medium">12 Jan 1990</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Jenis Kelamin</span>
                            <span class="fw-medium">Laki-laki</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Golongan Darah</span>
                            <span class="fw-medium">O+</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Total Kunjungan</span>
                            <span class="fw-medium">15 kali</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat --}}
        <div class="col-lg-8">
            <div class="card-custom">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold">Riwayat Kunjungan</h6>
                    <button class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Rekam Medis
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach([
                                ['date' => '28 Jan 2026', 'complaint' => 'Demam, batuk, pilek', 'diagnosis' => 'ISPA', 'doctor' => 'dr. Andi'],
                                ['date' => '15 Jan 2026', 'complaint' => 'Sakit kepala', 'diagnosis' => 'Migrain', 'doctor' => 'dr. Budi'],
                                ['date' => '02 Jan 2026', 'complaint' => 'Nyeri perut', 'diagnosis' => 'Gastritis', 'doctor' => 'dr. Andi'],
                            ] as $record)

                                                                   <div class="list-group-item py-3">
                                <div class="d-flex align-items-start justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                            <i class="bi bi-file-medical"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">{{ $record['date'] }}</div>
                                            <div class="text-muted small">{{ $record['doctor'] }}</div>
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary">Detail</button>
                                </div>
                                <div class="small">
                                    <span class="text-muted">Keluhan:</span> {{ $record['complaint'] }}<br>
                                    <span class="text-muted">Diagnosa:</span> {{ $record['diagnosis'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.klinik>
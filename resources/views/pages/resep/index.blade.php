<x-layouts.klinik>
    <x-slot name="header">Resep</x-slot>

    <div class="row g-4">
        {{-- Form Resep --}}
        <div class="col-lg-8">
            <div class="card-custom">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Buat Resep Baru</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Pasien</label>
                            <select class="form-select">
                                <option>Pilih pasien...</option>
                                <option>John Doe (RM-2023-0001)</option>
                                <option>Jane Smith (RM-2023-0002)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dokter</label>
                            <select class="form-select">
                                <option>Pilih dokter...</option>
                                <option>dr. Andi Pratama</option>
                                <option>dr. Budi Santoso</option>
                            </select>
                        </div>
                    </div>

                    {{-- Daftar Obat --}}
                    <div class="border rounded mb-4">
                        <div class="bg-light px-3 py-2 border-bottom">
                            <span class="fw-medium">Daftar Obat</span>
                        </div>
                        <div class="p-3">
                            <div class="row g-2 align-items-center mb-2">
                                <div class="col-md-4">
                                    <select class="form-select form-select-sm">
                                        <option>Pilih obat...</option>
                                        <option>Paracetamol 500mg</option>
                                        <option>Amoxicillin 500mg</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control form-control-sm text-center" value="10">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Aturan pakai...">
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="bg-light px-3 py-2 border-top">
                            <button class="btn btn-sm btn-link text-primary text-decoration-none p-0">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Obat
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-outline-secondary">Batal</button>
                        <button class="btn btn-primary">Simpan Resep</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Resep Terbaru --}}
        <div class="col-lg-4">
            <div class="card-custom">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Resep Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach([
                                ['id' => 'RSP-001', 'patient' => 'John Doe', 'doctor' => 'dr. Andi', 'date' => '28 Jan 2026', 'items' => 3],
                                ['id' => 'RSP-002', 'patient' => 'Jane Smith', 'doctor' => 'dr. Budi', 'date' => '27 Jan 2026', 'items' => 2],
                                ['id' => 'RSP-003', 'patient' => 'Ahmad Ridwan', 'doctor' => 'dr. Andi', 'date' => '26 Jan 2026', 'items' => 5],
                            ] as $pres)
                            <div class="list-group-item py-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-medium">{{ $pres['id'] }}</span>
                                    <span class="badge bg-success">{{ $pres['items'] }} obat</span>
                                </div>
                                <div class="text-muted small">{{ $pres['patient'] }}</div>
                                <div class="d-flex justify-content-between text-muted" style="font-size:0.75rem;">
                                    <span>{{ $pres['doctor'] }}</span>
                                    <span>{{ $pres['date'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.klinik>
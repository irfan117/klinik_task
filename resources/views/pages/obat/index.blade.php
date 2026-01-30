<x-layouts.klinik>
    <x-slot name="header">Data Obat</x-slot>

    <div class="card-custom">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold">Inventaris Obat</h6>
            <button class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Obat
            </button>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Cari obat..." style="max-width:300px;">
            </div>
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Kadaluarsa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                                ['name' => 'Paracetamol 500mg', 'category' => 'Analgesik', 'stock' => 500, 'price' => 2500, 'exp' => '2027-06-15', 'low' => false],
                                ['name' => 'Amoxicillin 500mg', 'category' => 'Antibiotik', 'stock' => 25, 'price' => 5000, 'exp' => '2026-03-10', 'low' => true],
                                ['name' => 'Omeprazole 20mg', 'category' => 'Antasida', 'stock' => 150, 'price' => 8000, 'exp' => '2027-01-20', 'low' => false],
                                ['name' => 'Cetirizine 10mg', 'category' => 'Antihistamin', 'stock' => 200, 'price' => 3500, 'exp' => '2026-12-01', 'low' => false],
                                ['name' => 'Vitamin C 500mg', 'category' => 'Vitamin', 'stock' => 10, 'price' => 1500, 'exp' => '2026-08-25', 'low' => true],
                            ] as $med)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-success bg-opacity-10 text-success rounded d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <i class="bi bi-capsule"></i>
                                        </div>
                                        <span class="fw-medium">{{ $med['name'] }}</span>
                                    </div>
                                </td>
                                <td>{{ $med['category'] }}</td>
                                <td>
                                    @if($med['low'])
                                        <span class="badge bg-danger">{{ $med['stock'] }} (Rendah)</span>
                                    @else
                                        <span class="fw-medium">{{ $med['stock'] }}</span>

                                       @endif
                                </td>
                                <td class="fw-medium">Rp {{ number_format($med['price'], 0, ',', '.') }}</td>
                                <td>{{ $med['exp'] }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white d-flex align-items-center justify-content-between">
            <span class="text-muted small">Menampilkan 1-5 dari 256 obat</span>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Prev</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</x-layouts.klinik>
<x-layouts.klinik>
    <x-slot name="header">Data Pasien</x-slot>

    <div class="card-custom">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold">Daftar Pasien</h6>
            <button class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pasien
            </button>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Cari pasien..." style="max-width:300px;">
            </div>
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>No. RM</th>
                            <th>Jenis Kelamin</th>
                            <th>Tgl Lahir</th>
                            <th>No. Telepon</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                                ['name' => 'John Doe', 'rm' => 'RM-2023-0001', 'gender' => 'Laki-laki', 'dob' => '12 Jan 1990', 'phone' => '0812-3456-7890'],
                                ['name' => 'Jane Smith', 'rm' => 'RM-2023-0002', 'gender' => 'Perempuan', 'dob' => '25 Mei 1995', 'phone' => '0813-2345-6789'],
                                ['name' => 'Ahmad Ridwan', 'rm' => 'RM-2023-0003', 'gender' => 'Laki-laki', 'dob' => '08 Mar 1988', 'phone' => '0821-4567-8901'],
                                ['name' => 'Siti Aminah', 'rm' => 'RM-2023-0004', 'gender' => 'Perempuan', 'dob' => '15 Jul 1992', 'phone' => '0856-7890-1234'],
                                ['name' => 'Budi Santoso', 'rm' => 'RM-2023-0005', 'gender' => 'Laki-laki', 'dob' => '22 Nov 1985', 'phone' => '0878-9012-3456'],
                            ] as $patient)
                            <tr>
                                <td class="fw-medium">{{ $patient['name'] }}</td>

                                                                       <td><span class="text-primary font-monospace">{{ $patient['rm'] }}</span></td>
                                <td>{{ $patient['gender'] }}</td>
                                <td>{{ $patient['dob'] }}</td>
                                <td>{{ $patient['phone'] }}</td>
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
            <span class="text-muted small">Menampilkan 1-5 dari 1,234 pasien</span>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Prev</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</x-layouts.klinik>
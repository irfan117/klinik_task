<x-layouts.klinik>
    <x-slot name="header">Manajemen User</x-slot>

    <div class="card-custom">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold">Daftar User</h6>
            <button class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah User
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terakhir Login</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                                ['name' => 'dr. Andi Pratama', 'email' => 'andi@klinik.com', 'role' => 'Dokter', 'status' => 'active', 'last' => '5 menit lalu'],
                                ['name' => 'dr. Budi Santoso', 'email' => 'budi@klinik.com', 'role' => 'Dokter', 'status' => 'active', 'last' => '1 jam lalu'],
                                ['name' => 'Siti Rahayu', 'email' => 'siti@klinik.com', 'role' => 'Admin', 'status' => 'active', 'last' => '30 menit lalu'],
                                ['name' => 'Dewi Lestari', 'email' => 'dewi@klinik.com', 'role' => 'Perawat', 'status' => 'active', 'last' => '2 jam lalu'],
                                ['name' => 'Rudi Hartono', 'email' => 'rudi@klinik.com', 'role' => 'Kasir', 'status' => 'inactive', 'last' => '3 hari lalu'],
                            ] as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name']) }}&background=e7f1ff&color=0d6efd&bold=true" class="rounded-circle" width="36" height="36" alt="Avatar">
                                        <span class="fw-medium">{{ $user['name'] }}</span>
                                    </div>

                                                                       </td>
                                <td>{{ $user['email'] }}</td>

                                                                       <td><span class="badge bg-secondary">{{ $user['role'] }}</span></td>
                                <td>
                                    @if($user['status'] == 'active')
                                        <span class="text-success small"><i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i> Aktif</span>
                                    @else

                                           <span class="text-muted small"><i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td>{{ $user['last'] }}</td>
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
    </div>
</x-layouts.klinik>
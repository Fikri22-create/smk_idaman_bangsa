@extends('templates.admin')

@section('content')
    <div class="container py-4">
        @if (session('success'))
            <div id="toast-notif"
                style="
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: #4CAF50;
                color: white;
                padding: 14px 22px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 2000;
                font-size: 15px;
                font-weight: 500;
            ">
                {{ session('success') }}
            </div>

            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-notif');
                    if (toast) {
                        toast.style.transition = "opacity 0.6s ease";
                        toast.style.opacity = "0";
                        setTimeout(() => toast.remove(), 600);
                    }
                }, 2000);
            </script>
        @endif
        @if (session('error'))
            <div id="toast-notif-error"
                style="
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: #D9534F;
                color: white;
                padding: 14px 22px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 2000;
                font-size: 15px;
                font-weight: 500;
            ">
                {{ session('error') }}
            </div>

            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-notif-error');
                    if (toast) {
                        toast.style.transition = "opacity 0.6s ease";
                        toast.style.opacity = "0";
                        setTimeout(() => toast.remove(), 600);
                    }
                }, 2000);
            </script>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-people-fill text-secondary"></i>
                Data Guru
            </h4>

            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-excel"></i> Export (.xlsx)
                </a>

                <a href="#" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-trash"></i> Data Sampah
                </a>

                <a href="{{ route('admin.teachers.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Data
                </a>
            </div>
        </div>


        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>JK</th>
                                <th>Mapel</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($teachers as $teacher)
                                <tr>
                                    <td class="text-center fw-semibold">{{ $loop->iteration }}</td>

                                    <td>{{ $teacher->nama ?? '—' }}</td>
                                    <td>{{ $teacher->email ?? '—' }}</td>
                                    <td>{{ $teacher->jenis_kelamin ?? '—' }}</td>
                                    <td>{{ $teacher->mapel ?? '—' }}</td>
                                    <td>{{ $teacher->jabatan ?? '—' }}</td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.teachers.edit', $teacher->id) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.teachers.delete', $teacher->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <em>Belum ada data guru yang tersedia.</em>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

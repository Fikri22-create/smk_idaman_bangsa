@extends('templates.teacher')

@section('content')
<div class="container py-4">

    <h3>Data Catatan</h3>

    <a href="{{ route('teacher.notes.create') }}" class="btn btn-primary mb-3">
        Tambah Catatan
    </a>

    <div class="card">
        <div class="card-body p-0">

            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Guru Pembuat</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($notes as $note)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $note->student->nama }}</td>

                            <td>{{ $note->teacher->nama }}</td>

                            <td>{{ \Carbon\Carbon::parse($note->tanggal)->format('d M Y') }}</td>

                            <td>
                                <a href="{{ route('teacher.notes.show', $note->id) }}"
                                   class="btn btn-info btn-sm">Detail</a>

                                <a href="{{ route('teacher.notes.edit', $note->id) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('teacher.notes.delete', $note->id) }}"
                                      method="POST" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus?')"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada catatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection

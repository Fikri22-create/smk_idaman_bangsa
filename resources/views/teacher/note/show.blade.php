@extends('templates.admin')

@section('content')
<div class="container py-4">

    <h3>Detail Catatan</h3>

    <div class="card">
        <div class="card-body">

            <p><strong>Siswa:</strong> {{ $note->student->nama }}</p>
            <p><strong>Guru:</strong> {{ $note->teacher->nama }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($note->tanggal)->format('d M Y') }}</p>

            <p><strong>Isi Catatan:</strong></p>
            <div class="border p-3">
                {{ $note->isi }}
            </div>

            <div class="mt-3">
                <a href="{{ route('teacher.notes.index') }}" class="btn btn-secondary">Kembali</a>
            </div>

        </div>
    </div>

</div>
@endsection

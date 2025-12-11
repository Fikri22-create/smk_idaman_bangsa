@extends('templates.admin')

@section('content')
<div class="container py-4">

    <h3>Buat Catatan Baru</h3>

    <form action="{{ route('teacher.notes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Siswa</label>
            <select name="student_id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach (\App\Models\Student::all() as $student)
                    <option value="{{ $student->id }}">{{ $student->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Isi Catatan</label>
            <textarea name="isi" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('teacher.notes.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>
@endsection

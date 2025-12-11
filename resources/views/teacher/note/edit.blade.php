@extends('templates.admin')

@section('content')
<div class="container py-4">

    <h3>Edit Catatan</h3>

    <form action="{{ route('teacher.notes.update', $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Siswa</label>
            <select name="student_id" class="form-control" required>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}"
                        {{ $student->id == $note->student_id ? 'selected' : '' }}>
                        {{ $student->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Isi Catatan</label>
            <textarea name="isi" class="form-control" rows="4" required>{{ $note->isi }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ $note->tanggal }}" class="form-control" required>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('teacher.notes.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>
@endsection

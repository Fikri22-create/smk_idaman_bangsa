@extends('templates.admin')

@section('content')
<div class="container py-4">
    <h3>Edit Data Guru</h3>

    <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $teacher->nama) }}">
                @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}">
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">
                    <option value="L" {{ $teacher->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ $teacher->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Mapel</label>
                <input type="text" name="mapel" class="form-control" value="{{ old('mapel', $teacher->mapel) }}">
                @error('mapel') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $teacher->jabatan) }}">
                @error('jabatan') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
                @error('password') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <button class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection

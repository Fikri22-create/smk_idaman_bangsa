@extends('templates.admin')

@section('content')
<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h3 class="mb-4">Buat Data Guru</h3>

    <form action="{{ route('admin.teachers.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">
                    <option value="">-- pilih --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
                @error('jenis_kelamin') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Mapel</label>
                <input type="text" name="mapel" class="form-control" value="{{ old('mapel') }}">
                @error('mapel') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}">
                @error('jabatan') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
                @error('password') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Tambah Level Baru')

@section('content')
    <div class="container-fluid">
        <h1>Tambah Level Baru</h1>
        <p>Isi formulir di bawah untuk menambahkan level pengguna baru.</p>

        <div class="card">
            <div class="card-header">
                Form Tambah Level
            </div>
            <div class="card-body">
                <form action="{{ route('admin.levels.store') }}" method="POST">
                    @csrf {{-- Token CSRF untuk keamanan --}}

                    <div class="form-group mb-3">
                        <label for="nama_level">Nama Level</label>
                        <input type="text" class="form-control @error('nama_level') is-invalid @enderror" id="nama_level" name="nama_level" value="{{ old('nama_level') }}" required autofocus>
                        @error('nama_level')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('admin.levels.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
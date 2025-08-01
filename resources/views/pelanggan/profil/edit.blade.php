{{-- File ini mungkin tidak terpakai jika edit profil dilakukan via modal di dashboard.blade.php --}}
{{-- Namun, jika Anda ingin halaman edit profil terpisah, ini kodenya: --}}

@extends('layouts.app')

@section('title', 'Edit Profil Pelanggan')

@section('content')
<div class="container-fluid">
    <h1>Edit Profil Anda</h1>
    <p class="lead">Perbarui informasi akun Anda.</p>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Form Edit Profil
        </div>
        <div class="card-body">
            <form action="{{ route('pelanggan.profil.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>
                    <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $pelanggan->username) }}" required>
                </div>
                {{-- Jika ada password --}}
                {{-- <div class="form-group">
                    <label for="password">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div> --}}
                <small class="form-text text-muted mb-3">Hubungi admin untuk perubahan Nomor KWH atau Tarif.</small>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pelanggan.profil.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
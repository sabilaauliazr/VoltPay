@extends('layouts.app')

@section('title', 'Profil Pelanggan')

@section('content')
<div class="container-fluid">
    <h1>Profil Anda</h1>
    <p class="lead">Informasi detail akun pelanggan Anda.</p>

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
            Detail Profil
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama Pelanggan:</strong> {{ $pelanggan->nama_pelanggan }}</p>
                    <p><strong>Nomor KWH:</strong> {{ $pelanggan->nomor_kwh }}</p>
                    <p><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Username:</strong> {{ $pelanggan->username }}</p>
                    <p><strong>Daya:</strong> {{ $pelanggan->tarif->daya ?? 'N/A' }} VA</p>
                    <p><strong>Tarif per KWH:</strong> Rp {{ number_format($pelanggan->tarif->tarif_perkwh ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
            <hr>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
            {{-- Tombol edit profil bisa juga diletakkan di sini jika diperlukan --}}
            {{-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editProfileModal">
                Edit Profil
            </button> --}}
        </div>
    </div>
</div>

{{-- Modal Edit Profil (opsional, bisa dipindahkan dari dashboard jika ingin hanya ada di halaman profil) --}}
{{-- Untuk saat ini, modal edit profil tetap di dashboard.blade.php sesuai instruksi sebelumnya --}}
@endsection
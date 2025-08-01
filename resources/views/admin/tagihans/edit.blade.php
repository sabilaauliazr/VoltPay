@extends('layouts.app')

@section('title', 'Edit Status Tagihan')

@section('content')
<div class="container-fluid">
    <h1>Edit Status Tagihan #{{ $tagihan->id_tagihan }}</h1>
    <p class="lead">Perbarui status tagihan ini.</p>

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
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Form Edit Status
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tagihans.update', $tagihan->id_tagihan) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="pelanggan_info">Pelanggan</label>
                    <input type="text" class="form-control" id="pelanggan_info" value="{{ $tagihan->pelanggan->nama_pelanggan ?? 'N/A' }} ({{ $tagihan->pelanggan->nomor_kwh ?? 'N/A' }})" disabled>
                </div>
                <div class="form-group">
                    <label for="bulan_tahun">Bulan/Tahun</label>
                    <input type="text" class="form-control" id="bulan_tahun" value="{{ $tagihan->bulan }}/{{ $tagihan->tahun }}" disabled>
                </div>
                <div class="form-group">
                    <label for="total_bayar_info">Total Bayar (Pokok)</label>
                    <input type="text" class="form-control" id="total_bayar_info" value="Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}" disabled>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="Belum Lunas" {{ $tagihan->status == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="Menunggu Konfirmasi" {{ $tagihan->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Lunas" {{ $tagihan->status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.tagihans.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
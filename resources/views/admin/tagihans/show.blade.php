@extends('layouts.app')

@section('title', 'Detail Tagihan')

@section('content')
<div class="container-fluid">
    <h1>Detail Tagihan #{{ $tagihan->id_tagihan }}</h1>
    <p class="lead">Informasi lengkap mengenai tagihan ini.</p>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Informasi Tagihan
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID Tagihan:</strong> {{ $tagihan->id_tagihan }}</p>
                    <p><strong>Pelanggan:</strong> {{ $tagihan->pelanggan->nama_pelanggan ?? 'N/A' }}</p>
                    <p><strong>Nomor KWH:</strong> {{ $tagihan->pelanggan->nomor_kwh ?? 'N/A' }}</p>
                    <p><strong>Bulan/Tahun:</strong> {{ $tagihan->bulan }}/{{ $tagihan->tahun }}</p>
                    <p><strong>Jumlah Meter:</strong> {{ $tagihan->jumlah_meter }} kWh</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Total Bayar (Pokok):</strong> Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</p>
                    <p><strong>Status:</strong>
                        @if ($tagihan->status == 'Belum Lunas')
                            <span class="badge badge-danger">{{ $tagihan->status }}</span>
                        @elseif ($tagihan->status == 'Menunggu Konfirmasi')
                            <span class="badge badge-warning">{{ $tagihan->status }}</span>
                        @elseif ($tagihan->status == 'Lunas')
                            <span class="badge badge-success">{{ $tagihan->status }}</span>
                        @else
                            <span class="badge badge-secondary">{{ $tagihan->status }}</span>
                        @endif
                    </p>
                    <p><strong>Daya Pelanggan:</strong> {{ $tagihan->penggunaan->pelanggan->tarif->daya ?? 'N/A' }} VA</p>
                    <p><strong>Tarif per KWH:</strong> Rp {{ number_format($tagihan->penggunaan->pelanggan->tarif->tarif_perkwh ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            Riwayat Pembayaran Terkait
        </div>
        <div class="card-body">
            @if ($tagihan->pembayaran)
                <p><strong>ID Pembayaran:</strong> {{ $tagihan->pembayaran->id_pembayaran }}</p>
                <p><strong>Tanggal Bayar:</strong> {{ \Carbon\Carbon::parse($tagihan->pembayaran->tanggal_bayar)->format('d M Y H:i') }}</p>
                <p><strong>Jumlah Bayar (termasuk admin):</strong> Rp {{ number_format($tagihan->pembayaran->total_bayar, 0, ',', '.') }}</p>
                <p><strong>Status Pembayaran:</strong>
                    @if ($tagihan->pembayaran->status == 'Menunggu Konfirmasi')
                        <span class="badge badge-warning">{{ $tagihan->pembayaran->status }}</span>
                    @elseif ($tagihan->pembayaran->status == 'Dikonfirmasi')
                        <span class="badge badge-success">{{ $tagihan->pembayaran->status }}</span>
                    @else
                        <span class="badge badge-secondary">{{ $tagihan->pembayaran->status }}</span>
                    @endif
                </p>
                <p><strong>Metode Pembayaran:</strong> {{ $tagihan->pembayaran->metode_pembayaran ?? 'N/A' }}</p>
            @else
                <p class="text-muted">Belum ada pembayaran terkait untuk tagihan ini.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.tagihans.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar Tagihan</a>
</div>
@endsection
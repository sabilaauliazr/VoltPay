@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container-fluid">
    <h1>Detail Pembayaran</h1>
    <p class="lead">Informasi lengkap mengenai pembayaran Anda.</p>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Informasi Pembayaran #{{ $pembayaran->id_pembayaran }}
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID Pembayaran:</strong> {{ $pembayaran->id_pembayaran }}</p>
                    <p><strong>No. Meter:</strong> {{ $pembayaran->tagihan->penggunaan->pelanggan->nomor_kwh ?? 'N/A' }}</p>
                    <p><strong>Nama Pelanggan:</strong> {{ $pembayaran->tagihan->penggunaan->pelanggan->nama_pelanggan ?? 'N/A' }}</p>
                    <p><strong>Bulan Tagih:</strong> {{ $pembayaran->tagihan->bulan ?? 'N/A' }}</p>
                    <p><strong>Tahun Tagih:</strong> {{ $pembayaran->tagihan->tahun ?? 'N/A' }}</p>
                    <p><strong>Jumlah Pemakaian:</strong> {{ $pembayaran->tagihan->jumlah_meter ?? 'N/A' }} kWh</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tanggal Bayar:</strong> {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y H:i:s') }}</p>
                    <p><strong>Jumlah Bayar Pokok:</strong> Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    <p><strong>Biaya Admin:</strong> Rp {{ number_format($pembayaran->biaya_admin, 0, ',', '.') }}</p>
                    <p><strong>Total Bayar:</strong> Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</p>
                    <p><strong>Status:</strong>
                        @if ($pembayaran->status == 'Dikonfirmasi')
                            <span class="badge badge-success">Dikonfirmasi</span>
                        @else
                            <span class="badge badge-warning">Menunggu Konfirmasi</span>
                        @endif
                    </p>
                    {{-- Tambahkan bagian untuk menampilkan bukti pembayaran jika ada --}}
                    @if ($pembayaran->bukti_pembayaran)
                        <p><strong>Bukti Pembayaran:</strong> <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank">Lihat Bukti</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('pelanggan.pembayaran.index') }}" class="btn btn-secondary">Kembali ke Riwayat Pembayaran</a>
</div>
@endsection

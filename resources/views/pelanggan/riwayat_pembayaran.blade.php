@extends('layouts.app')

@section('title', 'Riwayat Pembayaran Listrik')

@section('content')
<div class="container-fluid">
    <h1>Riwayat Pembayaran Listrik</h1>
    <p>Lihat semua catatan pembayaran listrik Anda.</p>

    <div class="card">
        <div class="card-header">
            Daftar Pembayaran
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID Pembayaran</th>
                        <th>Bulan Tagih</th>
                        <th>Tahun Tagih</th>
                        <th>Jumlah Bayar</th>
                        <th>Biaya Admin</th>
                        <th>Total Dibayar</th>
                        <th>Tanggal Bayar</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPembayaran as $pembayaran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pembayaran->id_pembayaran }}</td>
                            <td>{{ $pembayaran->tagihan->bulan ?? 'N/A' }}</td>
                            <td>{{ $pembayaran->tagihan->tahun ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pembayaran->biaya_admin, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y H:i') }}</td>
                            <td>{{ str_replace('_', ' ', Str::title($pembayaran->metode_pembayaran)) }}</td> {{-- Format agar lebih rapi --}}
                            <td>
                                @if ($pembayaran->status == 'Dikonfirmasi')
                                    <span class="badge badge-success">Dikonfirmasi</span>
                                @else
                                    <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pelanggan.riwayat_pembayaran.show', $pembayaran->id_pembayaran) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">Belum ada riwayat pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection

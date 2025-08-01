@extends('layouts.app')

@section('title', 'Laporan Pembayaran')

@section('content')
<div class="container-fluid">
    <h1>Laporan Pembayaran</h1>
    <p>Lihat ringkasan dan detail pembayaran yang masuk.</p>

    <div class="card mb-4">
        <div class="card-header">
            Filter Laporan
        </div>
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="form-inline">
                <div class="form-group mr-3">
                    <label for="bulan" class="mr-2">Bulan</label>
                    <select name="bulan" id="bulan" class="form-control">
                        @foreach ($listBulan as $key => $value)
                            <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mr-3">
                    <label for="tahun" class="mr-2">Tahun</label>
                    <select name="tahun" id="tahun" class="form-control">
                        @foreach ($listTahun as $year)
                            <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Reset Filter</a>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="fs-5">Total Pembayaran Dikonfirmasi ({{ $listBulan[$bulan] }} {{ $tahun }})</div>
                    <div class="fs-2 fw-bold">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="fs-5">Total Tagihan Belum Bayar</div>
                    <div class="fs-2 fw-bold">Rp {{ number_format($totalTagihanBelumBayar, 0, ',', '.') }}</div>
                    <small>{{ $jumlahTagihanBelumBayar }} Tagihan</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="fs-5">Total Pelanggan Terdaftar</div>
                    <div class="fs-2 fw-bold">{{ number_format($totalPelanggan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            Daftar Pembayaran Dikonfirmasi ({{ $listBulan[$bulan] }} {{ $tahun }})
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID Pembayaran</th>
                        <th>No. Meter</th>
                        <th>Nama Pelanggan</th>
                        <th>Bulan Tagih</th>
                        <th>Tahun Tagih</th>
                        <th>Jumlah Bayar</th>
                        <th>Tanggal Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPembayaran as $pembayaran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pembayaran->id_pembayaran }}</td>
                            {{-- Pastikan relasi tagihan, penggunaan, dan pelanggan dimuat --}}
                            <td>{{ $pembayaran->tagihan->penggunaan->pelanggan->nomor_kwh ?? 'N/A' }}</td>
                            <td>{{ $pembayaran->tagihan->penggunaan->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                            <td>{{ $pembayaran->tagihan->bulan ?? 'N/A' }}</td> {{-- KOREKSI: Gunakan $pembayaran->tagihan->bulan --}}
                            <td>{{ $pembayaran->tagihan->tahun ?? 'N/A' }}</td> {{-- KOREKSI: Gunakan $pembayaran->tagihan->tahun --}}
                            <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y H:i') ?? 'N/A' }}</td>
                            <td>
                                @if ($pembayaran->status == 'Dikonfirmasi')
                                    <span class="badge badge-success">Dikonfirmasi</span>
                                @else
                                    <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pembayarans.show', $pembayaran->id_pembayaran) }}" class="btn btn-sm btn-info">Detail</a>
                                {{-- Tombol Hapus (opsional, tergantung kebutuhan laporan) --}}
                                {{-- <form action="{{ route('admin.pembayarans.destroy', $pembayaran->id_pembayaran) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')">Hapus</button>
                                </form> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data pembayaran untuk bulan {{ $listBulan[$bulan] }} tahun {{ $tahun }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

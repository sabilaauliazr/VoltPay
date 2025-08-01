@extends('layouts.app')

@section('title', 'Manajemen Pelanggan')

@section('content')
    <div class="container-fluid">
        <h1>Manajemen Pelanggan</h1>
        <p>Halaman ini digunakan untuk mengelola data pelanggan.</p>

        <a href="{{ route('admin.pelanggans.create') }}" class="btn btn-primary mb-3">Tambah Pelanggan Baru</a>

        {{-- Pesan Sukses atau Error --}}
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

        <div class="card">
            <div class="card-header">
                Daftar Pelanggan
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>No. KWH</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Daya (Tarif)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelanggans as $pelanggan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pelanggan->username }}</td>
                                <td>{{ $pelanggan->nomor_kwh }}</td>
                                <td>{{ $pelanggan->nama_pelanggan }}</td>
                                <td>{{ $pelanggan->alamat }}</td>
                                <td>{{ number_format($pelanggan->tarif->daya ?? 0) }} VA (Rp {{ number_format($pelanggan->tarif->tarif_perkwh ?? 0, 0, ',', '.') }}/kWh)</td> {{-- Tampilkan daya dan tarif --}}
                                <td>
                                    <a href="{{ route('admin.pelanggans.edit', $pelanggan->id_pelanggan) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.pelanggans.destroy', $pelanggan->id_pelanggan) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan {{ $pelanggan->nama_pelanggan }}?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
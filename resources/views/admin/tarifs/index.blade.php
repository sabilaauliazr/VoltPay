@extends('layouts.app')

@section('title', 'Manajemen Tarif')

@section('content')
<div class="container-fluid">
    <h1>Manajemen Tarif Listrik</h1>
    <p>Halaman ini digunakan untuk mengelola data tarif listrik.</p>

    {{-- Pesan sukses/error dari controller --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @enderror

    <a href="{{ route('admin.tarifs.create') }}" class="btn btn-primary mb-3">Tambah Tarif Baru</a>

    <div class="card">
        <div class="card-header">
            Daftar Tarif
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Daya (VA)</th>
                        <th>Tarif per kWh (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tarifs as $tarif) {{-- Pastikan Anda melooping variabel $tarifs --}}
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tarif->daya }}</td>
                            <td>Rp {{ number_format($tarif->tarif_perkwh, 0, ',', '.') }}</td>
                            <td>
                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.tarifs.edit', $tarif->id_tarif) }}" class="btn btn-sm btn-warning">Edit</a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.tarifs.destroy', $tarif->id_tarif) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tarif ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data tarif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
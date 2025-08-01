@extends('layouts.app')

@section('title', 'Manajemen Level')

@section('content')
    <div class="container-fluid">
        <h1>Manajemen Level</h1>
        <p>Halaman ini digunakan untuk mengelola data level pengguna.</p>

        <a href="{{ route('admin.levels.create') }}" class="btn btn-primary mb-3">Tambah Level Baru</a>

        {{-- Pesan Sukses atau Error (dari session) --}}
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
                Daftar Level
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($levels as $level)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $level->nama_level }}</td>
                            <td>
                                {{-- Hapus bagian ini (atau jadikan komentar) --}}
                                {{-- @if (property_exists($level, 'id_level'))
                                    Debug ID: {{ $level->id_level }} <br>
                                @elseif (property_exists($level, 'id'))
                                    Debug ID: {{ $level->id }} <br>
                                @else
                                    Debug ID: Primary key not found! <br>
                                @endif --}}

                                <a href="{{ route('admin.levels.edit', $level->id_level) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.levels.destroy', $level->id_level) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus level {{ $level->nama_level }}?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data level.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Edit Level')

@section('content')
<div class="container-fluid">
    <h1>Edit Level</h1>
    <p>Formulir untuk mengubah data level.</p>

    <div class="card">
        <div class="card-header">
            Form Edit Level
        </div>
        <div class="card-body">
            <form action="{{ route('admin.levels.update', $level->id_level) }}" method="POST">
                @csrf
                @method('PUT') {{-- Penting untuk metode UPDATE --}}

                <div class="mb-3">
                    <label for="nama_level" class="form-label">Nama Level</label>
                    <input type="text" class="form-control @error('nama_level') is-invalid @enderror" id="nama_level" name="nama_level" value="{{ old('nama_level', $level->nama_level) }}" required>
                    @error('nama_level')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Perbarui Level</button>
                <a href="{{ route('admin.levels.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection

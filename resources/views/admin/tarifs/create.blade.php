@extends('layouts.app')

@section('title', 'Tambah Tarif Baru')

@section('content')
<div class="container-fluid">
    <h1>Tambah Tarif Baru</h1>
    <p>Isi formulir di bawah ini untuk menambahkan tarif baru.</p>

    <div class="card">
        <div class="card-header">
            Form Tambah Tarif
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tarifs.store') }}" method="POST">
                @csrf {{-- Token CSRF untuk keamanan --}}

                <div class="mb-3">
                    <label for="daya" class="form-label">Daya (VA)</label>
                    <input type="number" class="form-control @error('daya') is-invalid @enderror" id="daya" name="daya" value="{{ old('daya') }}" required>
                    @error('daya')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tarif_perkwh" class="form-label">Tarif per kWh (Rp)</label>
                    <input type="number" step="0.01" class="form-control @error('tarif_perkwh') is-invalid @enderror" id="tarif_perkwh" name="tarif_perkwh" value="{{ old('tarif_perkwh') }}" required>
                    @error('tarif_perkwh')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.tarifs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('alat-medis.layout')

@section('title', 'Edit Alat Medis')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0">✏️ Edit Alat Medis</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('alat-medis.update', $alatMedi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Alat <span class="text-danger">*</span></label>
                        <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" 
                            value="{{ old('nama_alat', $alatMedi->nama_alat) }}">
                        @error('nama_alat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Alat <span class="text-danger">*</span></label>
                        <input type="text" name="kode_alat" class="form-control @error('kode_alat') is-invalid @enderror" 
                            value="{{ old('kode_alat', $alatMedi->kode_alat) }}">
                        @error('kode_alat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Diagnostik" {{ old('kategori', $alatMedi->kategori) == 'Diagnostik' ? 'selected' : '' }}>Diagnostik</option>
                            <option value="Bedah" {{ old('kategori', $alatMedi->kategori) == 'Bedah' ? 'selected' : '' }}>Bedah</option>
                            <option value="Terapi" {{ old('kategori', $alatMedi->kategori) == 'Terapi' ? 'selected' : '' }}>Terapi</option>
                            <option value="Laboratorium" {{ old('kategori', $alatMedi->kategori) == 'Laboratorium' ? 'selected' : '' }}>Laboratorium</option>
                            <option value="Lainnya" {{ old('kategori', $alatMedi->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" 
                                value="{{ old('stok', $alatMedi->stok) }}">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" 
                                value="{{ old('harga', $alatMedi->harga) }}">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" 
                            rows="3">{{ old('deskripsi', $alatMedi->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">💾 Update</button>
                        <a href="{{ route('alat-medis.index') }}" class="btn btn-secondary">↩️ Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
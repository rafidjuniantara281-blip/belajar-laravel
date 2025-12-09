@extends('alat-medis.layout')

@section('title', 'Detail Alat Medis')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">👁️ Detail Alat Medis</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Kode Alat</th>
                        <td><span class="badge bg-secondary fs-6">{{ $alatMedi->kode_alat }}</span></td>
                    </tr>
                    <tr>
                        <th>Nama Alat</th>
                        <td><strong>{{ $alatMedi->nama_alat }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $alatMedi->kategori }}</td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>
                            <span class="badge {{ $alatMedi->stok > 10 ? 'bg-success' : 'bg-danger' }}">
                                {{ $alatMedi->stok }} unit
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td><strong class="text-success">Rp {{ number_format($alatMedi->harga, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $alatMedi->deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Tanggal</th>
                        <td>{{ $alatMedi->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td>{{ $alatMedi->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('alat-medis.edit', $alatMedi->id) }}" class="btn btn-warning">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('alat-medis.destroy', $alatMedi->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                            🗑️ Hapus
                        </button>
                    </form>
                    <a href="{{ route('alat-medis.index') }}" class="btn btn-secondary">
                        ↩️ Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
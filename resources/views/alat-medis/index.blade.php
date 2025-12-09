@extends('alat-medis.layout')

@section('title', 'Daftar Alat Medis')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2>Daftar Alat Medis</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('alat-medis.create') }}" class="btn btn-primary">
            ➕ Tambah Alat Medis
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Alat</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alatMedis as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-secondary">{{ $item->kode_alat }}</span></td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->stok }} unit</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('alat-medis.show', $item->id) }}" class="btn btn-sm btn-info">
                                    👁️ Lihat
                                </a>
                                <a href="{{ route('alat-medis.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('alat-medis.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data alat medis</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $alatMedis->links() }}
        </div>
    </div>
</div>
@endsection
<?php

namespace App\Http\Controllers;

use App\Models\AlatMedis;
use Illuminate\Http\Request;

class AlatMedisController extends Controller
{
    // Menampilkan semua data (READ)
    public function index()
    {
        $alatMedis = AlatMedis::latest()->paginate(10);
        return view('alat-medis.index', compact('alatMedis'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('alat-medis.create');
    }

    // Menyimpan data baru (CREATE)
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|max:255',
            'kode_alat' => 'required|unique:alat_medis',
            'kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable'
        ]);

        AlatMedis::create($request->all());

        return redirect()->route('alat-medis.index')
            ->with('success', 'Alat medis berhasil ditambahkan!');
    }

    // Menampilkan detail 1 data
    public function show(AlatMedis $alatMedi)
    {
        return view('alat-medis.show', compact('alatMedi'));
    }

    // Menampilkan form edit
    public function edit(AlatMedis $alatMedi)
    {
        return view('alat-medis.edit', compact('alatMedi'));
    }

    // Update data (UPDATE)
    public function update(Request $request, AlatMedis $alatMedi)
    {
        $request->validate([
            'nama_alat' => 'required|max:255',
            'kode_alat' => 'required|unique:alat_medis,kode_alat,' . $alatMedi->id,
            'kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable'
        ]);

        $alatMedi->update($request->all());

        return redirect()->route('alat-medis.index')
            ->with('success', 'Alat medis berhasil diupdate!');
    }

    // Hapus data (DELETE)
    public function destroy(AlatMedis $alatMedi)
    {
        $alatMedi->delete();

        return redirect()->route('alat-medis.index')
            ->with('success', 'Alat medis berhasil dihapus!');
    }
}
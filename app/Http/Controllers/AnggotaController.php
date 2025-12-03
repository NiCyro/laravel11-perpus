<?php

namespace App\Http\Controllers;

use App\Models\Anggota_m;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    // =============================
    // Tampilkan daftar anggota
    // =============================
    public function index()
    {
        $anggota = Anggota_m::paginate(5);
        return view('anggota.index', compact('anggota'));
    }

    // =============================
    // Halaman tambah anggota
    // =============================
    public function create()
    {
        return view('anggota.create');
    }

    // =============================
    // Simpan data anggota baru
    // =============================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nim'   => 'required|regex:/^[A-Za-z0-9.]+$/|min:8|max:20|unique:mst_anggota,Nim',
            'Nama'  => 'required|min:3|max:100',
            'Prodi' => 'required',
        ], [
            'Nim.required' => 'NIM wajib diisi!',
            'Nim.regex'    => 'Format NIM hanya boleh huruf, angka, dan titik!',
            'Nim.unique'   => 'NIM sudah terdaftar!',
            'Nama.required' => 'Nama wajib diisi!',
            'Prodi.required' => 'Program Studi wajib diisi!',
        ]);

        Anggota_m::create($validated);

        return redirect()->route('anggota.index')->with('success', 'Data berhasil ditambahkan!');
    }

    // =============================
    // Halaman edit anggota
    // =============================
    public function edit($id)
    {
        $anggota = Anggota_m::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    // =============================
    // Update data anggota
    // =============================
    public function update(Request $request, $id)
    {
        $anggota = Anggota_m::findOrFail($id);

        $validated = $request->validate([
            // abaikan id yang sedang di-update
            'Nim'   => 'required|regex:/^[A-Za-z0-9.]+$/|min:8|max:20|unique:mst_anggota,Nim,' . $id . ',ID_Anggota',
            'Nama'  => 'required|min:3|max:100',
            'Prodi' => 'required',
        ], [
            'Nim.required' => 'NIM wajib diisi!',
            'Nim.regex'    => 'Format NIM hanya boleh huruf, angka, dan titik!',
            'Nim.unique'   => 'NIM sudah terdaftar oleh anggota lain!',
            'Nama.required' => 'Nama wajib diisi!',
            'Prodi.required' => 'Program Studi wajib diisi!',
        ]);

        $anggota->update($validated);

        return redirect()->route('anggota.index')->with('success', 'Data berhasil diperbarui!');
    }

    // =============================
    // Hapus anggota
    // =============================
    public function destroy($id)
    {
        $anggota = Anggota_m::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Data berhasil dihapus!');
    }
}

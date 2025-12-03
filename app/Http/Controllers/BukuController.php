<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;

class BukuController extends Controller
{
    protected $opt_kategori;

    public function __construct()
    {
        $this->opt_kategori = [
            ''        => '- Pilih salah satu -',
            'novel'   => 'Novel',
            'komik'   => 'Komik',
            'kamus'   => 'Kamus',
            'program' => 'Pemrograman'
        ];
    }

    // Tampilkan daftar buku
    public function index()
    {
        $buku = Buku_m::paginate(5);
        return view('buku.list', [
            'buku'        => $buku,
            'optkategori' => $this->opt_kategori,
        ]);
    }

    // Form tambah buku
    public function create()
    {
        return view('buku.add', [
            'is_update'   => false,
            'optkategori' => $this->opt_kategori,
        ]);
    }

    // Simpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Judul'     => 'required|min:3|max:100',
            'Pengarang' => 'required|min:3|max:50',
            'Kategori'  => 'required',
        ]);

        Buku_m::create($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    // Form edit buku
    public function edit(Buku_m $buku)
    {
        return view('buku.edit', [
            'is_update'   => true,
            'buku'        => $buku,
            'optkategori' => $this->opt_kategori,
        ]);
    }

    // Update buku
    public function update(Request $request, Buku_m $buku)
    {
        $validated = $request->validate([
            'Judul'     => 'required|min:3|max:100',
            'Pengarang' => 'required|min:3|max:50',
            'Kategori'  => 'required',
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    // Hapus buku
    public function destroy(Buku_m $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Pinjam_m;
use App\Models\Anggota_m;
use App\Models\Buku_m;
use Illuminate\Http\Request;

class PinjamController extends Controller
{
    public function index()
    {
        $pinjam = Pinjam_m::with(['anggota', 'buku'])
            ->orderBy('id','DESC')
            ->paginate(5);

        return view('pinjam.index', compact('pinjam'));
    }

    public function create()
    {
        return view('pinjam.create', [
            'anggota' => Anggota_m::all(),
            'buku' => Buku_m::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:mst_anggota,ID_Anggota',
            'buku_id'    => 'required|exists:mst_buku,ID_Buku',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali'=> 'required|date|after_or_equal:tgl_pinjam'
        ]);

        Pinjam_m::create([
            'anggota_id' => $request->anggota_id,
            'buku_id'    => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali'=> $request->tgl_kembali,
        ]);

        return redirect()->route('pinjam.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        return view('pinjam.edit', [
            'pinjam' => Pinjam_m::findOrFail($id),
            'anggota' => Anggota_m::all(),
            'buku' => Buku_m::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'anggota_id' => 'required|exists:mst_anggota,ID_Anggota',
            'buku_id'    => 'required|exists:mst_buku,ID_Buku',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali'=> 'required|date|after_or_equal:tgl_pinjam'
        ]);

        $pinjam = Pinjam_m::findOrFail($id);

        $pinjam->update([
            'anggota_id' => $request->anggota_id,
            'buku_id'    => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali'=> $request->tgl_kembali,
        ]);

        return redirect()->route('pinjam.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Pinjam_m::findOrFail($id)->delete();
        return redirect()->route('pinjam.index')->with('success', 'Data berhasil dihapus!');
    }
}

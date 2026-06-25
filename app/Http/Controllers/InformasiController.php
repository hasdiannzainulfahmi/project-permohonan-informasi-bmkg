<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use App\Models\Jenper;
use Illuminate\Http\Request;

class InformasiController extends Controller
{
    public function index()
    {
        $informasis = Informasi::with('jenper')->get();
        $jenpers = Jenper::all();

        return view('Backend.Informasi.index', compact('informasis','jenpers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jenper'      => 'required',
            'nama_informasi' => 'required',
            'satuan'         => 'required',
            'tarif'          => 'required'
        ]);

        Informasi::create([
            'id_jenper'      => $request->id_jenper,
            'nama_informasi' => $request->nama_informasi,
            'satuan'         => $request->satuan,
            'tarif'          => $request->tarif
        ]);

        return redirect()->back()->with('success', 'Informasi berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_jenper'      => 'required',
            'nama_informasi' => 'required',
            'satuan'         => 'required',
            'tarif'          => 'required'
        ]);

        Informasi::where('id_informasi', $id)->update([
            'id_jenper'      => $request->id_jenper,
            'nama_informasi' => $request->nama_informasi,
            'satuan'         => $request->satuan,
            'tarif'          => $request->tarif
        ]);

        return redirect()->back()->with('success', 'Informasi berhasil diperbarui');
    }

    public function destroy($id)
    {
        Informasi::where('id_informasi', $id)->delete();

        return redirect()->back()->with('success', 'Informasi berhasil dihapus');
    }
}

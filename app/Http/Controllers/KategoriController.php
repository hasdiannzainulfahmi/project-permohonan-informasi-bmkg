<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Jenper;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::with('jenper')->get();
        $jenpers = Jenper::all();

        return view('Backend.Kategori.index', compact('kategoris','jenpers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_jenper' => 'required|exists:jenpers,id_jenper',
            'nama_kategori' => 'required|max:100'
        ]);

        Kategori::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'id_jenper' => 'required|exists:jenpers,id_jenper',
            'nama_kategori' => 'required|max:100'
        ]);

        Kategori::where('id_kategori', $id)->update($validated);

        return back()->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kategori::where('id_kategori', $id)->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }
}

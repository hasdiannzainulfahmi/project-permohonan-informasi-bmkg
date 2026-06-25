<?php

namespace App\Http\Controllers;

use App\Models\Jenper;
use Illuminate\Http\Request;

class JenperController extends Controller
{
    public function index()
    {
        $jenpers = Jenper::all();
        return view('Backend.Jenper.index', compact('jenpers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenper' => 'required|max:50'
        ]);

        Jenper::create($validated);

        return back()->with('success','Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_jenper' => 'required|max:50'
        ]);

        Jenper::where('id_jenper', $id)->update($validated);

        return back()->with('success','Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        Jenper::where('id_jenper',$id)->delete();

        return back()->with('success','Data berhasil dihapus');
    }
}

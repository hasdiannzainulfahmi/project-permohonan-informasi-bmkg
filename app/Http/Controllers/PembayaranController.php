<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::orderBy('id_pembayaran', 'desc')->get();
        return view('Backend.Pembayaran.index', compact('pembayarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|max:50',
            'no_pembayaran'     => 'required|max:50',
        ], [
            'metode_pembayaran.required' => 'Metode pembayaran wajib diisi',
            'no_pembayaran.required'     => 'Nomor pembayaran wajib diisi',
        ]);

        Pembayaran::create([
            'metode_pembayaran' => $request->metode_pembayaran,
            'no_pembayaran'     => $request->no_pembayaran,
        ]);

        return redirect()->back()
            ->with('success', 'Data pembayaran berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|max:50',
            'no_pembayaran'     => 'required|max:50',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);

        $pembayaran->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'no_pembayaran'     => $request->no_pembayaran,
        ]);

        return redirect()->back()
            ->with('success', 'Data pembayaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->back()
            ->with('success', 'Data pembayaran berhasil dihapus');
    }
}

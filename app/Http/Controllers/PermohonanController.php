<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\Jenper;
use App\Models\User;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use App\Notifications\StatusPermohonanUpdated;
use Illuminate\Notifications\DatabaseNotification;

class PermohonanController extends Controller
{
    public function index()
    {
        $permohonans = Permohonan::with(['user','jenper','pembayaran'])->get();
        $users = User::all();
        $jenpers = Jenper::all();
        $pembayarans = Pembayaran::all();

        return view('Backend.permohonan.index', compact(
            'permohonans','users','jenpers','pembayarans'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user'=>'required',
            'nama'=>'required',
            'id_jenper'=>'required',
            'id_pembayaran'=>'nullable',
            'no_hp'=>'required',
            'instansi'=>'required',
            'no_kk'=>'required',
            'alamat'=>'required',
            'status'=>'nullable',
            'poto_ktp'=>'required|file|mimes:jpg,jpeg,png,pdf',
            'surat_permohonan'=>'required|file|mimes:pdf,doc,docx',
            'bukti_pembayaran'=>'nullable|file|mimes:jpg,jpeg,png,pdf',
            'priode_mulai'=>'required',
            'priode_sampai'=>'required',
        ]);

        // Upload file
        $data['poto_ktp'] = $request->file('poto_ktp')->store('ktp','public');
        $data['surat_permohonan'] = $request->file('surat_permohonan')->store('surat','public');

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti','public');
        }

        // 🔥 AUTO STATUS & WAKTU DIAJUKAN
        $data['status'] = 'pending';
        $data['waktu_diajukan'] = now();

        Permohonan::create($data);

        return back()->with('success','Permohonan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $p = Permohonan::findOrFail($id);

        $data = $request->validate([
            'id_user'=>'required',
            'nama'=>'required',
            'id_jenper'=>'required',
            'id_pembayaran'=>'nullable',
            'no_hp'=>'required',
            'instansi'=>'required',
            'no_kk'=>'required',
            'alamat'=>'required',
            'status'=>'nullable',
            'priode_mulai'=>'required',
            'priode_sampai'=>'required',
        ]);

        if ($request->hasFile('poto_ktp')) {
            $data['poto_ktp'] = $request->file('poto_ktp')->store('ktp','public');
        }

        if ($request->hasFile('surat_permohonan')) {
            $data['surat_permohonan'] = $request->file('surat_permohonan')->store('surat','public');
        }

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti','public');
        }

        $p->update($data);

        return back()->with('success','Permohonan berhasil diupdate');
    }

    public function destroy($id)
    {
        Permohonan::findOrFail($id)->delete();
        return back()->with('success','Permohonan dihapus');
    }

    // Halaman update status
    public function editStatus($id)
    {
        $p = Permohonan::with(['user', 'jenper'])->findOrFail($id);
        return view('Backend.Permohonan.update_permohonan', compact('p'));
    }

    // 🔥 UPDATE STATUS + WAKTU OTOMATIS
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'file_hasil' => 'nullable|file|mimes:pdf,zip,rar,xlsx,csv,jpg,png'
        ]);

        $permohonan = Permohonan::findOrFail($id);

        // 🔥 LOGIKA STATUS + WAKTU
        if ($request->status == 'pending') {
            if (!$permohonan->waktu_diajukan) {
                $permohonan->waktu_diajukan = now();
            }
        }

        if ($request->status == 'proses') {
            if (!$permohonan->waktu_diproses) {
                $permohonan->waktu_diproses = now();
            }
        }

        if ($request->status == 'selesai') {
            if (!$permohonan->waktu_selesai) {
                $permohonan->waktu_selesai = now();
            }
        }

        // Update status
        $permohonan->status = $request->status;

        // Upload file hasil
        if ($request->hasFile('file_hasil')) {
            $file = $request->file('file_hasil')->store('hasil', 'public');
            $permohonan->file_hasil = $file;
        }

        $permohonan->save();

        // 🔔 NOTIFIKASI
        if ($permohonan->user) {
            $permohonan->user->notify(
                new StatusPermohonanUpdated($permohonan, 'user')
            );
        }

        return redirect()->route('permohonan.index')
            ->with('success', 'Status permohonan berhasil diupdate.');
    }

    public function readNotif($id)
    {
        $notif = DatabaseNotification::findOrFail($id);

        if ((string) $notif->notifiable_id !== (string) auth()->user()->id_user) {
            abort(403);
        }

        $notif->markAsRead();

        return redirect()->route('permohonan.editStatus', $notif->data['permohonan_id']);
    }

    public function detailPemohon($id)
    {
        $permohonan = Permohonan::with(['user','jenper','pembayaran'])
            ->findOrFail($id);

        return view('Backend.Permohonan.detail', compact('permohonan'));
    }
}
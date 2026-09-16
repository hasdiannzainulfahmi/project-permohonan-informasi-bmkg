<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Permohonan;
use App\Models\Jenper;
use App\Models\Kategori;
use App\Models\Informasi;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use App\Notifications\StatusPermohonanUpdated; 

class FrontController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = null;
        if (auth()->check()) {
            $user = auth()->user()->load('permohonans');
        }
        return view('Frontend.home', compact('user'));
    }

    public function permohonan()
    {
        $jenpers = Jenper::all();
        $pembayarans = Pembayaran::all();
        return view('Frontend.form_perrmohonan', compact('jenpers','pembayarans'));
    }

    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'id_jenper'        => 'required|exists:jenpers,id_jenper',
            'informasi'        => 'required|array',
            'informasi.*'      => 'exists:informasis,id_informasi',
            'id_pembayaran'    => 'nullable',
            'no_hp'            => 'required|max:50',
            'nama'             => 'required|max:100',
            'instansi'         => 'required|max:100',
            'no_kk'            => 'required|max:50',
            'alamat'           => 'required|max:100',
            'poto_ktp'         => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'surat_permohonan' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'keterangan'       => 'required',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'priode_mulai'     => 'required|date',
            'priode_sampai'    => 'required|date',
        ]);

        // Ambil jenis permohonan dari database
        $jenper = Jenper::find($validated['id_jenper']);

        // --- FIXED LOGIKA STATUS OTOMATIS NON-PNBP ---
        $status = 'pending'; // Default status awal

        if ($jenper) {
            // Mengubah 'NON-PNBP' (atau variasi spasi/strip lainnya) menjadi 'nonpnbp'
            $namaJenperBersih = str_replace([' ', '-'], '', strtolower($jenper->nama_jenper));

            // Jika string yang sudah dibersihkan adalah 'nonpnbp', langsung ganti ke 'proses'
            if ($namaJenperBersih === 'nonpnbp') {
                $status = 'proses';
            }
        }
        // ---------------------------------------------

        $permohonan = new Permohonan();
        $permohonan->id_user       = Auth::user()->id_user;
        $permohonan->id_jenper     = $validated['id_jenper'];
        $permohonan->id_pembayaran = $validated['id_pembayaran'] ?? null;
        $permohonan->no_hp         = $validated['no_hp'];
        $permohonan->nama          = $validated['nama'];
        $permohonan->instansi      = $validated['instansi'];
        $permohonan->no_kk         = $validated['no_kk'];
        $permohonan->alamat        = $validated['alamat'];
        $permohonan->keterangan    = $validated['keterangan'];
        $permohonan->status        = $status;
        $permohonan->priode_mulai  = $validated['priode_mulai'];
        $permohonan->priode_sampai = $validated['priode_sampai'];

        $uploadFile = function ($fieldName, $folderName) use ($request) {
            if ($request->hasFile($fieldName)) {
                $file = $request->file($fieldName);
                $fileName = $fieldName . '_' . time() . '_' . Str::random(5)
                    . '.' . $file->getClientOriginalExtension();
                return $file->storeAs($folderName, $fileName, 'public');
            }
            return null;
        };

        $permohonan->poto_ktp         = $uploadFile('poto_ktp', 'poto_ktp');
        $permohonan->surat_permohonan = $uploadFile('surat_permohonan', 'surat_permohonan');
        $permohonan->bukti_pembayaran = $uploadFile('bukti_pembayaran', 'bukti_pembayaran');

        $permohonan->save();

        // 🔔 NOTIFIKASI KE ADMIN
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new StatusPermohonanUpdated($permohonan, 'admin', $status));
        }

        $permohonan->informasis()->attach($validated['informasi']);

        return redirect()->route('pembayaran.form')
            ->with('success', 'Permohonan berhasil dikirim');
    }

    public function updateBuktiPembayaran(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $permohonan = Permohonan::where('id_permohonan', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $namaFile = 'bukti_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('bukti_pembayaran', $namaFile, 'public');

            $permohonan->bukti_pembayaran = $path;
            $permohonan->status = 'proses';
            $permohonan->save();

            // 🔔 NOTIFIKASI KE ADMIN - STATUS PROSES
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new StatusPermohonanUpdated($permohonan, 'admin', 'proses'));
            }
        }

        return redirect()->route('permohonan.selesai', $permohonan->id_permohonan)
            ->with('success', 'Bukti pembayaran berhasil diupload dan sedang diproses');
    }

    public function getKategoriInformasi($id)
    {
        $jenper = Jenper::with('informasis')
            ->where('id_jenper', $id)
            ->first();

        return response()->json([
            'informasis' => $jenper ? $jenper->informasis : [],
        ]);
    }

    public function form_pembayaran()
    {
        $permohonan = Permohonan::with(['jenper', 'pembayaran'])
                        ->where('id_user', Auth::user()->id_user)
                        ->latest()
                        ->first();

        return view('Frontend.form_pembayaran', compact('permohonan'));
    }

    public function ShowInvoice($id_permohonan)
    {
        $permohonan = Permohonan::with(['jenper', 'pembayaran'])
            ->where('id_permohonan', $id_permohonan)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        return view('Frontend.invoice_data', compact('permohonan'));
    }

    public function downloadInvoice($id_permohonan)
    {
        $permohonan = Permohonan::with(['jenper', 'pembayaran'])
            ->where('id_permohonan', $id_permohonan)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        return Pdf::loadView('Frontend.invoice_data', compact('permohonan'))
            ->setPaper('a4', 'portrait')
            ->download('Invoice-BMKG-' . $permohonan->id_permohonan . '.pdf');
    }

    public function end($id)
    {
        $permohonan = Permohonan::with(['user', 'jenper'])->findOrFail($id);
        return view('Frontend.selesai', compact('permohonan'));
    }

    public function readNotif($id)
    {
        $notif = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $permohonanId = $notif->data['permohonan_id'];
        $notif->delete();

        return redirect()->route('permohonan.selesai', $permohonanId);
    }
}
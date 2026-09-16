<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    // Halaman list dokumen di bagian Backend/Admin
    public function index()
    {
        $templates = Template::latest()->get();
        return view('Backend.Template.index', compact('templates'));
    }

    // Menyimpan dokumen baru yang diupload Admin
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required|max:150',
            'file_pdf'     => 'required|file|mimes:pdf|max:2048' // Maksimal 2 MB
        ]);

        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            
            // Hitung ukuran file secara otomatis (KB atau MB)
            $bytes = $file->getSize();
            $ukuran = ($bytes >= 1048576) ? number_format($bytes / 1048576, 2) . ' MB' : number_format($bytes / 1024, 2) . ' KB';

            // Berikan nama unik untuk file PDF
            $namaFile = 'template_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            
            // Simpan ke folder public/templates
            $path = $file->storeAs('templates', $namaFile, 'public');

            Template::create([
                'nama_dokumen' => $request->nama_dokumen,
                'file_pdf'     => $namaFile,
                'ukuran_file'  => $ukuran
            ]);

            return redirect()->back()->with('success', 'Template berkas permohonan berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah file.');
    }

    // Menghapus berkas template
    public function destroy($id)
    {
        $template = Template::findOrFail($id);

        // Hapus file fisik dari storage jika ada
        if (Storage::disk('public')->exists('templates/' . $template->file_pdf)) {
            Storage::disk('public')->delete('templates/' . $template->file_pdf);
        }

        $template->delete();

        return redirect()->back()->with('success', 'Template berkas berhasil dihapus.');
    }
}
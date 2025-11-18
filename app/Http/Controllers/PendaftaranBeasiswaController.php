<?php

namespace App\Http\Controllers;

use App\Models\JenisBeasiswa;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranBeasiswaController extends Controller
{
    private const DEFAULT_IPK = 3.40;

    public function jenisBeasiswa()
    {
        $jenisBeasiswa = JenisBeasiswa::orderBy('minimal_ipk', 'desc')->get();

        return view('jenis_beasiswa', compact('jenisBeasiswa'));
    }

    public function create()
    {
        $ipk = random_int(250, 400) / 100;
        session(['ipk_value' => $ipk]);
        $jenisBeasiswa = JenisBeasiswa::orderBy('nama')->get();

        return view('form_pendaftaran', compact('ipk', 'jenisBeasiswa'));
    }

    public function store(Request $request)
    {
        $ipk = session('ipk_value', self::DEFAULT_IPK);
        $request->merge(['ipk' => $ipk]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns'],
            'no_hp' => ['required', 'regex:/^[0-9]+$/'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'ipk' => ['required', 'numeric', 'min:0', 'max:4'],
            'jenis_beasiswa_id' => ['nullable', 'exists:jenis_beasiswa,id'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,jpg', 'max:2048'],
        ]);

        $minimal = JenisBeasiswa::min('minimal_ipk');

        if ($ipk < $minimal) {
            return back()
                ->withErrors(['ipk' => 'IPK Anda belum memenuhi syarat beasiswa.'])->withInput();
        }

        $filePath = null;
        if ($request->hasFile('dokumen')) {
            $filePath = $request->file('dokumen')->store('berkas', 'public');
        }

        $jenisBeasiswaId = $validated['jenis_beasiswa_id'] ?? null;
        $statusAjuan = 'belum diverifikasi';
        if ($jenisBeasiswaId) {
            $jenisDipilih = JenisBeasiswa::find($jenisBeasiswaId);
            if ($jenisDipilih && $ipk >= $jenisDipilih->minimal_ipk) {
                $statusAjuan = 'terverifikasi';
            }
        }

        Pendaftaran::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'semester' => $validated['semester'],
            'ipk' => $validated['ipk'],
            'jenis_beasiswa_id' => $jenisBeasiswaId,
            'file_path' => $filePath,
            'status_ajuan' => $statusAjuan,
        ]);

        session()->forget('ipk_value');

        return redirect()->route('hasil.pendaftaran')->with('success', 'Beasiswa Berhasil Didaftarkan, Selamat ya!.');
    }

    public function hasil()
    {
        $pendaftarans = Pendaftaran::with('jenisBeasiswa')->latest()->get();

        return view('hasil_pendaftaran', compact('pendaftarans'));
    }
}

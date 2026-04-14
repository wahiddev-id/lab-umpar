<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\PendaftaranPraktikum;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateController extends Controller
{
    /**
     * Generate sertifikat massal untuk seluruh peserta di jadwal.
     * Hanya bisa dilakukan jika nilai sudah difinalisasi.
     */
    public function generateBulk(Jadwal $jadwal)
    {
        if (!$jadwal->is_nilai_final) {
            return back()->with('error', 'Sertifikat hanya bisa diterbitkan setelah nilai difinalisasi oleh instruktur.');
        }

        $pendaftaranList = PendaftaranPraktikum::where('kelas_id', $jadwal->kelas_id)
            ->where('praktikum_id', $jadwal->praktikum_id)
            ->where('status', 'diterima')
            ->get();

        $generated = 0;

        foreach ($pendaftaranList as $pendaftaran) {
            $exists = Sertifikat::where('pendaftaran_id', $pendaftaran->id)->exists();
            
            if (!$exists) {
                Sertifikat::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'kode_unik' => (string) Str::uuid(),
                    'tanggal_terbit' => now(),
                    'status' => 'aktif',
                ]);
                $generated++;
            }
        }

        if ($generated > 0) {
            return redirect()->route('admin.jadwal.print-sertifikat', $jadwal)
                ->with('success', "Berhasil menerbitkan {$generated} sertifikat baru.");
        }

        // Semua sudah ada, langsung ke halaman cetak
        return redirect()->route('admin.jadwal.print-sertifikat', $jadwal);
    }

    /**
     * Halaman cetak massal — satu sertifikat per halaman A4 Landscape.
     */
    public function printBulk(Jadwal $jadwal)
    {
        if (!$jadwal->is_nilai_final) {
            return back()->with('error', 'Nilai belum difinalisasi.');
        }

        $jadwal->load(['praktikum', 'kelas', 'periode']);

        $pendaftaranList = PendaftaranPraktikum::with(['peserta', 'praktikum', 'periode'])
            ->where('kelas_id', $jadwal->kelas_id)
            ->where('praktikum_id', $jadwal->praktikum_id)
            ->where('status', 'diterima')
            ->get();

        $sertifikats = [];

        foreach ($pendaftaranList as $p) {
            $sertifikat = Sertifikat::where('pendaftaran_id', $p->id)->first();
            if ($sertifikat) {
                $url = route('verifikasi.check', $sertifikat->kode_unik);
                $qrcode = QrCode::size(150)->generate($url);
                $sertifikats[] = [
                    'sertifikat' => $sertifikat,
                    'pendaftaran' => $p,
                    'qrcode' => $qrcode,
                ];
            }
        }

        return view('admin.sertifikat.print-bulk', compact('jadwal', 'sertifikats'));
    }

    /**
     * Cetak sertifikat individual (tetap dipertahankan untuk akses mahasiswa).
     */
    public function print($id)
    {
        $sertifikat = Sertifikat::with(['pendaftaran.peserta', 'pendaftaran.praktikum', 'pendaftaran.periode'])->findOrFail($id);
        
        $url = route('verifikasi.check', $sertifikat->kode_unik);
        $qrcode = QrCode::size(150)->generate($url);
        
        return view('admin.sertifikat.print', compact('sertifikat', 'qrcode'));
    }
}

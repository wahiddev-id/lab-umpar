<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranPraktikum;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $peserta = $user->peserta; // Will be null if not yet approved
        
        // Get pendaftaran for this user
        $pendaftaran = PendaftaranPraktikum::with(['praktikum', 'kelas', 'periode'])
            ->where('user_id', $user->id)
            ->get();

        $pendaftaranDiterima = $pendaftaran->where('status', 'diterima');

        // Get Jadwal based on accepted registrations (same praktikum & same kelas)
        $jadwal = \App\Models\Jadwal::with(['praktikum', 'kelas', 'ruangan', 'instruktur'])
            ->whereIn('praktikum_id', $pendaftaranDiterima->pluck('praktikum_id'))
            ->whereIn('kelas_id', $pendaftaranDiterima->pluck('kelas_id'))
            ->orderBy('hari', 'desc') // Simple ordering
            ->get()
            ->filter(function ($j) use ($pendaftaranDiterima) {
                // strict filter: ensure specific pair matches (praktikum A must be with kelas A that user registered for)
                return $pendaftaranDiterima->where('praktikum_id', $j->praktikum_id)
                                           ->where('kelas_id', $j->kelas_id)
                                           ->isNotEmpty();
            });

        // Statistik Kehadiran per sub lab (jadwal)
        $statistikKehadiran = $jadwal->map(function ($j) use ($user, $pendaftaranDiterima) {
            $totalSesi = $j->sesi()->count();
            
            // Hitung kehadiran user untuk jadwal ini melalui relasi absensi pada sesi
            $totalHadir = 0;
            
            // Cari pendaftaran spesifik milik user untuk jadwal praktikum dan kelas ini
            $pendaftaranUser = $pendaftaranDiterima->where('praktikum_id', $j->praktikum_id)
                                                   ->where('kelas_id', $j->kelas_id)
                                                   ->first();

            if ($totalSesi > 0 && $pendaftaranUser) {
                // Ambil semua sesi (pertemuan) untuk jadwal ini
                $sesiIds = $j->sesi()->pluck('id');
                // Hitung berapa absensi berstatus 'Hadir' milik user ini (berdasarkan pendaftaran_id) pada sesi-sesi tersebut
                $totalHadir = \App\Models\Absensi::whereIn('sesi_id', $sesiIds)
                                    ->where('pendaftaran_id', $pendaftaranUser->id)
                                    ->where('status', 'Hadir')
                                    ->count();
            }
            
            $persentase = $totalSesi > 0 ? round(($totalHadir / $totalSesi) * 100) : 0;

            return (object) [
                'nama_praktikum' => $j->mata_kuliah ?? ($j->praktikum->nama_praktikum ?? '-'),
                'total_sesi'     => $totalSesi,
                'total_hadir'    => $totalHadir,
                'persentase'     => $persentase,
            ];
        });

        // Get unique instructors from schedules
        $instrukturPraktikum = $jadwal->pluck('instruktur')->unique('id')->filter();

        $data = [
            'user' => $user,
            'peserta' => $peserta,
            'is_peserta' => $peserta !== null,
            'total_pendaftaran' => $pendaftaran->count(),
            'pendaftaran_diterima' => $pendaftaranDiterima->count(),
            'pendaftaran_terbaru' => $pendaftaran->sortByDesc('created_at')->take(5),
            'jadwal_saya' => $jadwal,
            'statistik_kehadiran' => $statistikKehadiran,
            'instruktur_praktikum' => $instrukturPraktikum,
        ];

        return view('mahasiswa.dashboard', $data);
    }


}

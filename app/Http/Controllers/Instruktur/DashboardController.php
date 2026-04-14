<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\JadwalSesi;
use App\Models\PendaftaranPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $jadwal = Jadwal::with(['praktikum', 'kelas', 'ruangan', 'periode', 'sesi'])
            ->where('instruktur_id', $user->id)
            ->get();

        $data = [
            'jadwal_aktif' => $jadwal->count(),
            'total_peserta' => PendaftaranPraktikum::whereHas('jadwal', function($q) use ($user) {
                    $q->where('instruktur_id', $user->id);
                })
                ->where('status', 'diterima')
                ->count(),
            'jadwal' => $jadwal,
            'pendaftaran_menunggu' => PendaftaranPraktikum::whereHas('jadwal', function($q) use ($user) {
                    $q->where('instruktur_id', $user->id);
                })
                ->where('status', 'menunggu')
                ->count(),
            'total_sesi' => $jadwal->sum(fn($j) => $j->sesi->count()),
        ];

        return view('instruktur.dashboard', $data);
    }
}

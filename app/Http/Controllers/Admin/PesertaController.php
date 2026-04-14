<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\PendaftaranPraktikum;
use App\Models\PeriodePendaftaran;
use App\Models\Peserta;
use App\Models\Praktikum;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        // Start querying users who have accepted practicum registrations
        $query = \App\Models\User::whereHas('pendaftaran', function($q) use ($request) {
            $q->where('status', 'diterima');
            
            // Apply filtering logic inside the whereHas so we only get users in the specific class/practicum
            if ($request->filled('kelas_id')) {
                $q->where('kelas_id', $request->kelas_id);
            }
            if ($request->filled('praktikum_id')) {
                $q->where('praktikum_id', $request->praktikum_id);
            }
        });

        // Search by name or NIM on the User table
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Eager load the accepted registrations for the modal
        $query->with(['pendaftaran' => function($q) {
            $q->where('status', 'diterima')
              ->with(['kelas', 'praktikum', 'periode', 'peserta'])
              ->orderBy('created_at', 'desc');
        }]);

        // Eager load related peserta data for legacy actions (like edit/delete if needed)
        $query->with('peserta');

        $users = $query->paginate(10)->withQueryString();
        
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $praktikumList = Praktikum::orderBy('praktikum_ke')->get();

        return view('admin.peserta.index', compact('users', 'kelasList', 'praktikumList'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        // Ambil periode yang sedang aktif
        $activePeriods = PeriodePendaftaran::where('is_aktif', true)->get();
        
        return view('admin.peserta.create', compact('kelasList', 'activePeriods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string',
            'nama' => 'required|string|max:255',
            'no_hp_wa' => 'nullable|string|max:20',
            'kelas_id' => 'nullable|exists:kelas,id',
            'periode_id' => 'required|exists:periode_pendaftaran,id',
        ], [
            'periode_id.required' => 'Periode Pendaftaran wajib dipilih.',
        ]);

        // Cek apakah user dengan NIM ini sudah ada
        $user = User::where('nim', $validated['nim'])->first();
        
        if (!$user) {
            // Jika belum ada, buatkan User account otomatis
            // Password default menggunakan NIM
            $user = User::create([
                'nim'      => $validated['nim'],
                'nama'     => $validated['nama'],
                'username' => strtolower(str_replace(' ', '', $validated['nama'])) . rand(10, 99), // fallback username
                'email'    => $validated['nim'] . '@student.umpar.ac.id', // Dummy email to satisfy DB
                'password' => Hash::make($validated['nim']),
                'role'     => 'mahasiswa',
                'no_hp_wa' => $validated['no_hp_wa'],
            ]);
        } else {
            // Update nama & no hp jika berbeda
            $user->update([
                'nama' => $validated['nama'],
                'no_hp_wa' => $validated['no_hp_wa'] ?? $user->no_hp_wa,
            ]);
        }

        // Cek apakah ada record Peserta
        $peserta = Peserta::where('nim', $validated['nim'])->first();
        
        if (!$peserta) {
            $peserta = Peserta::create([
                'user_id' => $user->id,
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'no_hp_wa' => $validated['no_hp_wa'],
                'kelas_id' => $validated['kelas_id'],
            ]);
        } else {
            // Update data peserta
            $peserta->update([
                'nama' => $validated['nama'],
                'no_hp_wa' => $validated['no_hp_wa'] ?? $peserta->no_hp_wa,
                'kelas_id' => $validated['kelas_id'] ?? $peserta->kelas_id,
            ]);
            
            // Jaga-jaga pastikan terhubung ke user id
            if (!$peserta->user_id) {
                $peserta->update(['user_id' => $user->id]);
            }
        }

        $periode = PeriodePendaftaran::find($validated['periode_id']);
        
        // Resolve praktikum id based on romawi from periode
        $mapRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V',
            6 => 'VI', 7 => 'VII', 8 => 'VIII'
        ];
        $romawi = $mapRomawi[$periode->praktikum_ke] ?? (string)$periode->praktikum_ke;
        $praktikum = Praktikum::where('praktikum_ke', $romawi)->first();
        $praktikumId = $praktikum ? $praktikum->id : null;

        // Cek apakah sudah terdaftar di periode ini
        $existing = PendaftaranPraktikum::where('user_id', $user->id)
            ->where('periode_id', $periode->id)
            ->when($praktikumId, function($q) use ($praktikumId) {
                return $q->where('praktikum_id', $praktikumId);
            })
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mahasiswa tersebut sudah terdaftar pada periode praktikum yang dipilih!');
        }

        // Daftarkan ke praktikum dengan status diterima langsung
        PendaftaranPraktikum::create([
            'user_id' => $user->id,
            'peserta_id' => $peserta->id,
            'praktikum_id' => $praktikumId,
            'kelas_id' => $validated['kelas_id'],
            'periode_id' => $periode->id,
            'tanggal_daftar' => now()->toDateString(),
            'status' => 'diterima', // Langsung diterima
        ]);

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan dan didaftarkan ke praktikum secara otomatis. Akun login mereka (NIM) sudah siap digunakan!');
    }

    public function show(Peserta $pesertum)
    {
        $pesertum->load('kelas');
        return view('admin.peserta.show', ['peserta' => $pesertum]);
    }

    public function edit(Peserta $pesertum)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('admin.peserta.edit', ['peserta' => $pesertum, 'kelasList' => $kelasList]);
    }

    public function update(Request $request, Peserta $pesertum)
    {
        $validated = $request->validate([
            'nim' => 'required|string|unique:peserta,nim,' . $pesertum->id,
            'nama' => 'required|string|max:255',
            'no_hp_wa' => 'nullable|string|max:20',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $pesertum->update($validated);

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil diperbarui');
    }

    public function destroy(Peserta $pesertum)
    {
        $pesertum->delete();

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil dihapus');
    }

    /**
     * Show Kartu Kontrol for a pendaftaran - lists all jadwal or shows specific one
     */
    public function kartuKontrol(PendaftaranPraktikum $pendaftaran, $jadwalId = null)
    {
        $pendaftaran->load(['user', 'praktikum', 'kelas', 'periode', 'peserta']);

        // Get ALL jadwal for this pendaftaran
        $jadwalList = \App\Models\Jadwal::with(['instruktur', 'ruangan', 'praktikum'])
            ->where('kelas_id', $pendaftaran->kelas_id)
            ->where('periode_id', $pendaftaran->periode_id)
            ->orderBy('mata_kuliah')
            ->get();

        // If no specific jadwal requested, show list view
        if (!$jadwalId) {
            $user = $pendaftaran->user;
            return view('admin.peserta.kartu-kontrol-list', compact('pendaftaran', 'user', 'jadwalList'));
        }

        // Show specific jadwal kartu kontrol
        $jadwal = \App\Models\Jadwal::with(['instruktur', 'ruangan'])
            ->findOrFail($jadwalId);

        // Get sesi for the jadwal
        $sesiList = collect([]);
        if ($jadwal) {
            $sesiList = \App\Models\JadwalSesi::where('jadwal_id', $jadwal->id)
                ->orderBy('pertemuan_ke')
                ->get();
        }

        $user = $pendaftaran->user;

        return view('admin.peserta.kartu-kontrol', compact('pendaftaran', 'user', 'jadwal', 'sesiList'));
    }

    /**
     * Print all Kartu Kontrol based on filter
     */
    public function printAllKartuKontrol(Request $request)
    {
        $query = PendaftaranPraktikum::with(['user', 'peserta', 'kelas', 'praktikum', 'periode'])
            ->where('status', 'diterima')
            ->latest();

        // Filter by kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter by praktikum
        if ($request->filled('praktikum_id')) {
            $query->where('praktikum_id', $request->praktikum_id);
        }

        // Search by name or NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $pendaftaranList = $query->get();

        // For each pendaftaran, get all jadwal and build kartu kontrol data
        $allKartuKontrol = collect();
        
        foreach ($pendaftaranList as $pendaftaran) {
            // Get ALL jadwal for this pendaftaran
            $jadwalList = \App\Models\Jadwal::with(['instruktur', 'ruangan', 'praktikum'])
                ->where('kelas_id', $pendaftaran->kelas_id)
                ->where('periode_id', $pendaftaran->periode_id)
                ->orderBy('mata_kuliah')
                ->get();

            foreach ($jadwalList as $jadwal) {
                // Get sesi for each jadwal
                $sesiList = \App\Models\JadwalSesi::where('jadwal_id', $jadwal->id)
                    ->orderBy('pertemuan_ke')
                    ->get();

                $allKartuKontrol->push([
                    'pendaftaran' => $pendaftaran,
                    'user' => $pendaftaran->user,
                    'jadwal' => $jadwal,
                    'sesiList' => $sesiList,
                ]);
            }
        }

        return view('admin.peserta.print-all-kartu-kontrol', compact('allKartuKontrol'));
    }

    /**
     * Export peserta data as PDF
     */
    public function exportPdf(Request $request)
    {
        $query = PendaftaranPraktikum::with(['user', 'peserta', 'kelas', 'praktikum', 'periode'])
            ->where('status', 'diterima')
            ->latest();

        // Filter by kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter by praktikum
        if ($request->filled('praktikum_id')) {
            $query->where('praktikum_id', $request->praktikum_id);
        }

        // Search by name or NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $peserta = $query->get();

        // Get filter info for PDF header
        $filterInfo = [];
        if ($request->filled('kelas_id')) {
            $kelas = Kelas::find($request->kelas_id);
            $filterInfo['kelas'] = $kelas ? $kelas->nama_kelas : '-';
        }
        if ($request->filled('praktikum_id')) {
            $praktikum = Praktikum::find($request->praktikum_id);
            $filterInfo['praktikum'] = $praktikum ? $praktikum->nama_praktikum : '-';
        }

        $pdf = \PDF::loadView('admin.peserta.pdf-peserta', compact('peserta', 'filterInfo'));
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'Data_Peserta_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function export(Request $request)
    {
        $query = PendaftaranPraktikum::with(['user', 'peserta', 'kelas', 'praktikum', 'periode'])
            ->where('status', 'diterima')
            ->latest();

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('praktikum_id')) {
            $query->where('praktikum_id', $request->praktikum_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $peserta = $query->get();
        $filename = "Data_Peserta_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($peserta) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($file, ['DATA PESERTA PRAKTIKUM']);
            fputcsv($file, ['Tanggal Export:', date('d/m/Y H:i')]);
            fputcsv($file, []);

            fputcsv($file, ['No', 'NIM', 'Nama', 'No. HP/WA', 'Kelas', 'Praktikum', 'Tanggal Daftar', 'Kartu Kontrol', 'Berkas']);

            foreach ($peserta as $index => $p) {
                fputcsv($file, [
                    $index + 1,
                    $p->nim ?? $p->user->nim ?? '-',
                    $p->nama ?? $p->user->nama ?? '-',
                    $p->no_hp_wa ?? $p->user->no_hp_wa ?? '-',
                    $p->kelas->nama_kelas ?? '-',
                    $p->praktikum->nama_praktikum ?? '-',
                    $p->tanggal_daftar ? $p->tanggal_daftar->format('d/m/Y') : '-',
                    $p->kartu_kontrol_path ? 'Sudah Upload' : 'Belum Upload',
                    $p->berkas_path ? 'Sudah Upload' : 'Belum Upload'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


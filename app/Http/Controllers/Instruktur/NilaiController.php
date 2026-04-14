<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\PendaftaranPraktikum;
use App\Models\KomponenPenilaian;
use App\Models\NilaiKomponen;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $query = Jadwal::with(['praktikum', 'kelas'])
            ->where('instruktur_id', $user->id);

        if (request('kelas_id')) {
            $query->where('kelas_id', request('kelas_id'));
        }

        if (request('praktikum_id')) {
            $query->where('praktikum_id', request('praktikum_id'));
        }

        $jadwal = $query->get();

        // Get filter options from existing jadwal
        $allJadwal = Jadwal::with(['kelas', 'praktikum'])
            ->where('instruktur_id', $user->id)
            ->get();
            
        $kelasList = $allJadwal->pluck('kelas')->unique('id')->sortBy('nama_kelas');
        $praktikumList = $allJadwal->pluck('praktikum')->unique('id')->sortBy('praktikum_ke');

        return view('instruktur.nilai.index', compact('jadwal', 'kelasList', 'praktikumList'));
    }

    public function show(Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id()) {
            abort(403);
        }

        $jadwal->load(['praktikum', 'kelas', 'komponenPenilaian']);

        $pendaftaran = PendaftaranPraktikum::with(['peserta', 'nilai', 'nilaiKomponen'])
            ->where('kelas_id', $jadwal->kelas_id)
            ->where('praktikum_id', $jadwal->praktikum_id)
            ->where('status', 'diterima')
            ->get();

        return view('instruktur.nilai.show', compact('jadwal', 'pendaftaran'));
    }

    public function komponen(Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id()) {
            abort(403);
        }

        if ($jadwal->is_nilai_final) {
            return redirect()->route('instruktur.nilai.show', $jadwal)
                ->with('error', 'Nilai sudah difinalisasi, Anda tidak dapat mengubah komponen penilaian.');
        }

        $jadwal->load(['praktikum', 'kelas', 'komponenPenilaian']);

        return view('instruktur.nilai.komponen', compact('jadwal'));
    }

    public function storeKomponen(Request $request, Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id() || $jadwal->is_nilai_final) {
            abort(403);
        }

        $validated = $request->validate([
            'komponen' => 'required|array|min:1',
            'komponen.*.nama' => 'required|string|max:255',
            'komponen.*.bobot' => 'required|numeric|min:0|max:100',
        ]);

        $totalBobot = collect($validated['komponen'])->sum('bobot');
        if ($totalBobot != 100) {
            return back()->with('error', 'Total bobot komponen harus tepat 100%. Saat ini totalnya ' . $totalBobot . '%')->withInput();
        }

        DB::transaction(function () use ($validated, $jadwal) {
            // Kita menghapus komponen yang ada lalu membuat ulang, atau update jika id ada.
            // Biar simple (namun hati-hati nilai terhapus jika komponen diganti):
            // Cara aman: Update atau Create berdasarkan nama.
            $existingIds = [];
            foreach ($validated['komponen'] as $item) {
                // If it has ID, update. Else create.
                $komponen = KomponenPenilaian::updateOrCreate(
                    [
                        'jadwal_id' => $jadwal->id,
                        'nama' => $item['nama'], // We match by name for simplicity
                    ],
                    [
                        'bobot' => $item['bobot']
                    ]
                );
                $existingIds[] = $komponen->id;
            }

            // Hapus yang tidak ada di list
            KomponenPenilaian::where('jadwal_id', $jadwal->id)
                ->whereNotIn('id', $existingIds)
                ->delete();

            // Re-calculate akhir for all students in this schedule just in case bobot changes
            $pendaftaranList = PendaftaranPraktikum::where('kelas_id', $jadwal->kelas_id)
                ->where('praktikum_id', $jadwal->praktikum_id)
                ->get();
                
            foreach ($pendaftaranList as $pendaftaran) {
                $nilaiKomps = NilaiKomponen::where('pendaftaran_id', $pendaftaran->id)
                    ->join('komponen_penilaian', 'nilai_komponen.komponen_id', '=', 'komponen_penilaian.id')
                    ->where('komponen_penilaian.jadwal_id', $jadwal->id)
                    ->get(['nilai_komponen.nilai', 'komponen_penilaian.bobot']);
                
                if ($nilaiKomps->count() > 0) {
                    $nilaiAkhir = 0;
                    foreach ($nilaiKomps as $nk) {
                        if ($nk->nilai !== null) {
                            $nilaiAkhir += ($nk->nilai * ($nk->bobot / 100));
                        }
                    }
                    Nilai::updateOrCreate(
                        [
                            'pendaftaran_id' => $pendaftaran->id,
                            'praktikum_id' => $jadwal->praktikum_id,
                        ],
                        [
                            'nilai_akhir' => $nilaiAkhir
                        ]
                    );
                }
            }
        });

        return redirect()->route('instruktur.nilai.show', $jadwal)
            ->with('success', 'Komponen penilaian berhasil disimpan.');
    }

    public function edit(Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id()) {
            abort(403);
        }

        if ($jadwal->is_nilai_final) {
            abort(403, 'Nilai sudah difinalisasi dan tidak dapat diubah lagi.');
        }

        $jadwal->load(['praktikum', 'kelas', 'komponenPenilaian']);
        
        // Wajib atur komponen penilaian terlebih dahulu
        if ($jadwal->komponenPenilaian->count() === 0) {
            return redirect()->route('instruktur.nilai.komponen', $jadwal)
                ->with('error', 'Anda harus mengatur komponen penilaian terlebih dahulu sebelum menginput nilai.');
        }

        $pendaftaran = PendaftaranPraktikum::with(['peserta', 'nilai', 'nilaiKomponen'])
            ->where('kelas_id', $jadwal->kelas_id)
            ->where('praktikum_id', $jadwal->praktikum_id)
            ->where('status', 'diterima')
            ->get();

        return view('instruktur.nilai.edit', compact('jadwal', 'pendaftaran'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id()) {
            abort(403);
        }

        if ($jadwal->is_nilai_final) {
            abort(403, 'Nilai sudah difinalisasi dan tidak dapat diubah lagi.');
        }
        
        // Wajib ada komponen penilaian
        if (!$jadwal->komponenPenilaian()->exists()) {
            return redirect()->route('instruktur.nilai.komponen', $jadwal)
                ->with('error', 'Anda harus mengatur komponen penilaian terlebih dahulu.');
        }

        $validated = $request->validate([
            'nilai' => 'required|array',
            'nilai.*.pendaftaran_id' => 'required|exists:pendaftaran_praktikum,id',
            'nilai.*.komponen' => 'array',
            'nilai.*.komponen.*' => 'nullable|numeric|min:0|max:100',
            'nilai.*.catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $jadwal) {
            $komponenList = $jadwal->komponenPenilaian->keyBy('id');
            
            foreach ($validated['nilai'] as $item) {
                $nilaiAkhir = 0;
                $hasAnyNilai = false;
                
                if (isset($item['komponen'])) {
                    foreach ($item['komponen'] as $komponenId => $nilaiInput) {
                        if ($nilaiInput !== null && $nilaiInput !== '') {
                            $hasAnyNilai = true;
                            $bobot = $komponenList[$komponenId]->bobot ?? 0;
                            $nilaiAkhir += ($nilaiInput * ($bobot / 100));
                            
                            NilaiKomponen::updateOrCreate(
                                [
                                    'komponen_id' => $komponenId,
                                    'pendaftaran_id' => $item['pendaftaran_id'],
                                ],
                                [
                                    'nilai' => $nilaiInput
                                ]
                            );
                        } else {
                            NilaiKomponen::where('komponen_id', $komponenId)
                                ->where('pendaftaran_id', $item['pendaftaran_id'])
                                ->delete();
                        }
                    }
                }
                
                if ($hasAnyNilai) {
                    Nilai::updateOrCreate(
                        [
                            'pendaftaran_id' => $item['pendaftaran_id'],
                            'praktikum_id' => $jadwal->praktikum_id,
                        ],
                        [
                            'nilai_akhir' => $nilaiAkhir,
                            'catatan' => $item['catatan'] ?? null,
                        ]
                    );
                } else {
                    Nilai::where('pendaftaran_id', $item['pendaftaran_id'])
                         ->where('praktikum_id', $jadwal->praktikum_id)
                         ->delete();
                }
            }
        });

        return redirect()->route('instruktur.nilai.show', $jadwal)
            ->with('success', 'Nilai berhasil disimpan');
    }

    public function destroyKomponen(KomponenPenilaian $komponen)
    {
        // Fitur ini dihandle by transaction di fungsi storeKomponen (delete missing), namun disediakan endpoint jika perlu via ajax
    }

    public function finalize(Request $request, Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id()) {
            abort(403);
        }

        if ($jadwal->is_nilai_final) {
            return back()->with('error', 'Nilai kelas ini sudah pernah difinalisasi.');
        }

        $jadwal->update([
            'is_nilai_final' => true
        ]);

        return redirect()->route('instruktur.nilai.show', $jadwal)
            ->with('success', 'Nilai berhasil difinalisasi dan dikunci permanen.');
    }

    public function downloadPdf(Jadwal $jadwal)
    {
        if ($jadwal->instruktur_id != Auth::id()) {
            abort(403);
        }

        $jadwal->load(['praktikum', 'kelas', 'komponenPenilaian']);
        $pendaftaran = PendaftaranPraktikum::with(['peserta', 'nilai', 'nilaiKomponen'])
            ->where('kelas_id', $jadwal->kelas_id)
            ->where('praktikum_id', $jadwal->praktikum_id)
            ->where('status', 'diterima')
            ->get();

        $pdf = Pdf::loadView('instruktur.nilai.pdf', compact('jadwal', 'pendaftaran'));
        
        $filename = 'Rekap_Nilai_' . str_replace(' ', '_', $jadwal->mata_kuliah) . '_Kelas_' . ($jadwal->kelas->nama_kelas ?? '') . '.pdf';
        
        return $pdf->download($filename);
    }
}

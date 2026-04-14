@extends('layouts.instruktur')

@section('title', 'Daftar Nilai')

@section('content')
@php
    // Mengumpulkan semua nilai_akhir yang valid (tidak null)
    $nilaiList = $pendaftaran->pluck('nilai.nilai_akhir')->filter(function ($value) {
        return !is_null($value);
    });
    
    $rataRata = $nilaiList->count() > 0 ? number_format($nilaiList->avg(), 2) : '0.00';
    $nilaiTertinggi = $nilaiList->count() > 0 ? number_format($nilaiList->max(), 2) : '0.00';
    $nilaiTerendah = $nilaiList->count() > 0 ? number_format($nilaiList->min(), 2) : '0.00';
    $sudahDinilai = $nilaiList->count();
    $totalPeserta = $pendaftaran->count();
@endphp

<div class="ins-dashboard">

    {{-- Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-clipboard-check ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-clipboard-check"></i>
                Rekapitulasi Nilai
            </h2>
            <p class="ins-header-subtitle">
                {{ $jadwal->mata_kuliah ?? '-' }} • 
                {{ $jadwal->praktikum->nama_praktikum ?? '-' }} 
                (Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }})
            </p>
        </div>
        <div class="ins-header-actions">
            <a href="{{ route('instruktur.nilai.pdf', $jadwal) }}" class="ins-btn-header-outline-white">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
            
            @if(!$jadwal->is_nilai_final)
                <a href="{{ route('instruktur.nilai.komponen', $jadwal) }}" class="ins-btn-header-white" style="color: #0f766e;">
                    <i class="fas fa-sliders-h"></i> Atur Komponen
                </a>
                
                <a href="{{ route('instruktur.nilai.edit', $jadwal) }}" class="ins-btn-header-white">
                    <i class="fas fa-edit"></i> Edit Nilai
                </a>
                
                <form action="{{ route('instruktur.nilai.finalize', $jadwal) }}" method="POST" class="d-inline" onsubmit="return confirm('Setelah difinalisasi, nilai tidak dapat diubah lagi. Apakah Anda yakin?');">
                    @csrf
                    <button type="submit" class="ins-btn-header-danger">
                        <i class="fas fa-lock"></i> Finalisasi & Kunci
                    </button>
                </form>
            @else
                <button disabled class="ins-btn-header-disabled">
                    <i class="fas fa-lock"></i> Terkunci (Final)
                </button>
            @endif
        </div>
    </div>

    {{-- Statistik Ringkasan Kelas --}}
    @if($totalPeserta > 0)
    <div class="ins-stats-container">
        <div class="ins-stat-card">
            <div class="ins-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                <i class="fas fa-calculator"></i>
            </div>
            <div class="ins-stat-info">
                <p>Rata-rata Kelas</p>
                <h4>{{ $rataRata }}</h4>
            </div>
        </div>
        <div class="ins-stat-card">
            <div class="ins-stat-icon" style="background: #dcfce7; color: #16a34a;">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div class="ins-stat-info">
                <p>Nilai Tertinggi</p>
                <h4>{{ $nilaiTertinggi }}</h4>
            </div>
        </div>
        <div class="ins-stat-card">
            <div class="ins-stat-icon" style="background: #fee2e2; color: #dc2626;">
                <i class="fas fa-arrow-down"></i>
            </div>
            <div class="ins-stat-info">
                <p>Nilai Terendah</p>
                <h4>{{ $nilaiTerendah }}</h4>
            </div>
        </div>
        <div class="ins-stat-card">
            <div class="ins-stat-icon" style="background: #f3e8ff; color: #9333ea;">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="ins-stat-info">
                <p>Status Penilaian</p>
                <h4>{{ $sudahDinilai }}/{{ $totalPeserta }}</h4>
            </div>
        </div>
    </div>
    @endif

    {{-- Tabel Nilai --}}
    <div class="ins-card">
        <div class="ins-card-header">
            <h3 class="ins-card-title">
                <i class="fas fa-list" style="color: #059669;"></i>
                Daftar Nilai ({{ $pendaftaran->count() }} Mahasiswa)
            </h3>
        </div>
        <div class="ins-card-body ins-p-0">
            @if($pendaftaran->count() > 0)
            <div class="ins-table-responsive">
                <table class="ins-table">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">NIM</th>
                            <th width="30%">Mahasiswa</th>
                            @if($jadwal->komponenPenilaian && $jadwal->komponenPenilaian->count() > 0)
                                @foreach($jadwal->komponenPenilaian as $komp)
                                    <th class="text-center" title="{{ $komp->nama }} ({{ $komp->bobot }}%)">{{ \Illuminate\Support\Str::limit($komp->nama, 10) }}</th>
                                @endforeach
                            @endif
                            <th width="12%" class="text-center">Nilai Akhir</th>
                            <th width="8%" class="text-center">Grade</th>
                            <th width="20%">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendaftaran as $index => $p)
                        <tr>
                            <td class="text-center ins-td-number">{{ $index + 1 }}</td>
                            <td class="ins-td-nim">{{ $p->peserta->nim ?? '-' }}</td>
                            <td>
                                <div class="ins-student-info">
                                    <div class="ins-student-avatar">
                                        @if(isset($p->peserta->user->avatar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->peserta->user->avatar))
                                            <img src="{{ asset('storage/' . $p->peserta->user->avatar) }}" alt="Foto">
                                        @else
                                            {{ strtoupper(substr($p->peserta->nama ?? 'P', 0, 1)) }}
                                        @endif
                                    </div>
                                    <span class="ins-student-name">{{ $p->peserta->nama ?? '-' }}</span>
                                </div>
                            </td>
                            @if($jadwal->komponenPenilaian && $jadwal->komponenPenilaian->count() > 0)
                                @foreach($jadwal->komponenPenilaian as $komp)
                                    @php
                                        $nk = $p->nilaiKomponen->where('komponen_id', $komp->id)->first();
                                    @endphp
                                    <td class="text-center" style="font-weight: 600; color: #475569;">
                                        {{ $nk && $nk->nilai !== null ? rtrim(rtrim(number_format($nk->nilai, 2), '0'), '.') : '-' }}
                                    </td>
                                @endforeach
                            @endif
                            <td class="text-center">
                                <span class="ins-nilai-value">
                                    {{ $p->nilai && $p->nilai->nilai_akhir !== null ? rtrim(rtrim(number_format($p->nilai->nilai_akhir, 2), '0'), '.') : '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($p->nilai && $p->nilai->nilai_akhir !== null)
                                    @php
                                        $nilai = $p->nilai->nilai_akhir;
                                        $grade = $nilai >= 85 ? 'A' : ($nilai >= 70 ? 'B' : ($nilai >= 55 ? 'C' : ($nilai >= 40 ? 'D' : 'E')));
                                        // Dinamis: A = Hijau, B = Biru, C = Kuning, D/E = Merah
                                        $gradeClass = $nilai >= 85 ? 'ins-grade-success' : ($nilai >= 70 ? 'ins-grade-info' : ($nilai >= 55 ? 'ins-grade-warning' : 'ins-grade-danger'));
                                    @endphp
                                    <span class="ins-grade-badge {{ $gradeClass }}">{{ $grade }}</span>
                                @else
                                    <span class="ins-grade-badge ins-grade-pending">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="ins-catatan-text">{{ $p->nilai->catatan ?? '-' }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="ins-empty-state">
                <div class="ins-empty-icon">
                    <i class="fas fa-users-slash"></i>
                </div>
                <h4>Belum Ada Peserta</h4>
                <p>Tidak ada mahasiswa yang terdaftar atau diterima (Acc) pada jadwal kelas ini.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Baris Aksi --}}
    <div class="ins-action-bar">
        <a href="{{ route('instruktur.nilai.index') }}" class="ins-btn-outline-slate">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

</div>
@endsection

@push('styles')
<style>
/* =====================================================
   INSTRUKTUR NILAI SHOW — EMERALD GREEN NAVY-TEAL
   ===================================================== */

.ins-dashboard {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1e293b;
    max-width: 1200px;
    margin: 0 auto;
}

/* -------- HEADER HALAMAN -------- */
.ins-page-header {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 20px;
    padding: 2rem 2.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
    border: 1px solid #059669;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(16, 185, 129, 0.25);
}

.ins-page-header::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

.ins-page-header::after {
    content: '';
    position: absolute;
    top: 0; right: 0; bottom: 0; left: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
    background-size: 20px 20px;
    z-index: 1;
    pointer-events: none;
}

.ins-header-watermark {
    position: absolute;
    right: 5%;
    bottom: -20%;
    font-size: 14rem;
    color: rgba(255, 255, 255, 0.08);
    transform: rotate(15deg);
    z-index: 1;
    pointer-events: none;
}

.ins-header-content {
    position: relative;
    z-index: 2;
}

.ins-header-title {
    font-size: 1.6rem;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.ins-header-title i {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.6rem;
    border-radius: 12px;
    font-size: 1.35rem;
    backdrop-filter: blur(4px);
}

.ins-header-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
    margin: 0;
    font-weight: 500;
    background: rgba(0, 0, 0, 0.15);
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    display: inline-block;
    max-width: 100%;
    white-space: nowrap;
    overflow-x: auto;
    scroll-behavior: smooth;
    -ms-overflow-style: none; /* IE/Edge */
    scrollbar-width: none; /* Firefox */
}
.ins-header-subtitle::-webkit-scrollbar {
    display: none; /* Chrome/Safari */
}

.ins-header-actions {
    display: flex;
    gap: 0.75rem;
    position: relative;
    z-index: 2;
}

.ins-btn-header-white {
    background: white;
    color: #059669;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    transition: all 0.25s;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.ins-btn-header-white:hover {
    background: #f8fafc;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.ins-btn-header-outline-white {
    background: transparent;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    transition: all 0.25s;
    border: 2px solid rgba(255, 255, 255, 0.5);
    cursor: pointer;
}

.ins-btn-header-outline-white:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: white;
}

.ins-btn-header-danger {
    background: #ef4444;
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    transition: all 0.25s;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.ins-btn-header-danger:hover {
    background: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
}

.ins-btn-header-disabled {
    background: rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.6);
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    cursor: not-allowed;
}

/* -------- STATISTIK KELAS -------- */
.ins-stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
}

.ins-stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
}

.ins-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.ins-stat-info p {
    margin: 0;
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.ins-stat-info h4 {
    margin: 0.25rem 0 0;
    font-size: 1.25rem;
    font-weight: 800;
    color: #0f172a;
}

/* -------- KARTU UTAMA -------- */
.ins-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
    overflow: hidden;
    margin-bottom: 2rem;
}

.ins-card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    background: #ffffff;
}

.ins-card-title {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.ins-p-0 {
    padding: 0 !important;
}

/* -------- TABEL -------- */
.ins-table-responsive {
    overflow-x: auto;
}

.ins-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.ins-table th, .ins-table td {
    padding: 1.15rem 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
}

.ins-table th {
    background: #f8fafc;
    font-size: 0.8rem;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
}

.ins-table tbody tr {
    transition: all 0.2s;
    background: #ffffff;
}

.ins-table tbody tr:hover {
    background: #f8fafc;
}

.ins-table tbody tr:last-child td {
    border-bottom: none;
}

.text-center {
    text-align: center !important;
}

.ins-td-number {
    font-weight: 700;
    color: #64748b;
    font-size: 0.9rem;
}

.ins-td-nim {
    font-family: monospace;
    font-size: 0.95rem;
    color: #475569;
    letter-spacing: 0.5px;
}

/* Info Mahasiswa */
.ins-student-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.ins-student-avatar {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.95rem;
    overflow: hidden;
    flex-shrink: 0;
}

.ins-student-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.ins-student-name {
    font-weight: 600;
    color: #0f172a;
    font-size: 1rem;
}

/* Nilai & Grade */
.ins-nilai-value {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
}

.ins-grade-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 800;
}

.ins-grade-success { /* A */
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
}

.ins-grade-info { /* B */
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
}

.ins-grade-warning { /* C */
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fde68a;
}

.ins-grade-danger { /* D & E */
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.ins-grade-pending {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.ins-catatan-text {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.4;
    display: block;
}

/* -------- BARIS AKSI -------- */
.ins-action-bar {
    display: flex;
    justify-content: flex-start;
    padding-top: 0.5rem;
}

.ins-btn-outline-slate {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: white;
    color: #475569;
    padding: 0.8rem 1.5rem;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s;
    border: 2px solid #e2e8f0;
    cursor: pointer;
}

.ins-btn-outline-slate:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #1e293b;
}

/* ------- KEADAAN KOSONG -------- */
.ins-empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.ins-empty-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2.5rem;
    color: #94a3b8;
}

.ins-empty-state h4 {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 0.5rem;
}

.ins-empty-state p {
    font-size: 0.9rem;
    color: #64748b;
    margin: 0 auto;
    max-width: 400px;
    line-height: 1.5;
}

/* -------- DESAIN RESPONSIF & CETAK -------- */
@media (max-width: 768px) {
    .ins-page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 1.5rem;
        border-radius: 16px;
    }

    .ins-header-title {
        font-size: 1.3rem;
    }

    .ins-header-watermark {
        font-size: 8rem;
    }

    .ins-header-actions {
        width: 100%;
        flex-direction: column;
    }

    .ins-btn-header-white, .ins-btn-header-outline-white, .ins-btn-header-danger, .ins-btn-header-disabled {
        width: 100%;
        justify-content: center;
    }

    .ins-table th, .ins-table td {
        padding: 1rem;
    }
}

/* Mengatur Mode Cetak PDF / Print */
@media print {
    body {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .ins-page-header {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 0 1rem 0 !important;
        margin-bottom: 1rem !important;
        border-bottom: 2px solid #000 !important;
        border-radius: 0 !important;
        color: black !important;
        text-align: center !important;
        align-items: center !important;
    }

    .ins-header-content {
        width: 100% !important;
    }

    .ins-header-title {
        color: black !important;
        justify-content: center !important;
    }

    .ins-header-title i, .ins-header-watermark, .ins-header-actions, .ins-action-bar, .main-sidebar, .main-header, .main-footer, .navbar, .sidebar, .content-header, .page-title, .header, .mobile-title {
        display: none !important;
    }

    .ins-header-subtitle {
        background: transparent !important;
        color: #333 !important;
        padding: 0 !important;
        font-weight: 800 !important;
    }

    .ins-dashboard {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .ins-card {
        box-shadow: none !important;
        border: none !important;
        margin-bottom: 0 !important;
    }

    .ins-card-header {
        display: none !important;
    }

    .ins-table th {
        background: #f1f5f9 !important;
        color: black !important;
    }

    .ins-table th, .ins-table td {
        border-bottom: 1px solid #cbd5e1 !important;
        padding: 0.5rem !important;
        font-size: 0.85rem !important;
    }

    .ins-table-responsive {
        overflow: visible !important;
    }

    .ins-stats-container {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        page-break-inside: avoid;
        gap: 0.5rem;
    }

    .ins-stat-card {
        padding: 0.5rem !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: none !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 0.25rem !important;
    }

    .ins-stat-icon {
        display: none !important;
    }

    .ins-stat-info p {
        font-size: 0.65rem !important;
        white-space: nowrap !important;
    }

    .ins-stat-info h4 {
        font-size: 1.1rem !important;
        margin-top: 0 !important;
    }

    .ins-grade-badge {
        border-width: 1.5px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .ins-student-avatar {
        display: none !important; /* Sembunyikan foto profil saat cetak agar rapi */
    }
}
</style>
@endpush

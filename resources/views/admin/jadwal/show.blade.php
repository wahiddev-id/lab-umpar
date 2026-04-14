@extends('layouts.admin')

@section('title', 'Detail Jadwal Praktikum')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Detail Jadwal Praktikum</h2>
                    <p class="banner-subtitle">Informasi lengkap praktikum, daftar sesi pertemuan, dan rekap nilai peserta.</p>
                </div>
                <div class="banner-action" style="display: flex; gap: 0.75rem; align-items: center;">
                    @if($jadwal->is_nilai_final)
                        <span class="btn-badge-final"><i class="fas fa-lock"></i> Nilai Terkunci</span>
                    @endif
                    <a href="{{ route('admin.jadwal.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        
        <!-- Jadwal Info Card -->
        <div class="premium-detail-card mb-4">
            <div class="detail-header">
                <div class="detail-title-wrapper">
                    <span class="course-subtitle"><i class="fas fa-book-open"></i> {{ $jadwal->mata_kuliah ?? '-' }}</span>
                    <h2 class="praktikum-title">{{ $jadwal->praktikum->nama_praktikum ?? '-' }}</h2>
                    <span class="badge-class-outline"><i class="fas fa-users"></i> {{ $jadwal->kelas->nama_kelas ?? '-' }}</span>
                </div>
                <div class="detail-actions">
                    <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn-edit-elegant">
                        <i class="fas fa-edit"></i> Edit Jadwal
                    </a>
                </div>
            </div>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="detail-info">
                        <span class="detail-label">Instruktur Utama</span>
                        <strong class="detail-value">{{ $jadwal->instruktur->nama ?? '-' }}</strong>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon"><i class="fas fa-door-open"></i></div>
                    <div class="detail-info">
                        <span class="detail-label">Ruang Laboratorium</span>
                        <strong class="detail-value">{{ $jadwal->ruangan->nama_ruangan ?? '-' }}</strong>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon"><i class="fas fa-calendar-day"></i></div>
                    <div class="detail-info">
                        <span class="detail-label">Jadwal Rutin</span>
                        <strong class="detail-value text-primary">{{ $jadwal->hari }}</strong>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon"><i class="far fa-clock"></i></div>
                    <div class="detail-info">
                        <span class="detail-label">Pukul</span>
                        <strong class="detail-value">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</strong>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon"><i class="fas fa-business-time"></i></div>
                    <div class="detail-info">
                        <span class="detail-label">Periode Akademik</span>
                        <strong class="detail-value">{{ $jadwal->periode->tahun_akademik ?? '-' }} / {{ $jadwal->periode->semester ?? '-' }}</strong>
                    </div>
                </div>

                <div class="detail-item highlight-item">
                    <div class="detail-icon"><i class="fas fa-list-ol"></i></div>
                    <div class="detail-info">
                        <span class="detail-label">Total Sesi</span>
                        <strong class="detail-value">{{ $jadwal->sesi->count() }} Pertemuan</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid-2-sections mb-4" style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Sesi List -->
            <div class="data-card section-card">
                <div class="card-header-modern">
                    <h3><i class="fas fa-calendar-check text-primary"></i> Daftar Sesi Pertemuan</h3>
                </div>
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="premium-table-slim">
                            <thead>
                                <tr>
                                    <th width="25%">Sesi</th>
                                    <th width="30%">Tanggal</th>
                                    <th width="45%">Materi Topik</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jadwal->sesi as $s)
                                    <tr class="table-row-hover">
                                        <td>
                                            <span class="badge-sesi">Pertemuan {{ $s->pertemuan_ke }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $s->tanggal->format('d M Y') }}</div>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $s->materi ?? '-' }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">
                                            <div class="empty-state-mini">
                                                <i class="fas fa-clipboard-list"></i>
                                                <p>Belum ada sesi/pertemuan dicatat.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Daftar Nilai Peserta -->
            <div class="data-card section-card">
                <div class="card-header-modern d-flex justify-content-between" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <h3><i class="fas fa-users text-primary"></i> Peserta & Nilai Akhir</h3>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span class="badge-total">{{ $peserta->count() }} Terdaftar</span>
                        @if($jadwal->is_nilai_final && $peserta->count() > 0)
                            @if($allHaveCertificates)
                                <a href="{{ route('admin.jadwal.print-sertifikat', $jadwal) }}" target="_blank" class="btn-cert-print">
                                    <i class="fas fa-print"></i> Cetak Semua Sertifikat
                                </a>
                            @else
                                <form action="{{ route('admin.jadwal.generate-sertifikat', $jadwal) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-cert-generate">
                                        <i class="fas fa-certificate"></i> Terbitkan & Cetak Sertifikat
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
                <div class="card-body-modern p-0">
                    <div class="table-responsive">
                        <table class="premium-table-slim">
                            <thead>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th width="30%">Mahasiswa</th>
                                    <th width="12%" class="text-center">Skor</th>
                                    <th width="10%" class="text-center">Grade</th>
                                    <th width="28%">Catatan</th>
                                    <th width="15%" class="text-center">Sertifikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peserta as $index => $p)
                                    <tr class="table-row-hover">
                                        <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="participant-info d-flex align-items-center gap-2" style="display:flex; align-items:center; gap:0.75rem;">
                                                <div class="avatar-mini-circle">{{ substr($p->peserta->nama ?? 'U', 0, 1) }}</div>
                                                <div>
                                                    <span class="d-block fw-bold" style="color: var(--text-main); font-size: 0.9rem;">{{ $p->peserta->nama ?? '-' }}</span>
                                                    <span class="d-block text-muted" style="font-size: 0.8rem; font-family: monospace;">{{ $p->peserta->nim ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($p->nilai && isset($p->nilai->nilai_akhir))
                                                <span class="score-badge">{{ round($p->nilai->nilai_akhir, 1) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($p->nilai && isset($p->nilai->nilai_akhir))
                                                @php
                                                    $n = $p->nilai->nilai_akhir;
                                                    $grade = 'E';
                                                    if($n >= 85) $grade = 'A';
                                                    elseif($n >= 80) $grade = 'A-';
                                                    elseif($n >= 75) $grade = 'B+';
                                                    elseif($n >= 70) $grade = 'B';
                                                    elseif($n >= 65) $grade = 'B-';
                                                    elseif($n >= 60) $grade = 'C+';
                                                    elseif($n >= 55) $grade = 'C';
                                                    elseif($n >= 45) $grade = 'D';
                                                    
                                                    $colorClass = match($grade) {
                                                        'A', 'A-' => 'grade-a',
                                                        'B+', 'B', 'B-' => 'grade-b',
                                                        'C+', 'C' => 'grade-c',
                                                        'D' => 'grade-d',
                                                        default => 'grade-e'
                                                    };
                                                @endphp
                                                <span class="grade-badge {{ $colorClass }}">{{ $grade }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-muted" style="font-size: 0.85rem; max-width: 150px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $p->nilai->catatan ?? '-' }}">
                                                {{ $p->nilai->catatan ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($p->sertifikat)
                                                <span class="badge-cert-ok" title="Kode: {{ $p->sertifikat->kode_unik }}"><i class="fas fa-check-circle"></i></span>
                                            @else
                                                <span class="badge-cert-none">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="empty-state-mini">
                                                <i class="fas fa-users-slash"></i>
                                                <p>Belum ada mahasiswa yang terdaftar di jadwal ini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM SHOW DESIGN (JADWAL - INDIGO)
       ======================================================== */
    :root {
        --primary-color: #4f46e5;
        --primary-light: #e0e7ff;
        --primary-dark: #3730a3;
        --secondary-color: #f8fafc;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --radius-lg: 1rem;
        --radius-xl: 1.5rem;
    }

    body {
        background-color: #f1f5f9;
        font-family: 'Inter', sans-serif;
    }

    .main-content-wrapper { padding: 0 0 2rem 0; }

    /* Banner Styles */
    .page-banner {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        padding: 3rem 2rem 5rem 2rem; border-radius: 0 0 2rem 2rem; position: relative;
        overflow: hidden; margin-bottom: -3rem; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }

    .banner-bg {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z" fill="%23ffffff" fill-opacity="0.05" fill-rule="evenodd"/%3E%3C/svg%3E');
    }

    .banner-title { color: white; font-size: 2rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.025em; }
    .banner-subtitle { color: var(--primary-light); font-size: 1rem; margin: 0; opacity: 0.9; }

    .btn-back {
        background: rgba(255, 255, 255, 0.2); color: white; padding: 0.75rem 1.25rem;
        border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-flex;
        align-items: center; gap: 0.5rem; backdrop-filter: blur(4px); transition: all 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-back:hover { background: white; color: var(--primary-color); transform: translateY(-2px); }

    /* Layout */
    .content-container { padding: 0 2rem; max-width: 1400px; margin: 0 auto; position: relative; z-index: 20; }
    
    .grid-2-sections { display: flex; flex-direction: column; gap: 2rem; }

    @media (max-width: 1100px) {
        .page-banner .d-flex { flex-direction: column; gap: 1.5rem; align-items: flex-start !important; }
    }

    /* Premium Detail Card */
    .premium-detail-card {
        background: white; border-radius: var(--radius-xl); padding: 2rem 2.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .detail-header {
        display: flex; justify-content: space-between; align-items: flex-start;
        padding-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); margin-bottom: 2rem;
        flex-wrap: wrap; gap: 1rem;
    }

    .course-subtitle { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--primary-color); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
    .praktikum-title { font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin: 0 0 0.75rem 0; letter-spacing: -0.01em; }
    .badge-class-outline { display: inline-flex; align-items: center; gap: 0.4rem; border: 1px solid #bae6fd; background: #f0f9ff; color: #0284c7; padding: 0.3rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; }

    .btn-edit-elegant {
        background: white; color: var(--text-main); padding: 0.6rem 1.25rem; border-radius: 50px;
        text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;
        border: 1px solid var(--border-color); box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: all 0.2s;
    }
    .btn-edit-elegant:hover { background: var(--primary-light); color: var(--primary-color); border-color: var(--primary-light); }

    .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; }

    .detail-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; border-radius: var(--radius-lg); background: #f8fafc; border: 1px solid transparent; transition: all 0.2s; }
    .detail-item:hover { background: white; border-color: var(--primary-light); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.05); transform: translateY(-2px); }
    .highlight-item { background: var(--primary-light); border-color: #c7d2fe; }
    .highlight-item .detail-icon { background: white; color: var(--primary-color); }

    .detail-icon { width: 44px; height: 44px; border-radius: 12px; background: white; color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .detail-info { display: flex; flex-direction: column; gap: 0.2rem; }
    .detail-label { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    .detail-value { font-size: 1.05rem; font-weight: 700; color: var(--text-main); }
    .text-primary { color: var(--primary-color) !important; }

    /* Section Cards & Tables */
    .data-card {
        background: white; border-radius: var(--radius-xl); overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8);
        height: 100%; display: flex; flex-direction: column;
    }
    
    .card-header-modern { padding: 1.5rem 1.5rem 1rem 1.5rem; border-bottom: 1px solid var(--border-color); background: #fdfdfd; }
    .card-header-modern h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 0; display: flex; align-items: center; gap: 0.5rem; }
    .badge-total { background: var(--primary-light); color: var(--primary-dark); padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 700; }

    .card-body-modern { padding: 0.5rem; flex: 1; }

    .premium-table-slim { width: 100%; border-collapse: separate; border-spacing: 0; }
    .premium-table-slim th { background: transparent; color: var(--text-muted); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-color); white-space: nowrap; }
    .premium-table-slim td { padding: 1rem 1.25rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: var(--text-main); font-size: 0.9rem; }
    .premium-table-slim th:first-child, .premium-table-slim td:first-child { padding-left: 1.5rem; }
    .premium-table-slim th:last-child, .premium-table-slim td:last-child { padding-right: 1.5rem; }
    .table-row-hover { transition: all 0.2s; }
    .table-row-hover:hover { background-color: #f8fafc; }

    .badge-sesi { background: #f1f5f9; color: #475569; padding: 0.3rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.8rem; border: 1px solid #e2e8f0; display: inline-block; white-space: nowrap; }
    
    .avatar-mini-circle { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color) 0%, #818cf8 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0; }

    .score-badge { background: #f8fafc; color: var(--text-main); padding: 0.3rem 0.75rem; border-radius: 8px; font-weight: 700; font-size: 0.9rem; border: 1px solid var(--border-color); display: inline-block; }
    
    .grade-badge { padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 800; font-size: 0.9rem; display: inline-block; min-width: 32px; text-align: center; }
    .grade-a { background: #dcfce7; color: #16a34a; }
    .grade-b { background: #dbeafe; color: #2563eb; }
    .grade-c { background: #fef3c7; color: #d97706; }
    .grade-d { background: #ffedd5; color: #ea580c; }
    .grade-e { background: #fee2e2; color: #dc2626; }

    .empty-state-mini { text-align: center; padding: 2rem 1rem; color: var(--text-muted); }
    .empty-state-mini i { font-size: 2.5rem; color: #cbd5e1; margin-bottom: 0.75rem; display: block; }
    .empty-state-mini p { margin: 0; font-size: 0.9rem; }

    /* Finalized Badge */
    .btn-badge-final {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: #10b981; color: white; padding: 0.6rem 1.25rem; border-radius: 50px;
        font-weight: 700; font-size: 0.9rem; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }

    /* Certificate Buttons */
    .btn-cert-generate {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;
        padding: 0.5rem 1.1rem; border-radius: 10px; font-weight: 700; font-size: 0.85rem;
        border: none; cursor: pointer; transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }
    .btn-cert-generate:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35); }

    .btn-cert-print {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: #10b981; color: white;
        padding: 0.5rem 1.1rem; border-radius: 10px; font-weight: 700; font-size: 0.85rem;
        text-decoration: none; transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }
    .btn-cert-print:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35); color: white; }

    /* Certificate Status Badges */
    .badge-cert-ok { color: #10b981; font-size: 1.1rem; }
    .badge-cert-none { color: #cbd5e1; font-size: 0.85rem; }

</style>
@endpush

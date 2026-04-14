@extends('layouts.mahasiswa')

@section('title', 'Detail Jadwal Praktikum')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('mahasiswa.jadwal.index') }}">Jadwal</a>
    <span>/</span>
    <span>Detail</span>
@endsection

@section('content')
<div class="jadwal-detail-wrapper">
    {{-- Banner Utama --}}
    <div class="page-header-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="banner-left">
                <div class="banner-icon-box">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="banner-text">
                    <h1>{{ $jadwal->mata_kuliah ?? '-' }}</h1>
                    <p>{{ $jadwal->praktikum->nama_praktikum ?? '-' }} <span class="dot-divider">•</span> Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }}</p>
                </div>
            </div>
            <div class="banner-right" style="display: flex; flex-direction: column; align-items: flex-end; gap: 1rem;">
                {{-- Tombol Kembali di Atas --}}
                <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-back-top" title="Kembali ke Daftar Jadwal">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                
                <span class="status-badge-hero">
                    <i class="fas fa-circle"></i> Praktikum Aktif
                </span>
            </div>
        </div>
    </div>

    {{-- Grid Statistik Cepat --}}
    <div class="quick-stats-grid">
        <div class="stat-card bg-blue-soft">
            <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-info">
                <span>Hari</span>
                <strong>{{ $jadwal->hari }}</strong>
            </div>
        </div>
        <div class="stat-card bg-amber-soft">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <span>Waktu</span>
                <strong>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</strong>
            </div>
        </div>
        <div class="stat-card bg-emerald-soft">
            <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="stat-info">
                <span>Ruangan</span>
                @php $namaRuangan = $jadwal->ruangan->nama_ruangan ?? '-'; @endphp
                @if(strlen($namaRuangan) > 16)
                    <marquee direction="left" scrollamount="3" style="width: 100%; border-radius: 4px;" onmouseover="this.stop()" onmouseout="this.start()">
                        <strong title="{{ $namaRuangan }}" style="overflow: visible; text-overflow: clip;">{{ $namaRuangan }}</strong>
                    </marquee>
                @else
                    <strong title="{{ $namaRuangan }}">{{ $namaRuangan }}</strong>
                @endif
            </div>
        </div>
        <div class="stat-card bg-purple-soft">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <div class="stat-info">
                <span>Instruktur</span>
                @php $namaInstruktur = $jadwal->instruktur->nama ?? '-'; @endphp
                @if(strlen($namaInstruktur) > 16)
                    <marquee direction="left" scrollamount="3" style="width: 100%; border-radius: 4px;" onmouseover="this.stop()" onmouseout="this.start()">
                        <strong title="{{ $namaInstruktur }}" style="overflow: visible; text-overflow: clip;">{{ $namaInstruktur }}</strong>
                    </marquee>
                @else
                    <strong title="{{ $namaInstruktur }}">{{ $namaInstruktur }}</strong>
                @endif
            </div>
        </div>
    </div>

    {{-- Bagian Konten --}}
    <div class="content-grid">
        {{-- Kiri: Materi & Modul --}}
        <div class="main-column">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-book-open"></i> Materi & Modul</h3>
                </div>
                <div class="section-body">
                    @if($jadwal->modul && $jadwal->modul->count() > 0)
                    <div class="modul-list">
                        @foreach($jadwal->modul as $m)
                        <div class="modul-item">
                            <div class="modul-icon-wrapper {{ $m->file_type }}">
                                @if(in_array($m->file_type, ['pdf']))
                                    <i class="fas fa-file-pdf"></i>
                                @elseif(in_array($m->file_type, ['doc', 'docx']))
                                    <i class="fas fa-file-word"></i>
                                @elseif(in_array($m->file_type, ['ppt', 'pptx']))
                                    <i class="fas fa-file-powerpoint"></i>
                                @elseif(in_array($m->file_type, ['xls', 'xlsx']))
                                    <i class="fas fa-file-excel"></i>
                                @elseif(in_array($m->file_type, ['zip', 'rar']))
                                    <i class="fas fa-file-archive"></i>
                                @else
                                    <i class="fas fa-file-alt"></i>
                                @endif
                            </div>
                            <div class="modul-details">
                                <div class="modul-text">
                                    <h4>{{ $m->judul }}</h4>
                                    <div class="modul-meta">
                                        @if($m->pertemuan_ke)
                                            <span class="badge-pertemuan">Pertemuan {{ $m->pertemuan_ke }}</span>
                                        @endif
                                        <span class="modul-size">{{ $m->formatted_file_size }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('mahasiswa.modul.download', $m) }}" class="btn-download" title="Unduh Materi">
                                    <i class="fas fa-cloud-download-alt"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <div class="empty-icon bg-blue-soft" style="width: 80px; height: 80px; font-size: 2.5rem; margin-bottom: 1.25rem;"><i class="fas fa-folder-open"></i></div>
                        <h5>Belum Ada Modul</h5>
                        <p>Instruktur belum mengunggah materi untuk praktikum ini.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kanan: Sesi & Kehadiran --}}
        <div class="side-column">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-clipboard-check"></i> Riwayat Kehadiran</h3>
                </div>
                <div class="section-body p-0">
                    @if($jadwal->sesi && $jadwal->sesi->count() > 0)
                    <div class="timeline-list">
                        @foreach($jadwal->sesi->sortBy('tanggal') as $sesi)
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <div class="marker-dot {{ isset($absensi[$sesi->id]) ? 'has-status' : '' }} {{ isset($absensi[$sesi->id]) ? 'bg-st-' . strtolower($absensi[$sesi->id]) : '' }}"></div>
                                @if(!$loop->last) <div class="marker-line"></div> @endif
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-info">
                                    <h4>Pertemuan {{ $loop->iteration }}</h4>
                                    <p>{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d F Y') }}</p>
                                </div>
                                <div class="timeline-status">
                                    @php
                                        $today = \Carbon\Carbon::now()->startOfDay();
                                        $sesiDate = \Carbon\Carbon::parse($sesi->tanggal)->startOfDay();
                                    @endphp

                                    @if(isset($absensi[$sesi->id]))
                                        @switch(ucfirst(strtolower($absensi[$sesi->id])))
                                            @case('Hadir')
                                                <span class="badge-status st-hadir"><i class="fas fa-check"></i> Hadir</span>
                                                @break
                                            @case('Izin')
                                                <span class="badge-status st-izin"><i class="fas fa-envelope-open-text"></i> Izin</span>
                                                @break
                                            @case('Sakit')
                                                <span class="badge-status st-sakit"><i class="fas fa-medkit"></i> Sakit</span>
                                                @break
                                            @case('Alpha')
                                                <span class="badge-status st-alpha"><i class="fas fa-times"></i> Alpha</span>
                                                @break
                                        @endswitch
                                    @else
                                        @if($sesiDate->gt($today))
                                            <span class="badge-status st-pending">Akan Datang</span>
                                        @elseif($sesiDate->eq($today))
                                            <span class="badge-status st-today">Hari Ini</span>
                                        @else
                                            <span class="badge-status st-alpha">Tanpa Ket.</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <div class="empty-icon bg-amber-soft" style="width: 80px; height: 80px; font-size: 2.5rem; margin-bottom: 1.25rem;"><i class="fas fa-calendar-times"></i></div>
                        <h5>Belum Ada Sesi</h5>
                        <p>Sesi pertemuan belum dijadwalkan.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bar Aksi Bawah --}}
    <div class="action-bar">
        <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Jadwal
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ==========================================================================
   SISTEM DETAIL JADWAL EDUWAVE
   ========================================================================== */

.jadwal-detail-wrapper {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    padding-bottom: 2rem;
}

/* -------- BANNER HEADER HALAMAN -------- */
.page-header-banner {
    position: relative;
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
    border-radius: 24px;
    padding: 2.5rem 3rem;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.15);
}

/* Lingkaran dekoratif besar di pojok kanan atas */
.page-header-banner::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -40px;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

/* Lingkaran dekoratif kecil di pojok kiri bawah */
.banner-bg {
    position: absolute;
    bottom: -30px;
    left: 60px;
    width: 120px;
    height: 120px;
    background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

/* Lingkaran dekoratif ketiga di tengah-kiri atas */
.banner-bg::before {
    content: '';
    position: absolute;
    top: -100px;
    left: 200px;
    width: 180px;
    height: 180px;
    background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
    border-radius: 50%;
}

.banner-content {
    position: relative;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
}

.banner-left {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.banner-icon-box {
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.25);
}

.banner-text h1 {
    font-size: 1.8rem;
    font-weight: 800;
    color: white;
    margin: 0 0 0.25rem 0;
    line-height: 1.2;
}

.banner-text p {
    font-size: 1rem;
    color: #bfdbfe;
    margin: 0;
    font-weight: 500;
}

.dot-divider {
    margin: 0 0.5rem;
    opacity: 0.5;
}

.banner-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 1.25rem;
}

.btn-back-top {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 0.5rem 1rem;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
    backdrop-filter: blur(5px);
}

.btn-back-top:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateX(-3px);
}

.status-badge-hero {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 0.6rem 1.25rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.status-badge-hero i {
    color: #6ee7b7;
    font-size: 0.75rem;
}

/* -------- GRID STATISTIK CEPAT -------- */
.quick-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
}

.stat-card {
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    color: white; /* Semua teks di dalam card jadi putih */
    box-shadow: 0 4px 15px rgba(0,0,0,0.05); /* Sedikit bayangan */
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    overflow: hidden; /* supaya ikon besar yang jadi background transparan tidak keluar kotak */
    position: relative;
    border: none;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.bg-blue-soft { background: #3b82f6; } /* Biru Terang */
.bg-amber-soft { background: #f59e0b; } /* Orange Terang */
.bg-emerald-soft { background: #10b981; } /* Hijau Terang */
.bg-purple-soft { background: #8b5cf6; } /* Ungu Terang */

/* Membuat ikon menjadi besar, transparan, dan di pojok kanan bawah seperti referensi gambar (watermark) */
.stat-icon {
    position: absolute;
    right: -10px;
    bottom: -15px;
    font-size: 5rem;
    color: white;
    opacity: 0.15; /* Transparan agar tidak mengganggu teks utama */
    transition: all 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1) rotate(-5deg);
    opacity: 0.2;
}

.stat-info {
    position: relative;
    z-index: 10;
    display: flex;
    flex-direction: column;
    min-width: 0;
    flex: 1;
}

.stat-info span {
    font-size: 0.75rem;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.9); /* Putih sedikit transparan untuk label */
    font-weight: 700;
    letter-spacing: 0.05em;
    margin-bottom: 0.25rem;
}

.stat-info strong {
    font-size: 1.15rem; /* Besarkan sedikit biar tegas */
    font-weight: 800;
    color: white; /* Putih solid untuk value */
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* -------- GRID KONTEN -------- */
.content-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 1.5rem;
    align-items: start;
}

.section-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    border: 1px solid #f1f5f9;
    overflow: hidden;
}

.section-header {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    background: #fafbfc;
}

.section-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.section-header h3 i {
    color: #3b82f6;
    background: #eff6ff;
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 0.9rem;
}

.section-body {
    padding: 1.5rem;
}

.section-body.p-0 {
    padding: 0;
}

/* -------- DAFTAR MATERI & MODUL -------- */
.modul-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.modul-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    transition: all 0.2s;
}

.modul-item:hover {
    background: white;
    border-color: #bfdbfe;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.08);
    transform: translateX(4px);
}

.modul-icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

/* Warna Ikon Berdasarkan Tipe File */
.modul-icon-wrapper.pdf { background: #fef2f2; color: #ef4444; }
.modul-icon-wrapper.doc, .modul-icon-wrapper.docx { background: #eff6ff; color: #2563eb; }
.modul-icon-wrapper.ppt, .modul-icon-wrapper.pptx { background: #fff7ed; color: #ea580c; }
.modul-icon-wrapper.xls, .modul-icon-wrapper.xlsx { background: #f0fdf4; color: #16a34a; }
.modul-icon-wrapper.zip, .modul-icon-wrapper.rar { background: #faf5ff; color: #9333ea; }
.modul-icon-wrapper:not(.pdf):not(.doc):not(.docx):not(.ppt):not(.pptx):not(.xls):not(.xlsx):not(.zip):not(.rar) { background: #f1f5f9; color: #64748b; }

.modul-details {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-width: 0;
}

.modul-text {
    flex: 1;
    min-width: 0;
}

.modul-text h4 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.modul-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.badge-pertemuan {
    background: #e0f2fe;
    color: #0369a1;
    padding: 0.2rem 0.6rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 700;
}

.modul-size {
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 500;
}

.btn-download {
    width: 40px;
    height: 40px;
    background: white;
    color: #3b82f6;
    border: 1px solid #bfdbfe;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    transition: all 0.2s;
    text-decoration: none;
    box-shadow: 0 2px 5px rgba(37,99,235,0.05);
}

.btn-download:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(37,99,235,0.2);
}

/* -------- RIWAYAT KEHADIRAN (GARIS WAKTU) -------- */
.timeline-list {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
}

.timeline-item {
    display: flex;
    gap: 1.25rem;
}

.timeline-marker {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 16px;
    flex-shrink: 0;
}

.marker-dot {
    width: 16px;
    height: 16px;
    background: #cbd5e1;
    border: 3px solid white;
    border-radius: 50%;
    box-shadow: 0 0 0 2px #e2e8f0;
    margin-top: 4px;
}

/* Tanda status pada dot timeline */
.marker-dot.bg-st-hadir { background: #10b981; box-shadow: 0 0 0 2px #a7f3d0; }
.marker-dot.bg-st-izin { background: #f59e0b; box-shadow: 0 0 0 2px #fde68a; }
.marker-dot.bg-st-sakit { background: #3b82f6; box-shadow: 0 0 0 2px #bfdbfe; }
.marker-dot.bg-st-alpha { background: #ef4444; box-shadow: 0 0 0 2px #fecaca; }

.marker-line {
    flex: 1;
    width: 2px;
    background: #e2e8f0;
    margin-top: 4px;
    margin-bottom: -4px;
}

.timeline-content {
    flex: 1;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding-bottom: 2rem;
    gap: 1rem;
}

.timeline-item:last-child .timeline-content {
    padding-bottom: 0;
}

.timeline-info h4 {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.2rem;
}

.timeline-info p {
    font-size: 0.85rem;
    color: #64748b;
    margin: 0;
}

.badge-status {
    padding: 0.35rem 0.75rem;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

/* Varian warna status kehadiran */
.st-hadir { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
.st-izin { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
.st-sakit { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
.st-alpha { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
.st-pending { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }
.st-today { background: #faf5ff; color: #9333ea; border: 1px solid #e9d5ff; }

/* -------- KEADAAN KOSONG -------- */
.empty-state {
    text-align: center;
    padding: 4rem 1.5rem; /* padding lebih besar karena icon dibesarkan */
}

.empty-icon {
    width: 64px;
    height: 64px;
    background: #f1f5f9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #94a3b8;
    margin: 0 auto 1rem;
    position: relative;
    z-index: 1;
}

.empty-icon.bg-blue-soft {
    background: #eff6ff; /* khusus empty icon dibuat terang/pastel, bukan solid jreng */
    color: #3b82f6;
}

.empty-icon.bg-amber-soft {
    background: #fffbeb;
    color: #f59e0b;
}

/* Biar empty icon terlihat lebih menyatu/lembut */
.empty-icon::after {
    content: '';
    position: absolute;
    inset: -10px;
    border-radius: 50%;
    z-index: -1;
    opacity: 0.5;
}

.empty-icon.bg-blue-soft::after { background: #eff6ff; }
.empty-icon.bg-amber-soft::after { background: #fffbeb; }

.empty-state h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.4rem;
}

.empty-state p {
    font-size: 0.9rem;
    color: #64748b;
    margin: 0;
}

/* -------- BAR AKSI BAWAH -------- */
.action-bar {
    display: flex;
    justify-content: flex-start;
    margin-top: 0.5rem;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: white;
    color: #475569;
    padding: 0.85rem 1.5rem;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    transition: all 0.2s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
}

.btn-back:hover {
    background: #f8fafc;
    color: #0f172a;
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* -------- DESAIN RESPONSIF -------- */
@media (max-width: 1024px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .page-header-banner {
        padding: 2rem;
    }
    
    .banner-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.5rem;
    }
    
    .quick-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .quick-stats-grid {
        grid-template-columns: 1fr;
    }
    
    .modul-details {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .btn-download {
        align-self: flex-start;
        width: 100%;
        border-radius: 8px;
    }
    
    .timeline-content {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>
@endpush

@extends('layouts.mahasiswa')

@section('title', 'Pendaftaran Praktikum')

@section('breadcrumb')
    <span>/</span>
    <span>Pendaftaran</span>
@endsection

@section('content')
<div class="eduwave-pendaftaran">
    
    {{-- ====== HEADER BANNER ====== --}}
    <div class="page-header-banner">
        <div class="banner-content">
            <div class="banner-badge">
                <i class="fas fa-file-alt"></i> Pendaftaran
            </div>
            <h1>Kelola Pendaftaran Praktikum</h1>
            <p>Pantau status, jadwal, dan riwayat pendaftaran praktikum Anda dengan mudah dan cepat.</p>
        </div>
        <div class="banner-action">
            <a href="{{ route('mahasiswa.pendaftaran.create') }}" class="btn-primary-glow">
                <i class="fas fa-plus-circle"></i> Daftar Baru
            </a>
        </div>
    </div>

    {{-- ====== KARTU STATISTIK ====== --}}
    <div class="stat-pills mb-4">
        <div class="stat-pill pill-blue">
            <div class="pill-content">
                <span class="pill-val">{{ $pendaftaran->total() }}</span>
                <span class="pill-label">Total Pendaftaran</span>
            </div>
            <i class="fas fa-file-signature watermark-icon"></i>
        </div>
        <div class="stat-pill pill-green">
            <div class="pill-content">
                <span class="pill-val">{{ $pendaftaran->where('status', 'diterima')->count() }}</span>
                <span class="pill-label">Diterima</span>
            </div>
            <i class="fas fa-check-circle watermark-icon"></i>
        </div>
        <div class="stat-pill pill-amber">
            <div class="pill-content">
                <span class="pill-val">{{ $pendaftaran->where('status', 'pending')->count() }}</span>
                <span class="pill-label">Pending</span>
            </div>
            <i class="fas fa-clock watermark-icon"></i>
        </div>
        <div class="stat-pill pill-red">
            <div class="pill-content">
                <span class="pill-val">{{ $pendaftaran->where('status', 'ditolak')->count() }}</span>
                <span class="pill-label">Ditolak</span>
            </div>
            <i class="fas fa-times-circle watermark-icon"></i>
        </div>
    </div>

    {{-- ====== DAFTAR PENDAFTARAN ====== --}}
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-list"></i> Daftar Pendaftaran</h3>
        </div>

        <div class="learning-list">
            @if($pendaftaran->count() > 0)
                @foreach($pendaftaran as $p)
                <div class="learning-item">
                    @php
                        $badges = [
                            'diterima' => ['bg' => '#ecfdf5', 'color' => '#059669', 'icon' => 'check-circle', 'text' => 'Diterima'],
                            'pending'  => ['bg' => '#fffbeb', 'color' => '#d97706', 'icon' => 'clock', 'text' => 'Pending'],
                            'ditolak'  => ['bg' => '#fef2f2', 'color' => '#ef4444', 'icon' => 'times-circle', 'text' => 'Ditolak'],
                        ];
                        $b = $badges[$p->status] ?? ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => 'info-circle', 'text' => ucfirst($p->status)];
                        
                        $iconColors = [
                            0 => ['bg' => '#eff6ff', 'color' => '#2563eb'],
                            1 => ['bg' => '#ecfdf5', 'color' => '#059669'],
                            2 => ['bg' => '#fef3c7', 'color' => '#d97706'],
                            3 => ['bg' => '#fce7f3', 'color' => '#db2777'],
                            4 => ['bg' => '#f3e8ff', 'color' => '#9333ea'],
                        ];
                        $ic = $iconColors[$loop->index % 5];
                    @endphp

                    <div class="learning-icon" style="background: {{ $ic['bg'] }}; color: {{ $ic['color'] }};">
                        <i class="fas fa-book-open"></i>
                    </div>
                    
                    <div class="learning-info">
                        <h4>{{ $p->praktikum->nama_praktikum ?? '-' }}</h4>
                        <p>{{ $p->kelas->nama_kelas ?? '-' }} • TA {{ $p->periode->tahun_akademik ?? '-' }} (Sem. {{ ucfirst($p->periode->semester ?? '') }})</p>
                        <div class="learning-meta">
                            <span class="meta-tag"><i class="fas fa-calendar-alt"></i> {{ $p->created_at->format('d M Y') }}</span>
                            <span class="status-badge" style="background: {{ $b['bg'] }}; color: {{ $b['color'] }};">
                                <i class="fas fa-{{ $b['icon'] }}"></i> {{ $b['text'] }}
                            </span>
                        </div>
                    </div>

                    <div class="learning-action">
                        <a href="{{ route('mahasiswa.pendaftaran.show', $p) }}" class="btn-detail">
                            <i class="fas fa-arrow-right"></i> Detail
                        </a>
                    </div>
                </div>
                @endforeach
                
                <div class="pagination-container">
                    {{ $pendaftaran->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-illustration">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h4>Belum Ada Pendaftaran</h4>
                    <p>Anda belum mendaftar praktikum apapun. Yuk daftar sekarang!</p>
                    <a href="{{ route('mahasiswa.pendaftaran.create') }}" class="btn-primary-glow" style="display: inline-flex; margin-top: 1rem;">
                        <i class="fas fa-plus"></i> Daftar Praktikum
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ===================================
   EDUWAVE-STYLE PENDAFTARAN
   =================================== */
.eduwave-pendaftaran {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1e293b;
    max-width: 1200px;
    margin: 0 auto;
}

/* -------- BANNER HEADER HALAMAN -------- */
.page-header-banner {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 24px;
    padding: 2.5rem 3rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
    border: 1px solid #2563eb;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.15);
}

.page-header-banner::before {
    content: '';
    position: absolute;
    top: -100px;
    right: -50px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.banner-content {
    position: relative;
    z-index: 2;
    color: white;
    max-width: 65%;
}

.banner-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    padding: 0.4rem 1.2rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 1.25rem;
    backdrop-filter: blur(4px);
}

.banner-content h1 {
    font-size: 2.2rem;
    font-weight: 800;
    margin: 0 0 0.5rem;
    line-height: 1.3;
}

.banner-content p {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
    line-height: 1.5;
}

.banner-action {
    position: relative;
    z-index: 2;
}

.btn-primary-glow {
    background: white;
    color: #2563eb;
    padding: 0.8rem 1.75rem;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    border: 1px solid transparent;
}

.btn-primary-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
    color: #1d4ed8;
}

/* -------- KARTU STATISTIK -------- */
.mb-4 { margin-bottom: 1.5rem; }

.stat-pills {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
}

.stat-pill {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 1.25rem 1.75rem;
    border-radius: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    overflow: hidden;
    min-height: 100px;
}

.stat-pill:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.pill-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
}

.watermark-icon {
    position: absolute;
    right: -10px;
    bottom: -15px;
    font-size: 5.5rem;
    color: white;
    opacity: 0.15;
    z-index: 1;
    transform: rotate(-10deg);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.stat-pill:hover .watermark-icon {
    transform: scale(1.1) rotate(-5deg);
    opacity: 0.2;
}

.pill-val { font-weight: 800; font-size: 2.2rem; line-height: 1; margin-bottom: 0.15rem; display: block; color: #ffffff; }
.pill-label { color: rgba(255, 255, 255, 0.9); font-weight: 600; font-size: 0.85rem; display: block; text-transform: uppercase; letter-spacing: 0.03em;}

.pill-blue { background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%); }
.pill-green { background: linear-gradient(135deg, #047857 0%, #10b981 100%); }
.pill-amber { background: linear-gradient(135deg, #d97706 0%, #fbbf24 100%); }
.pill-red { background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%); }

/* -------- BAGIAN KARTU DAFTAR -------- */
.section-card {
    background: white;
    border-radius: 24px;
    padding: 1.75rem 2rem;
    border: 1px solid #f8fafc;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.25rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f5f9;
}

.section-header h3 {
    font-size: 1.3rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.section-header h3 i {
    color: #3b82f6;
}

/* -------- DAFTAR ITEM PENDAFTARAN -------- */
.learning-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.learning-item {
    padding: 1.25rem 0;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    transition: all 0.2s;
}

.learning-item:last-child { border-bottom: none; }

.learning-item:hover {
    background: #f8fafc; /* Efek hover background yang halus */
    margin: 0 -2rem;
    padding-left: 2rem;
    padding-right: 2rem;
    border-radius: 12px;
}

.learning-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    flex-shrink: 0;
}

.learning-info {
    flex: 1;
    min-width: 0;
}

.learning-info h4 {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 0.3rem;
    color: #0f172a;
}

.learning-info p {
    font-size: 0.88rem;
    color: #64748b;
    margin: 0 0 0.6rem;
    font-weight: 500;
}

.learning-meta {
    display: flex;
    gap: 0.85rem;
    align-items: center;
    flex-wrap: wrap;
}

.meta-tag {
    font-size: 0.78rem;
    color: #64748b;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: #f1f5f9;
    padding: 0.3rem 0.7rem;
    border-radius: 8px;
}

.status-badge {
    font-size: 0.78rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.3rem 0.7rem;
    border-radius: 8px;
}

.btn-detail {
    background: #eff6ff;
    color: #2563eb; /* Biru Utama (Sama dengan pill-blue text) */
    border: 1px solid #bfdbfe;
    padding: 0.6rem 1.1rem;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 800; /* Ditebalkan sedikit agar menonjol */
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s;
}

.btn-detail:hover {
    background: #dbeafe; /* Biru lebih gelap saat dihover */
    border-color: #93c5fd;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.1);
}

/* -------- KEADAAN KOSONG (EMPTY STATE) -------- */
.empty-state {
    text-align: center;
    padding: 4rem 1rem;
}

.empty-illustration {
    width: 90px;
    height: 90px;
    margin: 0 auto 1.5rem;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.8rem;
    color: #3b82f6;
}

.empty-state h4 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #64748b;
    font-size: 1rem;
    margin-bottom: 0;
    font-weight: 500;
}

.empty-state .btn-primary-glow {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
}

.empty-state .btn-primary-glow:hover {
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.25);
    color: white;
}

/* -------- PAGINASI -------- */
.pagination-container {
    margin-top: 2rem;
    display: flex;
    justify-content: center;
}

.pagination-container nav {
    background: white;
}

/* -------- DESAIN RESPONSIF -------- */
@media (max-width: 992px) {
    .stat-pills { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .page-header-banner {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.75rem;
        padding: 2rem;
    }
    .banner-content { max-width: 100%; }

    .learning-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.25rem;
        padding: 1.5rem 0;
    }
    
    .learning-action { width: 100%; }
    .btn-detail { width: 100%; justify-content: center; }
}

@media (max-width: 480px) {
    .stat-pills { grid-template-columns: 1fr; }
    .page-header-banner { padding: 1.5rem; }
}
</style>
@endpush


@extends('layouts.mahasiswa')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="eduwave-pendaftaran-show">
    
    {{-- ====== HEADER BANNER ====== --}}
    <div class="page-header-banner">
        <div class="banner-content">
            <div class="banner-badge">
                <i class="fas fa-file-invoice"></i> Detail Lengkap
            </div>
            <h1>Informasi Pendaftaran Praktikum</h1>
            <p>Lihat status, detail informasi, dan riwayat perjalanan pendaftaran Anda.</p>
        </div>
        <div class="banner-action">
            <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="btn-primary-glow" style="background: rgba(255,255,255,0.2); color: white; backdrop-filter: blur(10px); box-shadow: none;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="detail-container">
        {{-- ====== STATUS CARD (SOFT ALERT) ====== --}}
        <div class="status-card status-{{ $pendaftaran->status }}">
            <div class="status-icon">
                @switch($pendaftaran->status)
                    @case('pending')
                        <i class="fas fa-hourglass-half"></i>
                        @break
                    @case('diterima')
                        <i class="fas fa-check-circle"></i>
                        @break
                    @case('ditolak')
                        <i class="fas fa-times-circle"></i>
                        @break
                @endswitch
            </div>
            <div class="status-content">
                <span class="status-label">Status Saat Ini</span>
                <span class="status-value">
                    @switch($pendaftaran->status)
                        @case('pending')
                            Menunggu Verifikasi
                            @break
                        @case('diterima')
                            Pendaftaran Diterima
                            @break
                        @case('ditolak')
                            Pendaftaran Ditolak
                            @break
                    @endswitch
                </span>
            </div>
            {{-- Watermark Icon --}}
            <i class="fas fa-{{ $pendaftaran->status === 'diterima' ? 'check-double' : ($pendaftaran->status === 'ditolak' ? 'ban' : 'clock') }} watermark-icon"></i>
        </div>

        {{-- ====== INFORMASI PRAKTIKUM CARD ====== --}}
        <div class="detail-card">
            <div class="card-header">
                <h3><i class="fas fa-book-open"></i> Informasi Praktikum</h3>
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label"><i class="fas fa-book"></i> Mata Kuliah Praktikum</span>
                        <span class="detail-value">{{ $pendaftaran->praktikum->nama_praktikum ?? 'Belum Ditentukan' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label"><i class="fas fa-building"></i> Pilihan Kelas</span>
                        <span class="detail-value">{{ $pendaftaran->kelas->nama_kelas ?? '-' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label"><i class="fas fa-calendar-alt"></i> Periode Akademik</span>
                        <span class="detail-value">
                            @if($pendaftaran->periode)
                                TA {{ $pendaftaran->periode->tahun_akademik }} ({{ ucfirst($pendaftaran->periode->semester) }})
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label"><i class="fas fa-clock"></i> Tanggal Pengajuan</span>
                        <span class="detail-value">{{ $pendaftaran->created_at->format('d F Y, H:i') }} WIB</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ====== RIWAYAT STATUS (TIMELINE) ====== --}}
        <div class="detail-card">
            <div class="card-header">
                <h3><i class="fas fa-route"></i> Riwayat Perjalanan</h3>
            </div>
            <div class="card-body">
                <div class="timeline">
                    {{-- Tahap 1: Pendaftaran Masuk --}}
                    <div class="timeline-item past-completed">
                        <div class="timeline-connector past-connector"></div>
                        <div class="timeline-marker">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <span class="timeline-title">Pendaftaran Terkirim</span>
                            <span class="timeline-date">{{ $pendaftaran->created_at->format('d M Y, H:i') }}</span>
                            <p class="timeline-desc">Berkas pendaftaran Anda telah berhasil diunggah dan diterima oleh sistem.</p>
                        </div>
                    </div>

                    {{-- Tahap 2: Verifikasi --}}
                    <div class="timeline-item {{ $pendaftaran->status === 'pending' ? 'current-pending' : 'past-completed' }}">
                        @if($pendaftaran->status !== 'pending')
                            <div class="timeline-connector past-connector"></div>
                        @else
                            <div class="timeline-connector future-connector"></div>
                        @endif
                        <div class="timeline-marker">
                            <i class="fas {{ $pendaftaran->status === 'pending' ? 'fa-spinner fa-spin' : 'fa-check' }}"></i>
                        </div>
                        <div class="timeline-content">
                            <span class="timeline-title">Proses Verifikasi Admin</span>
                            <span class="timeline-date">
                                @if($pendaftaran->status !== 'pending')
                                    Diselesaikan: {{ $pendaftaran->updated_at->format('d M Y') }}
                                @else
                                    Sedang Menunggu Pengecekan
                                @endif
                            </span>
                            @if($pendaftaran->status === 'pending')
                            <p class="timeline-desc">Admin sedang memeriksa kelengkapan berkas KRS dan Bukti Pembayaran Anda.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Tahap 3: Keputusan Akhir --}}
                    @if($pendaftaran->status === 'diterima')
                        <div class="timeline-item past-completed success">
                            <div class="timeline-marker">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-title">Pendaftaran Disetujui!</span>
                                <span class="timeline-date">{{ $pendaftaran->updated_at->format('d M Y, H:i') }}</span>
                                <p class="timeline-desc">Selamat, Anda kini resmi terdaftar pada praktikum ini.</p>
                            </div>
                        </div>
                    @elseif($pendaftaran->status === 'ditolak')
                        <div class="timeline-item past-completed danger">
                            <div class="timeline-marker">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-title">Pendaftaran Ditolak</span>
                                <span class="timeline-date">{{ $pendaftaran->updated_at->format('d M Y, H:i') }}</span>
                                <p class="timeline-desc">Maaf, berkas tidak memenuhi syarat. Silakan mendaftar ulang bila periode masih aktif.</p>
                            </div>
                        </div>
                    @else
                        {{-- Future Placeholder for Tahap 3 --}}
                        <div class="timeline-item future-step">
                            <div class="timeline-marker">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-title">Keputusan Akhir</span>
                                <span class="timeline-date">Menunggu...</span>
                                <p class="timeline-desc">Hasil akhir verifikasi pendaftaran praktikum Anda.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            {{-- Tombol Tindakan Tambahan Diterima --}}
            @if($pendaftaran->status === 'diterima')
            <div class="card-footer" style="justify-content: center;">
                 <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-submit">
                    <i class="fas fa-calendar-check"></i> Lihat Jadwal Praktikum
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
   EDUWAVE-STYLE PENDAFTARAN SHOW
   =================================== */
.eduwave-pendaftaran-show {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1e293b;
    max-width: 1000px;
    margin: 0 auto;
}

.detail-container {
    max-width: 800px;
    margin: 0 auto;
}

/* -------- PAGE HEADER BANNER -------- */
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

.banner-content { position: relative; z-index: 2; color: white; max-width: 70%; }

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

.banner-content h1 { font-size: 2.2rem; font-weight: 800; margin: 0 0 0.5rem; line-height: 1.3; }
.banner-content p { font-size: 1rem; opacity: 0.9; margin: 0; line-height: 1.5; }
.banner-action { position: relative; z-index: 2; }

.btn-primary-glow {
    background: white; color: #2563eb; padding: 0.8rem 1.75rem; border-radius: 14px;
    font-weight: 700; font-size: 1rem; display: inline-flex; align-items: center; gap: 0.6rem;
    text-decoration: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2); border: 1px solid transparent;
}
.btn-primary-glow:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3); color: #1e293b; }

/* -------- STATUS CARD SOFT ALERTS -------- */
.status-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 1.5rem 2rem;
    border-radius: 24px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    margin-bottom: 2rem;
    overflow: hidden;
    gap: 1.25rem;
}

.status-card:hover { transform: translateY(-2px); }

/* Varian Pending */
.status-pending {
    background: #fef9c3; border: 1px solid #fde047; box-shadow: 0 4px 15px rgba(250, 204, 21, 0.08);
}
.status-pending .status-icon { background: white; color: #eab308; box-shadow: 0 4px 10px rgba(234, 179, 8, 0.1); }
.status-pending .status-label { color: #a16207; }
.status-pending .status-value { color: #854d0e; }
.status-pending .watermark-icon { color: #fef08a; opacity: 0.7; }

/* Varian Diterima */
.status-diterima {
    background: #d1fae5; border: 1px solid #10b981; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.08);
}
.status-diterima .status-icon { background: white; color: #059669; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.1); }
.status-diterima .status-label { color: #065f46; }
.status-diterima .status-value { color: #047857; }
.status-diterima .watermark-icon { color: #6ee7b7; opacity: 0.5; }

/* Varian Ditolak */
.status-ditolak {
    background: #fee2e2; border: 1px solid #ef4444; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.08);
}
.status-ditolak .status-icon { background: white; color: #dc2626; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.1); }
.status-ditolak .status-label { color: #991b1b; }
.status-ditolak .status-value { color: #7f1d1d; }
.status-ditolak .watermark-icon { color: #fecaca; opacity: 0.6; }

/* Bagian Dalam Status */
.status-icon {
    width: 65px; height: 65px; border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; flex-shrink: 0; z-index: 2;
}
.status-content { z-index: 2; position: relative; }
.status-label { display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 800; margin-bottom: 0.25rem; }
.status-value { font-size: 1.5rem; font-weight: 800; line-height: 1.2; }
.watermark-icon {
    position: absolute; right: -5px; bottom: -25px;
    font-size: 9rem; z-index: 1; transform: rotate(-10deg);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.status-card:hover .watermark-icon { transform: scale(1.1) rotate(-5deg); opacity: 0.8; }

/* -------- DETAIL CARDS -------- */
.detail-card {
    background: white; border-radius: 24px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #f8fafc; overflow: hidden;
    margin-bottom: 2rem;
}

.card-header {
    background: white; padding: 1.5rem 2rem;
    border-bottom: 1px solid #f1f5f9;
}

.card-header h3 {
    font-size: 1.25rem; font-weight: 800; color: #0f172a;
    display: flex; align-items: center; gap: 0.75rem; margin: 0;
}
.card-header h3 i { color: #3b82f6; }

.card-body { padding: 2rem; }

/* -------- DETAIL GRID -------- */
.detail-grid {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem 2rem;
}

.detail-item {
    display: flex; flex-direction: column; gap: 0.4rem;
    background: #f8fafc; padding: 1rem 1.25rem; border-radius: 14px; border: 1px dashed #e2e8f0;
}

.detail-label { 
    font-size: 0.85rem; color: #64748b; font-weight: 700; 
    text-transform: uppercase; letter-spacing: 0.03em;
    display: flex; align-items: center; gap: 0.4rem;
}
.detail-label i { color: #94a3b8; font-size: 0.9rem; } /* Abu-abu lebih redup untuk ikon */
.detail-value { font-size: 1.05rem; color: #0f172a; font-weight: 800; }

/* -------- MODERN TIMELINE -------- */
.timeline { position: relative; padding-left: 2.5rem; }

/* Garis dasar dihapus dari ::before, kita pakai konektor per item */
.timeline-item { position: relative; padding-bottom: 2rem; }
.timeline-item:last-child { padding-bottom: 0; }

.timeline-connector {
    position: absolute; left: -11px; top: 32px; bottom: 0px; width: 3px; border-radius: 3px;
}

.timeline-connector.past-connector { background: #10b981; } /* Hijau solid untuk yg udh lewat */
.timeline-connector.future-connector { background: #e2e8f0; } /* Abu solid untuk yg belum */

.timeline-marker {
    position: absolute; left: -2.5rem; width: 32px; height: 32px;
    border-radius: 50%; background: white; border: 3px solid #e2e8f0;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; color: #94a3b8; z-index: 2; transition: all 0.3s;
}

/* Timeline State: Past/Completed (Hijau) */
.timeline-item.past-completed .timeline-marker {
    background: #10b981; border-color: #d1fae5; color: white; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
}

/* Timeline State: Current Pending (Kuning/Oranye selaras dgn status bar) */
.timeline-item.current-pending .timeline-marker {
    background: white; border-color: #f59e0b; color: #f59e0b; box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
}
.timeline-item.current-pending .timeline-title { color: #d97706; }

/* Timeline State: Future Step (Abu-abu mati) */
.timeline-item.future-step .timeline-marker {
    background: #f8fafc; border-color: #e2e8f0; color: #cbd5e1;
}
.timeline-item.future-step .timeline-title { color: #94a3b8; }
.timeline-item.future-step .timeline-desc { color: #cbd5e1; }

/* Khusus penutup Ditolak */
.timeline-item.past-completed.danger .timeline-marker {
    background: #ef4444; border-color: #fecaca; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
}

.timeline-content { display: flex; flex-direction: column; padding-top: 0.2rem; }

.timeline-title { font-size: 1.05rem; font-weight: 800; color: #0f172a; margin-bottom: 0.2rem; }
.timeline-date { font-size: 0.85rem; color: #64748b; font-weight: 600; margin-bottom: 0.4rem; }
.timeline-desc { font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5; font-weight: 500; }


/* -------- BUTTONS -------- */
.card-footer {
    padding: 1.5rem 2rem; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex;
}

.btn-submit {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none;
    padding: 0.8rem 2rem; border-radius: 12px; font-weight: 800; font-size: 0.95rem;
    display: inline-flex; align-items: center; gap: 0.6rem; text-decoration: none;
    transition: all 0.2s; box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3); color: white; }

/* -------- RESPONSIVE -------- */
@media (max-width: 768px) {
    .page-header-banner { flex-direction: column; align-items: flex-start; gap: 1.5rem; padding: 2rem; }
    .banner-content { max-width: 100%; }
    .detail-grid { grid-template-columns: 1fr; }
    .status-card { flex-direction: column; text-align: center; }
}
</style>
@endpush

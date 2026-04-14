@extends('layouts.admin')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Detail Registrasi Mahasiswa</h2>
                    <p class="banner-subtitle">Tinjau profil peserta, cek kelengkapan berkas, dan perbarui status pendaftaran.</p>
                </div>
                <div class="banner-actions" style="display: flex; gap: 0.75rem; align-items: center;">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn-custom btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        
        <!-- Status Management Card -->
        <div class="status-manage-card mb-4" style="margin-bottom: 2rem;">
            <div class="status-info">
                <div class="icon-wrapper">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div>
                    <span class="status-label">Status Saat Ini</span>
                    <div class="mt-1">
                        @switch($pendaftaran->status)
                            @case('pending')
                                <span class="badge-status-large pending"><i class="fas fa-clock"></i> Menunggu Verifikasi (Pending)</span>
                                @break
                            @case('diterima')
                                <span class="badge-status-large success"><i class="fas fa-check-circle"></i> Berhasil Diterima</span>
                                @break
                            @case('ditolak')
                                <span class="badge-status-large danger"><i class="fas fa-times-circle"></i> Pendaftaran Ditolak</span>
                                @break
                        @endswitch
                    </div>
                </div>
            </div>

            <div class="status-action-form">
                <form action="{{ route('admin.pendaftaran.status', $pendaftaran->id) }}" method="POST" class="modern-status-form">
                    @csrf
                    @method('PATCH')
                    <div class="select-wrapper-status">
                        <select name="status" class="form-control-custom-status" onchange="this.form.submit()">
                            <option value="">-- Ubah Status --</option>
                            <option value="pending" {{ $pendaftaran->status == 'pending' ? 'disabled' : '' }}>Set Pending</option>
                            <option value="diterima" {{ $pendaftaran->status == 'diterima' ? 'disabled' : '' }}>Terima Peserta</option>
                            <option value="ditolak" {{ $pendaftaran->status == 'ditolak' ? 'disabled' : '' }}>Tolak Peserta</option>
                        </select>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </div>
                </form>
            </div>
        </div>

        <!-- Detail Grid -->
        <div class="grid-3-cards" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
            
            <!-- Peserta Card -->
            <div class="info-card">
                <div class="card-header-modern">
                    <div class="header-icon user"><i class="fas fa-user-graduate"></i></div>
                    <h3>Data Peserta</h3>
                </div>
                <div class="card-body-modern">
                    <div class="info-row">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value fw-bold text-dark">{{ $pendaftaran->peserta->nama ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nomor Induk (NIM)</span>
                        <span class="info-value"><span class="badge-nim">{{ $pendaftaran->peserta->nim ?? '-' }}</span></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">WhatsApp / HP</span>
                        <span class="info-value">{{ $pendaftaran->peserta->no_hp_wa ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Praktikum Card -->
            <div class="info-card">
                <div class="card-header-modern">
                    <div class="header-icon course"><i class="fas fa-flask"></i></div>
                    <h3>Data Praktikum</h3>
                </div>
                <div class="card-body-modern">
                    <div class="info-row">
                        <span class="info-label">Mata Praktikum</span>
                        <span class="info-value fw-bold text-primary">{{ $pendaftaran->praktikum->nama_praktikum ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Pilihan Kelas</span>
                        <span class="info-value"><span class="badge-class">{{ $pendaftaran->kelas->nama_kelas ?? '-' }}</span></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Periode Akademik</span>
                        <span class="info-value">{{ $pendaftaran->periode->tahun_akademik ?? '-' }} / {{ $pendaftaran->periode->semester ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Berkas Card -->
            <div class="info-card">
                <div class="card-header-modern">
                    <div class="header-icon files"><i class="fas fa-folder-open"></i></div>
                    <h3>Pendaftaran & Kelengkapan</h3>
                </div>
                <div class="card-body-modern">
                    <div class="info-row">
                        <span class="info-label">Tanggal Regis.</span>
                        <span class="info-value fw-bold">{{ $pendaftaran->tanggal_daftar->format('d M Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Kartu Kontrol</span>
                        <span class="info-value d-flex align-items-center justify-content-end">
                            @if($pendaftaran->kartu_kontrol_path)
                                <a href="{{ asset('storage/' . $pendaftaran->kartu_kontrol_path) }}" target="_blank" class="file-link-btn">
                                    <i class="fas fa-eye"></i> Lihat File
                                </a>
                            @else
                                <span class="badge-missing">Tidak Dilampirkan</span>
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">KRS / Berkas</span>
                        <span class="info-value d-flex align-items-center justify-content-end">
                            @if($pendaftaran->berkas_path)
                                <a href="{{ asset('storage/' . $pendaftaran->berkas_path) }}" target="_blank" class="file-link-btn">
                                    <i class="fas fa-eye"></i> Lihat File
                                </a>
                            @else
                                <span class="badge-missing">Tidak Dilampirkan</span>
                            @endif
                        </span>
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
       PREMIUM SHOW DESIGN (PENDAFTARAN - INDIGO)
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

    .btn-custom {
        padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; display: inline-flex;
        align-items: center; gap: 0.5rem; text-decoration: none; transition: all 0.3s; font-size: 0.9rem;
    }
    
    .btn-back { background: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(4px); }
    .btn-back:hover { background: white; color: var(--primary-color); transform: translateY(-2px); }

    .btn-generate-cert { background: white; color: var(--primary-color); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .btn-generate-cert:hover { background: var(--primary-light); transform: translateY(-2px); }
    
    .btn-print-cert { background: #10b981; color: white; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3); border: 1px solid #059669;}
    .btn-print-cert:hover { background: #059669; color: white; transform: translateY(-2px); }

    /* Layout */
    .content-container { padding: 0 1.5rem; max-width: 1200px; margin: 0 auto; position: relative; z-index: 20; }
    
    /* Status Management Card */
    .status-manage-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem 2rem; display: flex;
        justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8);
    }
    
    .status-info { display: flex; align-items: center; gap: 1.25rem; }
    .icon-wrapper { width: 50px; height: 50px; background: var(--primary-light); color: var(--primary-color); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1); }
    .status-label { font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem; display: block;}
    
    .badge-status-large { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 1rem; border-radius: 50px; font-weight: 700; font-size: 0.95rem; }
    .badge-status-large.pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .badge-status-large.success { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .badge-status-large.danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    .status-action-form { min-width: 250px; }
    .select-wrapper-status { position: relative; }
    .dropdown-icon { position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
    .form-control-custom-status {
        appearance: none; width: 100%; border: 2px solid var(--border-color); background: #f8fafc;
        padding: 0.8rem 2.5rem 0.8rem 1.25rem; font-size: 0.95rem; font-weight: 600; color: var(--text-main);
        border-radius: var(--radius-lg); cursor: pointer; transition: all 0.3s;
    }
    .form-control-custom-status:focus { outline: none; border-color: var(--primary-color); background: white; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }

    /* Info Cards grid */
    .info-card { background: white; border-radius: var(--radius-xl); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8); overflow: hidden; display: flex; flex-direction: column; }
    .card-header-modern { background: linear-gradient(to right, #ffffff, #f8fafc); padding: 1.25rem 1.5rem; border-bottom: 1px dashed var(--border-color); display: flex; align-items: center; gap: 1rem; }
    .header-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .header-icon.user { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }
    .header-icon.course { background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); }
    .header-icon.files { background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); }
    .card-header-modern h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 0; }
    
    .card-body-modern { padding: 0.5rem 1.5rem 1.5rem 1.5rem; flex: 1; display: flex; flex-direction: column; }
    .info-row { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #f1f5f9; }
    .info-row:last-child { border-bottom: none; }
    .info-label { font-size: 0.85rem; color: var(--text-muted); font-weight: 600; }
    .info-value { font-size: 0.95rem; color: var(--text-main); text-align: right; }
    
    .text-primary { color: var(--primary-color) !important; }
    .text-dark { color: #0f172a !important; }
    .fw-bold { font-weight: 700; }

    .badge-nim { background: #f1f5f9; color: #475569; padding: 0.25rem 0.6rem; border-radius: 6px; font-family: monospace; font-size: 0.9rem; border: 1px solid #e2e8f0; }
    .badge-class { background: #e0f2fe; color: #0284c7; padding: 0.3rem 0.75rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; }
    
    .file-link-btn { background: var(--primary-light); color: var(--primary-color); padding: 0.4rem 0.8rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; text-decoration: none; transition: all 0.2s; border: 1px solid transparent;}
    .file-link-btn:hover { background: var(--primary-color); color: white; }
    
    .badge-missing { font-size: 0.8rem; color: #94a3b8; font-style: italic; background: #f8fafc; padding: 0.3rem 0.6rem; border-radius: 6px; border: 1px dashed #cbd5e1; }

    @media (max-width: 768px) {
        .page-banner .d-flex { flex-direction: column; gap: 1rem; align-items: flex-start !important; }
        .banner-actions { align-self: stretch; display: flex; flex-direction: column; gap: 0.5rem; }
        .status-manage-card { flex-direction: column; align-items: flex-start; }
        .status-action-form { width: 100%; }
        .info-row { flex-direction: column; align-items: flex-start; gap: 0.5rem; padding: 0.8rem 0; }
        .info-value { text-align: left; }
    }
</style>
@endpush

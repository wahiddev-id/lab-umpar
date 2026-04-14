@extends('layouts.instruktur')

@section('title', 'Materi ' . ($jadwal->mata_kuliah ?? 'Modul'))

@section('content')
<div class="ins-dashboard">
    {{-- Peringatan --}}
    @if(session('success'))
    <div class="alert alert-success animate-fade-in">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger animate-fade-in">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- Header Halaman / Banner --}}
    <div class="ins-page-header">
        <div class="ins-banner">
            <div class="ins-banner-bg">
                <i class="fas fa-book-reader watermark-icon"></i>
            </div>
            <div class="ins-banner-content">
                <div class="ins-banner-text">
                    <div class="header-title-wrapper">
                        <a href="{{ route('instruktur.modul.index') }}" class="ins-back-btn" title="Kembali">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h2 class="ins-banner-title">
                            <i class="fas fa-book-open"></i> Materi: {{ $jadwal->mata_kuliah ?? '-' }}
                        </h2>
                    </div>
                    <p class="ins-banner-subtitle">
                        Kelola seluruh materi, presentasi, dan referensi belajar terkait jadwal kelas ini. 
                    </p>
                    
                    <div class="ins-header-tags">
                        <span class="ins-tag"><i class="fas fa-users"></i> Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }}</span>
                        <span class="ins-tag"><i class="fas fa-flask"></i> {{ $jadwal->praktikum->nama_praktikum ?? '-' }}</span>
                        <span class="ins-tag"><i class="fas fa-calendar-alt"></i> {{ $jadwal->hari }}</span>
                        <span class="ins-tag"><i class="fas fa-clock"></i> {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                        <span class="ins-tag"><i class="fas fa-door-open"></i> {{ $jadwal->ruangan->nama_ruangan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bar Aksi Atas --}}
    <div class="ins-action-bar animate-fade-in">
        <div class="ins-action-left">
            <h3 class="ins-section-title">
                <i class="fas fa-list-ul"></i> Daftar Modul
                <span class="badge-count">{{ $modul->count() }}</span>
            </h3>
        </div>
        <div class="ins-action-right">
            @if(isset($otherJadwals) && $otherJadwals->count() > 0)
            <button type="button" class="ins-btn-secondary" onclick="document.getElementById('copyModal').style.display='flex'">
                <i class="fas fa-copy"></i>
                <span>Copy dari Kelas Lain</span>
            </button>
            @endif
            <a href="{{ route('instruktur.modul.create', $jadwal) }}" class="ins-btn-primary">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Upload Modul</span>
            </a>
        </div>
    </div>

    {{-- Daftar Modul --}}
    @if($modul->count() > 0)
    <div class="ins-modul-list">
        @foreach($modul as $m)
        <div class="ins-modul-row animate-slide-up" style="animation-delay: {{ $loop->iteration * 0.1 }}s">
            {{-- Ikon --}}
            <div class="ins-modul-row-icon {{ $m->file_type }}">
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

            {{-- Konten Info --}}
            <div class="ins-modul-row-info">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="ins-row-title" title="{{ $m->judul }}">{{ $m->judul }}</h4>
                    @if($m->pertemuan_ke)
                    <span class="ins-row-badge">Pert. {{ $m->pertemuan_ke }}</span>
                    @endif
                </div>
                @if($m->deskripsi)
                <p class="ins-row-desc" title="{{ $m->deskripsi }}">{{ Str::limit($m->deskripsi, 80) }}</p>
                @endif
            </div>

            {{-- Data Meta --}}
            <div class="ins-modul-row-meta">
                <span class="ins-meta-text"><i class="fas fa-hdd"></i> {{ $m->formatted_file_size }}</span>
                <span class="ins-meta-text"><i class="fas fa-clock"></i> {{ $m->created_at->diffForHumans() }}</span>
                @if($m->download_count > 0)
                <span class="ins-meta-text text-emerald-600 font-medium" title="Telah diunduh {{ $m->download_count }} kali oleh mahasiswa">
                    <i class="fas fa-arrow-down" style="color: #059669;"></i> {{ $m->download_count }}x
                </span>
                @else
                <span class="ins-meta-text" title="Belum pernah diunduh" style="opacity: 0.7">
                    <i class="fas fa-arrow-down"></i> 0x
                </span>
                @endif
            </div>

            {{-- Aksi --}}
            <div class="ins-modul-row-actions">
                <a href="{{ route('instruktur.modul.download', $m) }}" class="ins-action-btn download" title="Download File">
                    <i class="fas fa-download"></i>
                </a>
                <form action="{{ route('instruktur.modul.destroy', $m) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus modul ini? File akan dihapus permanen dari server.')" class="m-0 p-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ins-action-btn delete" title="Hapus Modul">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @else
    {{-- Status Kosong --}}
    <div class="ins-empty-state animate-fade-in">
        <div class="ins-empty-icon">
            <div class="icon-circle">
                <i class="fas fa-folder-open"></i>
            </div>
        </div>
        <h3 class="ins-empty-title">Belum Ada Materi</h3>
        <p class="ins-empty-subtitle">Kelas ini belum memiliki modul atau materi pembelajaran.<br>Silakan upload modul pertama Anda atau salin otomatis dari kelas lain.</p>
        <div class="ins-empty-actions">
            @if(isset($otherJadwals) && $otherJadwals->count() > 0)
            <button type="button" class="ins-btn-secondary" onclick="document.getElementById('copyModal').style.display='flex'">
                <i class="fas fa-copy"></i> Copy dari Kelas Lain
            </button>
            @endif
            <a href="{{ route('instruktur.modul.create', $jadwal) }}" class="ins-btn-primary">
                <i class="fas fa-cloud-upload-alt"></i> Upload Modul
            </a>
        </div>
    </div>
    @endif
</div>

{{-- Modal Salin Modul --}}
@if(isset($otherJadwals) && $otherJadwals->count() > 0)
<div id="copyModal" class="ins-modal-overlay" style="display: none;">
    <div class="ins-modal-content">
        <div class="ins-modal-header">
            <h3><i class="fas fa-copy me-2 text-emerald"></i> Copy Modul Kelas Lain</h3>
            <button type="button" class="ins-close-btn" onclick="document.getElementById('copyModal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('instruktur.modul.copy', $jadwal) }}" method="POST" id="copyModulForm">
            @csrf
            <div class="ins-modal-body">
                <div class="ins-modal-alert">
                    <i class="fas fa-info-circle"></i>
                    <p>Pilih kelas sumber dan centang modul yang ingin Anda salin ke kelas ini. <strong>Modul yang disalin tidak akan menimpa modul yang sudah ada.</strong></p>
                </div>
                
                <div class="ins-form-group mt-4">
                    <label for="source_jadwal_id">Pilih Jadwal Sumber</label>
                    <div class="ins-select-wrapper">
                        <select name="source_jadwal_id" id="source_jadwal_id" class="ins-form-control" required>
                            <option value="">-- Pilih Kelas yang Anda Ampu --</option>
                            @foreach($otherJadwals as $oj)
                                <option value="{{ $oj->id }}">
                                    {{ $oj->kelas->nama_kelas }} - {{ $oj->mata_kuliah }} 
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                </div>

                <div id="modulSelectionContainer" class="mt-4" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="mb-0 fw-bold" style="color: var(--primary-navy); font-size: 0.9rem;">Pilih Modul yang Akan Disalin</label>
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="selectAllModuls">
                            <label class="form-check-label text-muted" style="font-size: 0.85rem;" for="selectAllModuls">Pilih Semua</label>
                        </div>
                    </div>
                    <div class="ins-modul-checklist" id="modulChecklistGroup" style="max-height: 180px; overflow-y: auto; border: 2px solid var(--border-color); border-radius: 12px; padding: 0.5rem; background: #fff;">
                        <!-- Dimuat secara dinamis via JS -->
                        <div class="text-center py-4 text-muted" id="modulLoading" style="display: none;">
                            <i class="fas fa-spinner fa-spin me-2"></i> Mengambil data modul...
                        </div>
                    </div>
                </div>

            </div>
            <div class="ins-modal-footer">
                <button type="button" class="ins-btn-secondary" onclick="document.getElementById('copyModal').style.display='none'">Batal</button>
                <button type="submit" class="ins-btn-primary" id="btnCopySubmit" disabled>
                    <i class="fas fa-check"></i> Proses Copy Modul
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection

@push('styles')
<style>
/* =====================================================
   GAYA TAMPILAN TAMPIL MODUL - TEMA EMERALD NAVY
   ===================================================== */
:root {
    --primary-navy: #0f172a;
    --primary-emerald: #10b981;
    --emerald-dark: #059669;
    --emerald-light: #d1fae5;
    --bg-gray: #f8fafc;
    --text-main: #334155;
    --text-muted: #64748b;
    --border-color: #e2e8f0;
}

.ins-dashboard {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1e293b;
    max-width: 1200px;
    margin: 0 auto;
}

/* --- PERINGATAN --- */
.alert {
    padding: 1rem 1.25rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    font-weight: 500;
    border: none;
}
.alert-success {
    background: #dcfce7;
    color: #059669;
}
.alert-danger {
    background: #fee2e2;
    color: #dc2626;
}

/* --- HEADER BANNER --- */
.ins-page-header {
    margin-bottom: 2rem;
}
.ins-banner {
    position: relative;
    background: linear-gradient(135deg, var(--primary-emerald) 0%, var(--emerald-dark) 100%);
    border-radius: 20px;
    padding: 2.5rem;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(16, 185, 129, 0.25);
}
.ins-banner-bg {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    width: 50%;
    background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.15), transparent 70%);
    pointer-events: none;
}
.watermark-icon {
    position: absolute;
    right: -20px;
    bottom: -40px;
    font-size: 14rem;
    color: rgba(255, 255, 255, 0.15);
    transform: rotate(-15deg);
}
.ins-banner-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ins-banner-text {
    flex: 1;
}

.header-title-wrapper {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    margin-bottom: 0.75rem;
}
.ins-back-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 12px;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.3s ease;
    text-decoration: none;
    font-size: 1.1rem;
}
.ins-back-btn:hover {
    background: var(--primary-emerald);
    color: white;
    transform: translateX(-3px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
}
.ins-banner-title {
    color: white;
    font-size: 1.75rem;
    font-weight: 800;
    margin: 0;
    line-height: 1.2;
}
.ins-banner-title i {
    color: rgba(255, 255, 255, 0.8);
}
.ins-banner-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1rem;
    margin-bottom: 1.5rem;
    max-width: 600px;
    line-height: 1.6;
}

/* Tag Glassmorphism */
.ins-header-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.ins-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(8px);
    padding: 0.5rem 1rem;
    border-radius: 10px;
    color: #ffffff;
    font-size: 0.85rem;
    font-weight: 500;
    border: 1px solid rgba(255, 255, 255, 0.1);
}
.ins-tag i {
    color: #ffffff;
    opacity: 0.9;
}

/* --- BAR AKSI --- */
.ins-action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding: 0 0.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}
.ins-section-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary-navy);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.ins-section-title i {
    color: var(--primary-emerald);
}
.badge-count {
    background: #e2e8f0;
    color: var(--primary-navy);
    font-size: 0.8rem;
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-weight: 700;
}
.ins-action-right {
    display: flex;
    gap: 1rem;
    align-items: center;
}

/* Tombol */
.ins-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, var(--primary-emerald), var(--emerald-dark));
    color: white;
    padding: 0.7rem 1.25rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    cursor: pointer;
}
.ins-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(16, 185, 129, 0.35);
    color: white; text-decoration: none;
}
.ins-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: white;
    color: var(--text-main);
    padding: 0.7rem 1.25rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    border: 1px solid var(--border-color);
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}
.ins-btn-secondary:hover {
    background: #f1f5f9;
    color: var(--primary-navy);
    border-color: #cbd5e1;
}

/* --- BARIS MODUL KOMPAK --- */
.ins-modul-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.ins-modul-row {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    border: 1px solid var(--border-color);
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.ins-modul-row:hover {
    border-color: rgba(16, 185, 129, 0.3);
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.1);
    transform: translateY(-2px);
}
.ins-modul-row-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
    box-shadow: inset 0 -2px 0 rgba(0,0,0,0.1);
}
/* Warna Tipe File */
.ins-modul-row-icon.pdf { background: linear-gradient(135deg, #ef4444, #b91c1c); color: white; }
.ins-modul-row-icon.doc, .ins-modul-row-icon.docx { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; }
.ins-modul-row-icon.ppt, .ins-modul-row-icon.pptx { background: linear-gradient(135deg, #f97316, #c2410c); color: white; }
.ins-modul-row-icon.xls, .ins-modul-row-icon.xlsx { background: linear-gradient(135deg, #10b981, #047857); color: white; }
.ins-modul-row-icon.zip, .ins-modul-row-icon.rar { background: linear-gradient(135deg, #8b5cf6, #6d28d9); color: white; }
.ins-modul-row-icon:not(.pdf):not(.doc):not(.docx):not(.ppt):not(.pptx):not(.xls):not(.xlsx):not(.zip):not(.rar) {
    background: linear-gradient(135deg, #64748b, #475569); color: white;
}

/* Konten Tengah */
.ins-modul-row-info {
    flex: 1;
    min-width: 0;
}
.ins-row-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--primary-navy);
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.ins-row-badge {
    display: inline-flex;
    padding: 0.15rem 0.5rem;
    background: var(--emerald-light);
    color: var(--emerald-dark);
    font-size: 0.7rem;
    font-weight: 700;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}
.ins-row-desc {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin: 0.2rem 0 0 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Data Meta */
.ins-modul-row-meta {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex-shrink: 0;
}
.ins-meta-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.25rem 0.6rem;
    font-size: 0.75rem;
    font-weight: 700;
    border-radius: 6px;
    min-width: 50px;
}
.ins-meta-pill.type-pdf { color: #dc2626; background: #fee2e2; }
.ins-meta-pill.type-doc, .ins-meta-pill.type-docx { color: #2563eb; background: #dbeafe; }
.ins-meta-pill.type-ppt, .ins-meta-pill.type-pptx { color: #ea580c; background: #ffedd5; }
.ins-meta-pill.type-xls, .ins-meta-pill.type-xlsx { color: #059669; background: #d1fae5; }
.ins-meta-pill.type-zip, .ins-meta-pill.type-rar { color: #7c3aed; background: #ede9fe; }

.ins-meta-text {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
}
.ins-meta-text i {
    color: #94a3b8;
}

/* Aksi */
.ins-modul-row-actions {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
    padding-left: 1.25rem;
    border-left: 1px solid var(--border-color);
}
.ins-action-btn {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.05rem;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
.ins-action-btn.download {
    background: #f1f5f9;
    color: var(--primary-emerald);
}
.ins-action-btn.download:hover {
    background: var(--primary-emerald);
    color: white;
}
.ins-action-btn.delete {
    background: #fff1f2;
    color: #e11d48;
}
.ins-action-btn.delete:hover {
    background: #e11d48;
    color: white;
}

@media (max-width: 992px) {
    .ins-modul-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    .ins-modul-row-info {
        width: 100%;
    }
    .ins-modul-row-meta {
        width: 100%;
        flex-wrap: wrap;
    }
    .ins-modul-row-actions {
        width: 100%;
        border-left: none;
        padding-left: 0;
        border-top: 1px solid var(--border-color);
        padding-top: 1rem;
        justify-content: flex-end;
    }
}

/* --- STATUS KOSONG --- */
.ins-empty-state {
    background: white;
    border-radius: 20px;
    padding: 4rem 2rem;
    text-align: center;
    border: 2px dashed var(--border-color);
    margin-top: 1rem;
}
.ins-empty-icon {
    display: flex;
    justify-content: center;
    margin-bottom: 1.5rem;
}
.ins-empty-icon .icon-circle {
    width: 90px;
    height: 90px;
    background: var(--emerald-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 10px rgba(16, 185, 129, 0.05);
}
.ins-empty-icon i {
    font-size: 3rem;
    color: var(--primary-emerald);
}
.ins-empty-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-navy);
    margin-bottom: 0.5rem;
}
.ins-empty-subtitle {
    color: var(--text-muted);
    font-size: 1rem;
    max-width: 500px;
    margin: 0 auto 2rem;
    line-height: 1.6;
}
.ins-empty-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
}

/* --- MODAL SALIN --- */
.ins-modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 1rem;
}
.ins-modal-content {
    background: white;
    border-radius: 20px;
    width: 100%;
    max-width: 550px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
#copyModulForm {
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
@keyframes modalSlideUp {
    from { opacity: 0; transform: translateY(30px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.ins-modal-header {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
}
.ins-modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-navy);
    display: flex;
    align-items: center;
}
.text-emerald { color: var(--primary-emerald); }
.ins-close-btn {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 1.25rem;
    cursor: pointer;
    transition: color 0.2s;
    padding: 0.25rem;
}
.ins-close-btn:hover { color: #ef4444; }
.ins-modal-body { padding: 1.25rem 2rem; overflow-y: auto; }
.ins-modal-alert {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    background: #f1f5f9;
    padding: 1rem;
    border-radius: 12px;
    color: var(--text-main);
    font-size: 0.9rem;
    border-left: 4px solid var(--primary-emerald);
}
.ins-modal-alert i {
    color: var(--primary-emerald);
    font-size: 1.2rem;
    margin-top: 0.2rem;
}
.ins-modal-alert p { margin: 0; line-height: 1.5; }
.ins-form-group { margin-bottom: 1rem; }
.ins-form-group label {
    display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--primary-navy); font-size: 0.9rem;
}
.ins-select-wrapper { position: relative; }
.ins-form-control {
    width: 100%; padding: 0.75rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 12px; font-family: inherit; font-size: 0.95rem;
    color: var(--text-main); transition: all 0.2s;
    appearance: none; background: white;
}
.ins-form-control:focus { outline: none; border-color: var(--primary-emerald); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }
.select-icon {
    position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%);
    color: #94a3b8; pointer-events: none;
}
.ins-modal-footer {
    padding: 1rem 2rem; border-top: 1px solid var(--border-color);
    display: flex; justify-content: flex-end; gap: 1rem; background: #f8fafc; flex-shrink: 0;
}

/* Animasi */
.animate-slide-up {
    animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
}
.animate-fade-in {
    animation: fadeIn 0.5s ease-out both;
}
@keyframes slideUpFade {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
@keyframes fadeIn {
    0% { opacity: 0; }
    100% { opacity: 1; }
}

@media (max-width: 768px) {
    .ins-action-bar { flex-direction: column; align-items: flex-start; }
    .ins-action-right { width: 100%; flex-wrap: wrap; }
    .ins-action-right .ins-btn-primary, .ins-action-right .ins-btn-secondary { flex: 1; justify-content: center; }
    .ins-banner { padding: 1.75rem; }
    .ins-banner-title { font-size: 1.4rem; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sourceSelect = document.getElementById('source_jadwal_id');
    const modulContainer = document.getElementById('modulSelectionContainer');
    const modulListGroup = document.getElementById('modulChecklistGroup');
    const loadingSpinner = document.getElementById('modulLoading');
    const selectAllCheck = document.getElementById('selectAllModuls');
    const btnSubmit = document.getElementById('btnCopySubmit');

    if(sourceSelect) {
        sourceSelect.addEventListener('change', async function() {
            const jadwalId = this.value;
            
            // bersihkan daftar kecuali loading
            Array.from(modulListGroup.children).forEach(child => {
                if(child.id !== 'modulLoading') child.remove();
            });
            
            btnSubmit.disabled = true;
            selectAllCheck.checked = false;

            if(!jadwalId) {
                modulContainer.style.display = 'none';
                return;
            }

            modulContainer.style.display = 'block';
            loadingSpinner.style.display = 'block';

            try {
                const response = await fetch(`/instruktur/modul/jadwal/${jadwalId}/get-modules`);
                const modules = await response.json();
                
                loadingSpinner.style.display = 'none';

                if(modules.length === 0) {
                    const emptyMsg = document.createElement('div');
                    emptyMsg.className = 'text-center py-3 text-muted fs-7';
                    emptyMsg.innerHTML = '<i class="fas fa-info-circle me-1"></i> Tidak ada modul di kelas ini.';
                    modulListGroup.appendChild(emptyMsg);
                    return;
                }

                modules.forEach(m => {
                    const badge = m.pertemuan_ke ? `<span class="badge bg-light text-success ms-2" style="font-size:0.75rem; border: 1px solid #d1fae5;">Pert. ${m.pertemuan_ke}</span>` : '';
                    
                    const item = document.createElement('div');
                    item.className = 'form-check p-2 border-bottom mb-0 d-flex align-items-center';
                    item.style.cursor = 'pointer';
                    item.innerHTML = `
                        <input class="form-check-input modul-checkbox mt-0 me-3" type="checkbox" name="modul_ids[]" value="${m.id}" id="check_modul_${m.id}">
                        <label class="form-check-label w-100 mb-0 pointer d-flex justify-content-between align-items-center" for="check_modul_${m.id}" style="cursor:pointer;">
                            <div class="fw-bold" style="color: #334155; font-size: 0.95rem;">${m.judul} ${badge}</div>
                            <div class="text-muted" style="font-size: 0.85rem;">
                                <span class="text-uppercase fw-bold text-success">${m.file_type}</span> &bull; ${m.formatted_size}
                            </div>
                        </label>
                    `;
                    modulListGroup.appendChild(item);
                });

                const checkboxes = document.querySelectorAll('.modul-checkbox');
                checkboxes.forEach(cb => {
                    cb.addEventListener('change', checkSubmitButton);
                });

                // Centang semua secara otomatis
                selectAllCheck.checked = true;
                checkboxes.forEach(cb => cb.checked = true);
                checkSubmitButton();

            } catch (error) {
                loadingSpinner.style.display = 'none';
                const errMsg = document.createElement('div');
                errMsg.className = 'text-center py-3 text-danger fs-7';
                errMsg.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Gagal mengambil data modul.';
                modulListGroup.appendChild(errMsg);
            }
        });
    }

    if(selectAllCheck) {
        selectAllCheck.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.modul-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            checkSubmitButton();
        });
    }

    function checkSubmitButton() {
        const checkedCount = document.querySelectorAll('.modul-checkbox:checked').length;
        btnSubmit.disabled = checkedCount === 0;
        
        const allCount = document.querySelectorAll('.modul-checkbox').length;
        if(allCount > 0) {
            selectAllCheck.checked = (checkedCount === allCount);
        }
    }
});
</script>
@endpush

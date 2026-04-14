@extends('layouts.mahasiswa')

@section('title', 'Daftar Praktikum')

@section('content')
<div class="eduwave-pendaftaran-create">
    
    {{-- ====== HEADER BANNER ====== --}}
    <div class="page-header-banner">
        <div class="banner-content">
            <div class="banner-badge">
                <i class="fas fa-file-alt"></i> Pendaftaran Baru
            </div>
            <h1>Formulir Pendaftaran Praktikum</h1>
            <p>Silakan isi informasi dengan lengkap untuk mengikuti periode praktikum yang sedang aktif.</p>
        </div>
        <div class="banner-action">
            <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="btn-primary-glow" style="background: rgba(255,255,255,0.2); color: white; backdrop-filter: blur(10px); box-shadow: none;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="form-container">
        {{-- ====== INFO CARD ====== --}}
        <div class="info-card">
            <div class="info-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="info-details">
                <span class="info-label">Informasi Penting</span>
                <p class="mb-0 info-text">Harap memastikan dokumen yang diisi sesuai dengan persyaratan. Sistem akan otomatis menentukan <strong>Mata Kuliah Praktikum</strong> berdasarkan Pilihan Periode.</p>
            </div>
            <i class="fas fa-bullhorn watermark-icon"></i>
        </div>

        {{-- ====== MAIN FORM ====== --}}
        <form action="{{ route('mahasiswa.pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="premium-form" id="pendaftaranForm">
            @csrf
            
            <div class="form-card">
                <div class="card-header">
                    <h3><i class="fas fa-user-edit"></i> Detail Pendaftaran</h3>
                </div>
                
                <div class="card-body">
                    {{-- Periode Selection (Praktikum Ke) --}}
                    <div class="form-group">
                        <label for="periode_id" class="form-label">Pilih Praktikum / Periode <span class="required">*</span></label>
                        <div class="select-wrapper">
                            <select name="periode_id" id="periode_id" class="form-select @error('periode_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Praktikum Ke-Berapa --</option>
                                @foreach($activePeriods as $periode)
                                    <option value="{{ $periode->id }}" {{ old('periode_id') == $periode->id ? 'selected' : '' }}>
                                        Praktikum Ke-{{ $periode->praktikum_ke }} ({{ $periode->nama_periode ?? $periode->tahun_akademik }} - {{ ucfirst($periode->semester) }})
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down select-icon"></i>
                        </div>
                        @error('periode_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kelas Selection --}}
                    <div class="form-group mb-0">
                        <label for="kelas_id" class="form-label">Kelas <span class="required">*</span></label>
                        <div class="select-wrapper">
                            <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down select-icon"></i>
                        </div>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-divider"></div>

                    <div class="section-title-wrap">
                        <h4 class="form-section-title"><i class="fas fa-cloud-upload-alt"></i> Upload Berkas Peserta</h4>
                        <p class="section-desc">Unggah dokumen persyaratan dalam format yang didukung (Maks. 2MB)</p>
                    </div>

                    <div class="upload-grid">
                        {{-- 1. Pas Foto (Kartu Kontrol Path) --}}
                        <div class="form-group mb-0">
                            <label for="kartu_kontrol" class="form-label">Pas Foto <span class="required">*</span></label>
                            <div class="file-upload-wrapper" id="wrapper_kartu_kontrol">
                                <input type="file" name="kartu_kontrol" id="kartu_kontrol" class="file-input" accept="image/*" required>
                                <div class="file-upload-content">
                                    <div class="upload-icon">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <span class="upload-text">Upload Pas Foto</span>
                                    <span class="upload-hint">JPG, PNG</span>
                                    <span class="upload-filename" id="filename_kartu_kontrol"></span>
                                </div>
                            </div>
                            @error('kartu_kontrol')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 2. KRS (KRS Path) --}}
                        <div class="form-group mb-0">
                            <label for="krs" class="form-label">File KRS <span class="required">*</span></label>
                            <div class="file-upload-wrapper" id="wrapper_krs">
                                <input type="file" name="krs" id="krs" class="file-input" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="file-upload-content">
                                    <div class="upload-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <span class="upload-text">Upload File KRS</span>
                                    <span class="upload-hint">PDF, JPG, PNG</span>
                                    <span class="upload-filename" id="filename_krs"></span>
                                </div>
                            </div>
                            @error('krs')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 3. Bukti Pembayaran (Berkas Path) --}}
                        <div class="form-group mb-0" style="grid-column: 1 / -1;">
                            <label for="berkas" class="form-label">Bukti Pembayaran Pendaftaran <span class="required">*</span></label>
                            <div class="file-upload-wrapper file-upload-wrapper-wide" id="wrapper_berkas">
                                <input type="file" name="berkas" id="berkas" class="file-input" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="file-upload-content wide-content">
                                    <div class="upload-icon" style="color: #059669;">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <div class="wide-text-wrap">
                                        <span class="upload-text">Upload Bukti Pembayaran</span>
                                        <span class="upload-hint">Format PDF, JPG, atau PNG (Maks 2MB)</span>
                                    </div>
                                    <span class="upload-filename" id="filename_berkas"></span>
                                </div>
                            </div>
                            @error('berkas')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ===================================
   EDUWAVE-STYLE PENDAFTARAN CREATE
   =================================== */
.eduwave-pendaftaran-create {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1e293b;
    max-width: 1200px;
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
    color: #1e293b;
}

/* -------- FORM CONTAINER -------- */
.form-container { max-width: 900px; margin: 0 auto; }

/* -------- INFO CARD (SOFT ALERT) -------- */
.info-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 1.5rem 2rem;
    border-radius: 20px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: #d1fae5;
    border: 1px solid #10b981;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.08);
    margin-bottom: 2rem;
    overflow: hidden;
    gap: 1.25rem;
}

.info-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16, 185, 129, 0.15); }

.info-icon {
    width: 60px;
    height: 60px;
    background: white;
    color: #059669;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 4px 10px rgba(16,185,129, 0.1);
    flex-shrink: 0;
    z-index: 2;
}

.info-details {
    z-index: 2;
    position: relative;
}

.info-label { display: block; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 800; color: #065f46; margin-bottom: 0.35rem; }
.info-text { font-size: 1rem; line-height: 1.5; font-weight: 500; color: #047857; margin: 0; }
.info-text strong { color: #065f46; font-weight: 800; }

.watermark-icon {
    position: absolute;
    right: -10px;
    bottom: -20px;
    font-size: 8rem;
    color: #6ee7b7;
    opacity: 0.5;
    z-index: 1;
    transform: rotate(-10deg);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.info-card:hover .watermark-icon { transform: scale(1.1) rotate(-5deg); opacity: 0.7; }

/* -------- MAIN FORM CARD -------- */
.form-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #f8fafc;
    overflow: hidden;
}

.card-header {
    background: white;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #f1f5f9;
}

.card-header h3 {
    font-size: 1.3rem;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.card-header h3 i { color: #3b82f6; }

.card-body { padding: 2rem; }

.form-group { margin-bottom: 1.5rem; }
.mb-0 { margin-bottom: 0 !important; }

.form-label { display: block; font-weight: 700; color: #1e293b; margin-bottom: 0.6rem; font-size: 0.95rem; }
.required { color: #ef4444; margin-left: 0.2rem; }

.select-wrapper { position: relative; }
.form-select {
    width: 100%;
    padding: 0.85rem 1.2rem;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    font-size: 0.95rem;
    color: #334155;
    appearance: none;
    background: #f8fafc;
    font-family: inherit;
    font-weight: 500;
    transition: all 0.2s;
}

.form-select:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.select-icon {
    position: absolute;
    right: 1.2rem;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    pointer-events: none;
    font-size: 0.9rem;
}

.form-divider { height: 1px; background: #f1f5f9; margin: 2rem 0; }

.section-title-wrap { margin-bottom: 1.5rem; }
.form-section-title { font-size: 1.15rem; font-weight: 800; color: #0f172a; margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.5rem; }
.form-section-title i { color: #3b82f6; }
.section-desc { font-size: 0.88rem; color: #64748b; margin: 0; font-weight: 500;}

/* -------- UPLOAD GRID & INTERACTIONS -------- */
.upload-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
}

.file-upload-wrapper {
    position: relative;
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    transition: all 0.2s;
    background: #f8fafc;
    cursor: pointer;
    overflow: hidden;
}

.file-upload-wrapper:hover {
    border-color: #3b82f6;
    background: #eff6ff;
}

.file-input {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 10;
}

.file-upload-content {
    padding: 1.5rem;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    height: 100%;
}

.upload-icon {
    width: 48px;
    height: 48px;
    background: white;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: #3b82f6;
    box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    margin-bottom: 0.4rem;
}

.upload-text { font-weight: 700; color: #1e293b; font-size: 0.95rem; }
.upload-hint { font-size: 0.8rem; color: #64748b; font-weight: 500; }
.upload-filename {
    margin-top: 0.5rem;
    font-size: 0.85rem;
    color: #2563eb;
    font-weight: 700;
    background: white;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    border: 1px solid #bfdbfe;
    display: none;
    word-break: break-all;
    max-width: 100%;
}

/* Wide Content Style for Bottom Upload Box */
.file-upload-wrapper-wide .wide-content {
    flex-direction: row;
    justify-content: flex-start;
    padding: 1.25rem 1.5rem;
    gap: 1.25rem;
}

.wide-text-wrap {
    text-align: left;
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
}

.invalid-feedback { color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; font-weight: 500; }
.is-invalid { border-color: #ef4444 !important; }

/* -------- CARD FOOTER -------- */
.card-footer {
    padding: 1.5rem 2rem;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

.btn-submit {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border: none;
    padding: 0.8rem 1.75rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
}

.btn-cancel {
    background: white;
    color: #64748b;
    border: 2px solid #e2e8f0;
    padding: 0.8rem 1.75rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s;
}

.btn-cancel:hover {
    background: #f1f5f9;
    color: #334155;
    border-color: #cbd5e1;
}

/* -------- RESPONSIVE -------- */
@media (max-width: 768px) {
    .page-header-banner { flex-direction: column; align-items: flex-start; gap: 1.5rem; padding: 2rem; }
    .banner-content { max-width: 100%; }
    .upload-grid { grid-template-columns: 1fr; }
    .file-upload-wrapper-wide .wide-content { flex-direction: column; text-align: center; }
    .wide-text-wrap { text-align: center; }
    .info-card { flex-direction: column; align-items: flex-start; text-align: left; }
}

@media (max-width: 640px) {
    .card-footer { flex-direction: column-reverse; }
    .btn-submit, .btn-cancel { width: 100%; justify-content: center; }
}
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function setupFileInput(inputId, wrapperId, filenameId) {
            const input = document.getElementById(inputId);
            const wrapper = document.getElementById(wrapperId);
            const filename = document.getElementById(filenameId);
            if(!input) return;

            const icon = wrapper.querySelector('.upload-icon');
            const defaultIconColor = icon ? window.getComputedStyle(icon).color : '#3b82f6';
            const defaultBorderColor = '#cbd5e1';
            const defaultBgColor = '#f8fafc';

            input.addEventListener('change', function(e) {
                const name = e.target.files[0]?.name;
                if (name) {
                    filename.textContent = name; 
                    filename.style.display = 'inline-block';
                    wrapper.style.borderColor = '#3b82f6'; 
                    wrapper.style.backgroundColor = '#eff6ff';
                } else {
                    filename.style.display = 'none'; 
                    wrapper.style.borderColor = defaultBorderColor; 
                    wrapper.style.backgroundColor = defaultBgColor;
                }
            });

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                wrapper.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation() }, false);
            });

            ['dragenter', 'dragover'].forEach(ev => {
                wrapper.addEventListener(ev, () => { 
                    wrapper.style.borderColor = '#3b82f6'; 
                    wrapper.style.backgroundColor = '#dbeafe'; 
                }, false);
            });

            ['dragleave', 'drop'].forEach(ev => {
                wrapper.addEventListener(ev, () => { 
                    if (!input.files || input.files.length === 0) {
                        wrapper.style.borderColor = defaultBorderColor; 
                        wrapper.style.backgroundColor = defaultBgColor; 
                    } else {
                        wrapper.style.borderColor = '#3b82f6'; 
                        wrapper.style.backgroundColor = '#eff6ff';
                    }
                }, false);
            });
        }

        setupFileInput('kartu_kontrol', 'wrapper_kartu_kontrol', 'filename_kartu_kontrol');
        setupFileInput('krs', 'wrapper_krs', 'filename_krs');
        setupFileInput('berkas', 'wrapper_berkas', 'filename_berkas');
    });
</script>
@endpush

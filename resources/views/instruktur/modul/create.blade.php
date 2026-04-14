@extends('layouts.instruktur')

@section('title', 'Upload Modul Baru')

@section('content')
<div class="ins-dashboard">
    {{-- Header Banner --}}
    <div class="ins-page-header animate-fade-in">
        <div class="ins-banner">
            <div class="ins-banner-bg"></div>
            <i class="fas fa-cloud-upload-alt watermark-icon"></i>
            <div class="ins-banner-content">
                <div class="ins-banner-text">
                    <div class="header-title-wrapper">
                        <a href="{{ route('instruktur.modul.show', $jadwal) }}" class="ins-back-btn" title="Kembali ke Daftar Modul">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h2 class="ins-banner-title">
                            Upload Modul Baru
                        </h2>
                    </div>
                    <p class="ins-banner-subtitle">
                        Tambahkan materi atau bahan ajar baru untuk kelas <strong>{{ $jadwal->kelas->nama_kelas ?? '-' }}</strong>.
                    </p>
                    <div class="ins-header-tags">
                        <span class="ins-tag"><i class="fas fa-flask"></i> {{ $jadwal->praktikum->nama_praktikum ?? '-' }}</span>
                        <span class="ins-tag"><i class="fas fa-book"></i> {{ $jadwal->mata_kuliah }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Container --}}
    <div class="ins-form-card animate-slide-up">
        <form action="{{ route('instruktur.modul.store', $jadwal) }}" method="POST" enctype="multipart/form-data" id="uploadModulForm">
            @csrf
            
            <div class="ins-form-section">
                <h3 class="ins-section-heading">
                    <div class="heading-icon"><i class="fas fa-info-circle"></i></div>
                    Informasi Modul
                </h3>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="ins-form-group">
                            <label for="judul">Judul Modul <span class="text-danger">*</span></label>
                            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" 
                                   class="ins-form-control @error('judul') is-invalid @enderror" 
                                   placeholder="Contoh: Modul 1 - Pengenalan Dasar" required>
                            @error('judul')
                                <span class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ins-form-group">
                            <label for="pertemuan_ke">Pertemuan Ke-</label>
                            <input type="number" id="pertemuan_ke" name="pertemuan_ke" value="{{ old('pertemuan_ke') }}" 
                                   class="ins-form-control @error('pertemuan_ke') is-invalid @enderror" 
                                   placeholder="Contoh: 1, 2, ..." min="1">
                            @error('pertemuan_ke')
                                <span class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i> {{ $message }}</span>
                            @enderror
                            <span class="form-hint"><i class="fas fa-lightbulb text-warning me-1"></i> Opsional</span>
                        </div>
                    </div>
                </div>
                
                <div class="ins-form-group">
                    <label for="deskripsi">Deskripsi Singkat</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" 
                              class="ins-form-control @error('deskripsi') is-invalid @enderror" 
                              placeholder="Tuliskan deskripsi singkat mengenai isi modul ini (opsional)">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <span class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="ins-form-section mt-5">
                <h3 class="ins-section-heading">
                    <div class="heading-icon"><i class="fas fa-file-upload"></i></div>
                    File Modul
                </h3>
                
                <div class="ins-form-group">
                    <label>Upload File <span class="text-danger">*</span></label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="file" name="file" 
                               class="file-input @error('file') is-invalid @enderror" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar" required>
                        
                        <div class="file-upload-box" id="fileUploadBox">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">
                                <h4 class="upload-primary">Klik untuk memilih file atau seret file ke sini</h4>
                                <p class="upload-secondary">Format yang didukung: PDF, DOC/X, PPT/X, XLS/X, ZIP, RAR (Maksimal 10MB)</p>
                            </div>
                        </div>
                        
                        <div class="file-preview" id="filePreview" style="display: none;">
                            <div class="file-preview-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="file-preview-info">
                                <p class="file-name" id="fileName">nama_file.pdf</p>
                                <p class="file-size" id="fileSize">2.5 MB</p>
                            </div>
                            <button type="button" class="file-remove-btn" id="fileRemove" title="Hapus File">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @error('file')
                        <span class="invalid-feedback d-block mt-2"><i class="fas fa-exclamation-circle me-1"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="ins-form-actions">
                <a href="{{ route('instruktur.modul.show', $jadwal) }}" class="ins-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="ins-btn-primary" id="btnSubmitForm">
                    <i class="fas fa-paper-plane me-2"></i> Upload Modul
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
/* =====================================================
   GAYA TAMPILAN CREATE MODUL - TEMA EMERALD NAVY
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
    max-width: 1000px;
    margin: 0 auto;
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
    top: 0; right: 0; bottom: 0; width: 50%;
    background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.15), transparent 70%);
    pointer-events: none;
}
.watermark-icon {
    position: absolute;
    right: 20px;
    bottom: -20px;
    font-size: 10rem;
    color: rgba(255, 255, 255, 0.15);
    transform: rotate(-10deg);
}
.ins-banner-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ins-banner-text { flex: 1; }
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
    background: white;
    color: var(--emerald-dark);
    transform: translateX(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}
.ins-banner-title {
    color: white;
    font-size: 1.75rem;
    font-weight: 800;
    margin: 0;
    line-height: 1.2;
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
    font-weight: 600;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* --- FORM CARD --- */
.ins-form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    padding: 2.5rem;
    margin-bottom: 3rem;
}

.ins-section-heading {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-navy);
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px dashed var(--border-color);
}
.heading-icon {
    width: 40px; height: 40px;
    background: var(--emerald-light);
    color: var(--emerald-dark);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
}

/* Form Groups */
.ins-form-group { margin-bottom: 1.5rem; }
.ins-form-group label {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--primary-navy);
    margin-bottom: 0.6rem;
}
.ins-form-control {
    width: 100%;
    padding: 0.85rem 1rem;
    font-size: 0.95rem;
    border: 2px solid var(--border-color);
    border-radius: 12px;
    background: #fff;
    color: var(--text-main);
    transition: all 0.2s ease;
    font-family: inherit;
}
.ins-form-control:focus {
    outline: none;
    border-color: var(--primary-emerald);
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}
.ins-form-control.is-invalid {
    border-color: #ef4444;
}
.invalid-feedback {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.4rem;
}
.form-hint {
    display: block;
    color: var(--text-muted);
    font-size: 0.85rem;
    margin-top: 0.4rem;
}
textarea.ins-form-control { resize: vertical; min-height: 120px; }

/* File Upload Area */
.file-upload-wrapper { position: relative; }
.file-input {
    position: absolute;
    width: 100%; height: 100%;
    opacity: 0; cursor: pointer; z-index: 10;
}
.file-upload-box {
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 3rem 2rem;
    text-align: center;
    background: #f8fafc;
    transition: all 0.3s ease;
}
.file-upload-box:hover,
.file-input:focus + .file-upload-box {
    border-color: var(--primary-emerald);
    background: #f0fdf4;
}
.upload-icon {
    width: 70px; height: 70px;
    margin: 0 auto 1.25rem;
    background: linear-gradient(135deg, var(--emerald-light) 0%, #a7f3d0 100%);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}
.upload-icon i { font-size: 2rem; color: var(--emerald-dark); }
.upload-primary {
    font-size: 1.1rem; font-weight: 600; color: var(--primary-navy); margin-bottom: 0.5rem;
}
.upload-secondary {
    font-size: 0.85rem; color: var(--text-muted); margin: 0;
}

/* File Preview */
.file-preview {
    display: flex; align-items: center; gap: 1.25rem;
    padding: 1.25rem;
    background: #f0fdf4;
    border-radius: 12px;
    border: 1px solid #bbf7d0;
}
.file-preview-icon {
    width: 50px; height: 50px;
    background: var(--primary-emerald); color: white;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
}
.file-preview-info { flex: 1; min-width: 0; }
.file-name {
    font-size: 0.95rem; font-weight: 600; color: var(--primary-navy);
    margin: 0 0 0.25rem 0;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.file-size { font-size: 0.85rem; color: var(--emerald-dark); margin: 0; font-weight: 500;}
.file-remove-btn {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: white; border: 1px solid #fecaca; color: #ef4444;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all 0.2s;
}
.file-remove-btn:hover { background: #ef4444; color: white; }

/* Form Actions */
.ins-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 1rem;
    margin-top: 3rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--border-color);
}
.ins-btn-primary {
    display: inline-flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, var(--primary-emerald), var(--emerald-dark));
    color: white;
    padding: 0.85rem 1.5rem;
    border-radius: 12px;
    font-weight: 700; font-size: 0.95rem;
    border: none; cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
}
.ins-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(16, 185, 129, 0.35);
}
.ins-btn-secondary {
    display: inline-flex; align-items: center; justify-content: center;
    background: white;
    color: var(--text-muted);
    padding: 0.85rem 1.5rem;
    border-radius: 12px;
    font-weight: 600; font-size: 0.95rem;
    border: 2px solid var(--border-color);
    text-decoration: none; transition: all 0.2s;
}
.ins-btn-secondary:hover {
    border-color: #cbd5e1; color: var(--primary-navy); background: #f1f5f9;
}

/* Animations */
.animate-slide-up { animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; }
.animate-fade-in { animation: fadeIn 0.5s ease-out both; }
@keyframes slideUpFade {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
@keyframes fadeIn {
    0% { opacity: 0; }
    100% { opacity: 1; }
}

@media (max-width: 768px) {
    .ins-form-card { padding: 1.5rem; }
    .ins-banner { padding: 1.75rem; }
    .ins-form-actions { flex-direction: column-reverse; }
    .ins-form-actions button, .ins-form-actions a { width: 100%; text-align: center; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file');
    const fileUploadBox = document.getElementById('fileUploadBox');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const fileRemove = document.getElementById('fileRemove');

    function formatFileSize(bytes) {
        if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return bytes + ' bytes';
    }

    if (fileInput) {
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadBox.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults (e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadBox.addEventListener(eventName, highlight, false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadBox.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            fileUploadBox.style.borderColor = 'var(--primary-emerald)';
            fileUploadBox.style.background = '#f0fdf4';
        }
        function unhighlight(e) {
            fileUploadBox.style.borderColor = '#cbd5e1';
            fileUploadBox.style.background = '#f8fafc';
        }

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileUploadBox.style.display = 'none';
                filePreview.style.display = 'flex';
            }
        });

        fileRemove.addEventListener('click', function(e) {
            e.preventDefault();
            fileInput.value = '';
            fileUploadBox.style.display = 'block';
            filePreview.style.display = 'none';
        });
    }
});
</script>
@endpush

@extends('layouts.admin')

@section('title', 'Edit Gambar Hero')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Edit Gambar Hero</h2>
                    <p class="banner-subtitle">Ubah informasi gambar atau ganti gambar yang sudah ada</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.hero-images.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        <div class="form-layout">
            <!-- Left Column: Info/Guide and Preview -->
            <div class="info-column">
                <!-- Preview Card -->
                <div class="info-card" style="margin-bottom: 1.5rem;">
                    <div class="info-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>Preview Gambar Saat Ini</h3>
                    <p>Pastikan gambar yang akan diupload memiliki resolusi yang sesuai. (Kosongkan form upload jika tidak ingin mengganti gambar).</p>
                    
                    <div class="current-image-preview mt-4">
                        <img src="{{ Str::startsWith($heroImage->image, ['http://', 'https://']) ? $heroImage->image : asset('storage/' . $heroImage->image) }}" alt="{{ $heroImage->title }}" style="width: 100%; height: auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 2px solid var(--border-color);">
                    </div>
                </div>

                <!-- Guide Card -->
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Panduan Pengisian</h3>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Rekomendasi Format</strong>
                                <span>Gunakan format WebP, JPG, atau PNG maksimal 3MB.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Posisi</strong>
                                <span>Pilih posisi di mana gambar ini ditampilkan di carousel homepage.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: The Edit Form -->
            <div class="form-column">
                <div class="data-card">
                    <form action="{{ route('admin.hero-images.update', $heroImage->id) }}" method="POST" enctype="multipart/form-data" class="modern-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-section-title">
                            <i class="fas fa-pen"></i> Update Detail
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="title">Judul Singkat (Opsional)</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-heading input-icon"></i>
                                <input type="text" id="title" name="title" class="form-control-custom @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $heroImage->title) }}">
                            </div>
                            @error('title')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="position">Posisi Tampilan <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-th-large input-icon"></i>
                                <select id="position" name="position" class="form-control-custom @error('position') is-invalid @enderror" required>
                                    @foreach($positions as $key => $label)
                                        <option value="{{ $key }}" {{ old('position', $heroImage->position) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="form-text text-muted mt-2 block" style="font-size: 0.8rem; margin-top: 0.5rem; color: var(--text-muted);">
                                * Posisi 1 (Gambar Besar), Posisi 2 (Kanan Atas), Posisi 3 (Kanan Bawah).
                            </small>
                            @error('position')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-5">
                            <label class="form-label" for="image">Ganti Gambar (Opsional)</label>
                            <div class="file-upload-wrapper">
                                <input type="file" id="image" name="image" class="file-upload-input @error('image') is-invalid @enderror" accept="image/*">
                                <div class="file-upload-display">
                                    <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                    <div class="upload-text">
                                        <strong>Pilih File</strong> untuk Mengganti Gambar
                                    </div>
                                    <div class="upload-hint">Biarkan kosong jika tidak ingin mengubah.</div>
                                    <div class="selected-file-name" id="file-name-display">Belum ada file yang dipilih</div>
                                </div>
                            </div>
                            @error('image')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-5">
                            <label class="custom-checkbox-wrapper">
                                <input type="checkbox" name="is_active" value="1" {{ $heroImage->is_active ? 'checked' : '' }} class="custom-checkbox">
                                <span class="checkbox-box">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span class="checkbox-label">Tampilkan di Halaman Depan</span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM EDIT FORM DESIGN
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
    .content-container { padding: 0 2rem; max-width: 1100px; margin: 0 auto; position: relative; z-index: 20; }
    .form-layout { display: grid; grid-template-columns: 350px 1fr; gap: 2rem; align-items: start; }

    @media (max-width: 992px) {
        .form-layout { grid-template-columns: 1fr; }
        .page-banner .d-flex { flex-direction: column; gap: 1.5rem; align-items: flex-start !important; }
    }

    /* Left Column */
    .info-card { background: white; border-radius: var(--radius-xl); padding: 2rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); }
    .info-icon {
        width: 64px; height: 64px; background: var(--primary-light); color: var(--primary-color);
        border-radius: 20px; display: flex; align-items: center; justify-content: center;
        font-size: 1.75rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.1);
    }
    .info-card h3 { color: var(--text-main); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.75rem; }
    .info-card p { color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem; }
    .info-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1.25rem; }
    .info-list li { display: flex; gap: 1rem; align-items: flex-start; }
    .info-list i { margin-top: 0.25rem; font-size: 1.1rem; color: var(--primary-color); }
    .info-list strong { display: block; color: var(--text-main); font-size: 0.95rem; margin-bottom: 0.25rem; }
    .info-list span { display: block; color: var(--text-muted); font-size: 0.85rem; line-height: 1.4; }

    /* Form Card */
    .data-card { background: white; border-radius: var(--radius-xl); padding: 2.5rem; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
    .form-section-title {
        color: var(--text-main); font-weight: 700; font-size: 1.1rem; margin-bottom: 1.5rem;
        padding-bottom: 0.75rem; border-bottom: 2px solid var(--border-color); display: flex; align-items: center; gap: 0.75rem;
    }
    .form-section-title i { color: var(--primary-color); }
    .mb-4 { margin-bottom: 1.5rem; } .mb-5 { margin-bottom: 2.5rem; }
    .form-label { display: block; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; font-size: 0.95rem; }
    .required { color: #ef4444; }

    .input-icon-wrapper { position: relative; display: flex; align-items: center; }
    .input-icon { position: absolute; left: 1.25rem; color: #94a3b8; font-size: 1.1rem; transition: color 0.3s; pointer-events: none; }
    .form-control-custom {
        width: 100%; padding: 1rem 1.25rem 1rem 3.25rem; font-size: 1rem; color: var(--text-main);
        background-color: #f8fafc; border: 2px solid transparent; border-radius: var(--radius-lg);
        transition: all 0.3s; box-sizing: border-box;
    }
    select.form-control-custom { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 1.25rem center; background-size: 16px 12px; }
    .form-control-custom:focus { outline: none; background-color: white; border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    .form-control-custom:focus + .input-icon, .input-icon-wrapper:focus-within .input-icon { color: var(--primary-color); }
    .form-control-custom.is-invalid { border-color: #ef4444; background-color: #fef2f2; }
    .invalid-feedback { color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.35rem; }

    /* File Upload */
    .file-upload-wrapper {
        position: relative; width: 100%; height: 140px; border: 2px dashed var(--border-color);
        border-radius: var(--radius-lg); background-color: #f8fafc; transition: all 0.3s ease; overflow: hidden;
    }
    .file-upload-wrapper:hover { border-color: var(--primary-color); background-color: rgba(79, 70, 229, 0.02); }
    .file-upload-input { position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer; z-index: 10; }
    .file-upload-display { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; padding: 1rem; text-align: center; }
    .upload-icon { font-size: 2rem; color: var(--text-muted); margin-bottom: 0.5rem; transition: color 0.3s; }
    .file-upload-wrapper:hover .upload-icon { color: var(--primary-color); }
    .upload-text { font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem; }
    .upload-text strong { color: var(--primary-color); }
    .upload-hint { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; }
    .selected-file-name { font-size: 0.85rem; color: var(--primary-color); font-weight: 600; background: var(--primary-light); padding: 0.2rem 0.8rem; border-radius: 20px; display: none; max-width: 90%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Custom Checkbox */
    .custom-checkbox-wrapper { display: inline-flex; align-items: center; cursor: pointer; gap: 0.75rem; }
    .custom-checkbox { display: none; }
    .checkbox-box { width: 24px; height: 24px; border: 2px solid var(--border-color); border-radius: 6px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; background: white; }
    .checkbox-box i { color: white; font-size: 0.8rem; opacity: 0; transform: scale(0.5); transition: all 0.2s; }
    .custom-checkbox:checked + .checkbox-box { background: var(--primary-color); border-color: var(--primary-color); }
    .custom-checkbox:checked + .checkbox-box i { opacity: 1; transform: scale(1); }
    .checkbox-label { font-weight: 500; color: var(--text-main); }

    .form-actions { display: flex; justify-content: flex-end; padding-top: 1.5rem; border-top: 1px solid var(--border-color); }
    .btn-submit { background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%); color: white; border: none; padding: 1rem 2rem; font-size: 1rem; font-weight: 600; border-radius: var(--radius-lg); cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4); }
    
    .info-card, .data-card { animation: slideUp 0.5s ease-out forwards; }
    .data-card { animation-delay: 0.1s; opacity: 0; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file yang dipilih';
        var displayElement = document.getElementById('file-name-display');
        if (e.target.files[0]) {
            displayElement.textContent = fileName;
            displayElement.style.display = 'inline-block';
        } else {
            displayElement.style.display = 'none';
        }
    });
</script>
@endpush

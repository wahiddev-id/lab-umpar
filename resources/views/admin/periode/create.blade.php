@extends('layouts.admin')

@section('title', 'Tambah Periode Pendaftaran')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Tambah Periode Baru</h2>
                    <p class="banner-subtitle">Buka periode pendaftaran baru untuk praktikum dan tentukan jadwalnya.</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.periode.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        <div class="form-layout">
            <!-- Left Column: Info/Guide -->
            <div class="info-column">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <h3>Panduan Pengisian</h3>
                    <p>Format pengaturan jadwal yang akan menjadi acuan seluruh aktivitas administrasi pendaftaran.</p>
                    
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Tahun Akademik & Semester</strong>
                                <span>Pastikan penulisan tahun akademik konsisten (contoh: 2024/2025) dan tentukan semesternya.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Praktikum Ke-</strong>
                                <span>Tentukan urutan pelaksanaan praktikum (misal: 1, 2, atau 3).</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Jadwal & Status Aktif</strong>
                                <span>Bila Periode baru "Diaktifkan", maka <strong>periode lain akan otomatis nonaktif</strong>.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: The Create Form -->
            <div class="form-column">
                <div class="data-card">
                    <form action="{{ route('admin.periode.store') }}" method="POST" class="modern-form">
                        @csrf
                        
                        <div class="form-section-title">
                            <i class="fas fa-edit"></i> Detail Periode Pendaftaran
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label">Tahun Akademik <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-graduation-cap input-icon"></i>
                                <input type="text" name="tahun_akademik" class="form-control-custom @error('tahun_akademik') is-invalid @enderror" 
                                       value="{{ old('tahun_akademik') }}" placeholder="Contoh: 2024/2025" required>
                            </div>
                            @error('tahun_akademik')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row grid-2-columns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group mb-4">
                                <label class="form-label">Semester <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-layer-group input-icon"></i>
                                    <select name="semester" class="form-control-custom @error('semester') is-invalid @enderror" required>
                                        <option value="">-- Pilih Semester --</option>
                                        <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                        <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                                    </select>
                                </div>
                                @error('semester')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Praktikum Ke <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-list-ol input-icon"></i>
                                    <input type="number" name="praktikum_ke" class="form-control-custom @error('praktikum_ke') is-invalid @enderror" 
                                           value="{{ old('praktikum_ke') }}" min="1" placeholder="Contoh: 1" required>
                                </div>
                                @error('praktikum_ke')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row grid-2-columns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group mb-4">
                                <label class="form-label">Tanggal Mulai <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-calendar-play input-icon"></i>
                                    <input type="date" name="tanggal_awal" class="form-control-custom @error('tanggal_awal') is-invalid @enderror" 
                                           value="{{ old('tanggal_awal') }}" required>
                                </div>
                                @error('tanggal_awal')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Tanggal Selesai <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-calendar-check input-icon"></i>
                                    <input type="date" name="tanggal_akhir" class="form-control-custom @error('tanggal_akhir') is-invalid @enderror" 
                                           value="{{ old('tanggal_akhir') }}" required>
                                </div>
                                @error('tanggal_akhir')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group mb-5 mt-3 pt-3" style="border-top: 1px dashed var(--border-color);">
                            <label class="custom-checkbox-wrapper">
                                <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif') ? 'checked' : '' }} class="custom-checkbox">
                                <span class="checkbox-box">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span class="checkbox-label" style="font-weight: 700; color: var(--primary-color);">Aktifkan Periode Ini</span>
                            </label>
                            <p class="form-text text-muted mt-2" style="font-size: 0.85rem; color: var(--text-muted); padding-left: 2rem;">
                                Jika dicentang, sistem akan menutup semua periode lama dan menjadikan periode ini sebagai yang berjalan.
                            </p>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Simpan Periode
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
       PREMIUM CREATE FORM DESIGN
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
        .grid-2-columns { grid-template-columns: 1fr !important; gap: 0 !important; }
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
    input[type="date"].form-control-custom::-webkit-calendar-picker-indicator { cursor: pointer; opacity: 0.6; transition: 0.3s; }
    input[type="date"].form-control-custom::-webkit-calendar-picker-indicator:hover { opacity: 1; }
    .form-control-custom:focus { outline: none; background-color: white; border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    .form-control-custom:focus + .input-icon, .input-icon-wrapper:focus-within .input-icon { color: var(--primary-color); }
    .form-control-custom.is-invalid { border-color: #ef4444; background-color: #fef2f2; }
    .invalid-feedback { color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.35rem; }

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

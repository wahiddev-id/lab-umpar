@extends('layouts.admin')

@section('title', 'Edit Data Instruktur')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Edit Profil Instruktur</h2>
                    <p class="banner-subtitle">Perbarui informasi dan kredensial akun instruktur</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.instruktur.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        <div class="form-layout">
            <!-- Left Column: Info/Guide & Current Profile -->
            <div class="info-column">
                <div class="info-card mb-4" style="text-align: center; padding-bottom: 2rem;">
                    <!-- Profil Ringkas -->
                    <div style="width: 100px; height: 100px; margin: 0 auto 1.5rem auto; border-radius: 25%; background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: 800; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4); border: 4px solid white;">
                        @if(isset($instruktur->avatar) && $instruktur->avatar)
                            <img src="{{ asset('storage/' . $instruktur->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
                        @else
                            {{ substr($instruktur->nama ?? 'U', 0, 1) }}
                        @endif
                    </div>
                    <h3 style="margin-bottom: 0.25rem;">{{ $instruktur->nama }}</h3>
                    <p style="margin-bottom: 0; display: inline-block; background: #f1f5f9; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; color: var(--text-muted);"><i class="fas fa-at"></i> {{ $instruktur->username }}</p>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h3>Pedoman Pembaruan</h3>
                    <p>Ubah bagian data yang diperlukan saja. Berikut panduan ringkas ringkas saat mengedit:</p>
                    
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Ubah Informasi</strong>
                                <span>Perbarui nama atau kontak jika terjadi kesalahan pada saat pendaftaran awal.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Reset Password Pribadi</strong>
                                <span>Biarkan kolom password <strong>kosong</strong> jika Anda tidak berniat mereset kata sandi instruktur ini.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: The Edit Form -->
            <div class="form-column">
                <div class="data-card">
                    <form action="{{ route('admin.instruktur.update', $instruktur) }}" method="POST" class="modern-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-section-title">
                            <i class="fas fa-user-circle"></i> Identitas & Profil
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="username">Username Login <span class="required">*</span></label>
                            <div class="input-icon-wrapper" id="username-wrapper">
                                <i class="fas fa-at input-icon"></i>
                                <input type="text" id="username" name="username" class="form-control-custom @error('username') is-invalid @enderror" 
                                       value="{{ old('username', $instruktur->username) }}" placeholder="Contoh: agus_setiawan" required>
                            </div>
                            @error('username')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="nama">Nama Lengkap & Gelar <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-id-badge input-icon"></i>
                                <input type="text" id="nama" name="nama" class="form-control-custom @error('nama') is-invalid @enderror" 
                                       value="{{ old('nama', $instruktur->nama) }}" placeholder="Contoh: Agus Setiawan, S.Kom., M.T." required>
                            </div>
                            @error('nama')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section-title mt-5">
                            <i class="fas fa-address-book"></i> Kontak & Komunikasi
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="email">Alamat Email <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" class="form-control-custom @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $instruktur->email) }}" placeholder="instruktur@kampus.ac.id" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="no_hp_wa">No. WhatsApp <span class="optional">(Opsional)</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fab fa-whatsapp input-icon" style="color: #25D366;"></i>
                                <input type="text" id="no_hp_wa" name="no_hp_wa" class="form-control-custom @error('no_hp_wa') is-invalid @enderror" 
                                       value="{{ old('no_hp_wa', $instruktur->no_hp_wa) }}" placeholder="Contoh: 081234567890">
                            </div>
                            @error('no_hp_wa')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section-title mt-5">
                            <i class="fas fa-shield-alt"></i> Pembaruan Password
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="password">Password Baru <span class="optional">(Opsional)</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-key input-icon"></i>
                                <input type="password" id="password" name="password" class="form-control-custom @error('password') is-invalid @enderror" 
                                       placeholder="Kosongkan jika tidak ingin mengubah">
                            </div>
                            @error('password')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-5">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password Baru <span class="optional">(Opsional)</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-check-double input-icon"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control-custom" 
                                       placeholder="Ulangi password baru di atas jika mengubah">
                            </div>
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

    .main-content-wrapper {
        padding: 0 0 2rem 0;
    }

    /* Banner Styles */
    .page-banner {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        padding: 3rem 2rem 5rem 2rem;
        border-radius: 0 0 2rem 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: -3rem;
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }

    .banner-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z" fill="%23ffffff" fill-opacity="0.05" fill-rule="evenodd"/%3E%3C/svg%3E');
    }

    .banner-title {
        color: white;
        font-size: 2rem;
        font-weight: 800;
        margin: 0 0 0.5rem 0;
        letter-spacing: -0.025em;
    }

    .banner-subtitle {
        color: var(--primary-light);
        font-size: 1rem;
        margin: 0;
        opacity: 0.9;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 0.75rem 1.25rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        backdrop-filter: blur(4px);
        transition: all 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-back:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-2px);
    }

    /* Layout */
    .content-container {
        padding: 0 2rem;
        max-width: 1100px;
        margin: 0 auto;
        position: relative;
        z-index: 20;
    }

    .form-layout {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
        align-items: start;
    }

    @media (max-width: 992px) {
        .form-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Left Column */
    .info-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 2rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }

    .info-icon {
        width: 64px;
        height: 64px;
        background: var(--primary-light);
        color: var(--primary-color);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.1);
    }

    .info-card h3 {
        color: var(--text-main);
        font-weight: 700;
        font-size: 1.25rem;
        margin-bottom: 0.75rem;
    }

    .info-card p {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .info-list li {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }

    .info-list i {
        margin-top: 0.25rem;
        font-size: 1.1rem;
    }

    .info-list strong {
        display: block;
        color: var(--text-main);
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
    }

    .info-list span {
        display: block;
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.4;
    }

    /* Right Column - Form */
    .data-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 2.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .form-section-title {
        color: var(--text-main);
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-section-title i {
        color: var(--primary-color);
    }

    .mb-4 { margin-bottom: 1.5rem; }
    .mb-5 { margin-bottom: 2.5rem; }
    .mt-5 { margin-top: 2rem; }

    .form-label {
        display: block;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .required { color: #ef4444; }
    .optional { color: var(--text-muted); font-size: 0.8rem; font-weight: normal; margin-left: 0.25rem; }

    /* Modern Inputs */
    .input-icon-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 1.25rem;
        color: #94a3b8;
        font-size: 1.1rem;
        transition: color 0.3s;
    }

    .form-control-custom {
        width: 100%;
        padding: 1rem 1.25rem 1rem 3.25rem;
        font-size: 1rem;
        color: var(--text-main);
        background-color: #f8fafc;
        border: 2px solid transparent;
        border-radius: var(--radius-lg);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-sizing: border-box;
    }

    .form-control-custom:focus {
        outline: none;
        background-color: white;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .form-control-custom:focus + .input-icon,
    .input-icon-wrapper:focus-within .input-icon {
        color: var(--primary-color);
    }

    .form-control-custom.is-invalid {
        border-color: #ef4444;
        background-color: #fef2f2;
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Submit Button */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%);
        color: white;
        border: none;
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: var(--radius-lg);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4);
    }

    /* Animations */
    .info-card, .data-card {
        animation: slideUp 0.5s ease-out forwards;
    }

    .data-card {
        animation-delay: 0.1s;
        opacity: 0;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

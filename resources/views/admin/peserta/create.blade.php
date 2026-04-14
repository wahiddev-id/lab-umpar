@extends('layouts.admin')

@section('title', 'Tambah Data Peserta')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Tambah Peserta Baru</h2>
                    <p class="banner-subtitle">Daftarkan mahasiswa baru ke dalam sistem laboratorium</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.peserta.index') }}" class="btn-back">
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
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Informasi Pendaftaran</h3>
                    <p>Silakan isi data identitas mahasiswa dengan lengkap dan benar sesuai dengan data akademik.</p>
                    
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-check-circle text-primary"></i>
                            <div>
                                <strong>NIM & Nama</strong>
                                <span>Pastikan sesuai dengan Kartu Tanda Mahasiswa (KTM).</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-primary"></i>
                            <div>
                                <strong>Nomor WhatsApp</strong>
                                <span>Gunakan format yang benar (contoh: 0812...) agar mudah dihubungi oleh instruktur.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-primary"></i>
                            <div>
                                <strong>Pilihan Kelas & Praktikum</strong>
                                <span>Pilih Praktikum yang sedang aktif agar data otomatis masuk ke tabel peserta yang sah.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: The Form -->
            <div class="form-column">
                <div class="data-card">
                    <form action="{{ route('admin.peserta.store') }}" method="POST" class="modern-form">
                        @csrf
                        
                        <div class="form-section-title">
                            <i class="fas fa-id-card-clip"></i> Data Identitas
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="nim">NIM Mahasiswa <span class="required">*</span></label>
                            <div class="input-icon-wrapper" id="nim-wrapper">
                                <i class="fas fa-hashtag input-icon"></i>
                                <input type="text" id="nim" name="nim" class="form-control-custom @error('nim') is-invalid @enderror" 
                                       value="{{ old('nim') }}" placeholder="Masukkan 9 digit NIM" required autofocus maxlength="9">
                                <!-- Validation Checkmark (Injected via JS) -->
                            </div>
                            @error('nim')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="nama">Nama Lengkap <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="nama" name="nama" class="form-control-custom @error('nama') is-invalid @enderror" 
                                       value="{{ old('nama') }}" placeholder="Nama lengkap sesuai KTM/KTP" required>
                            </div>
                            @error('nama')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section-title mt-5">
                            <i class="fas fa-calendar-alt"></i> Penempatan Praktikum
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="periode_id">Periode Praktikum <span class="required">*</span></label>
                            <div class="input-icon-wrapper custom-select-wrapper">
                                <i class="fas fa-clock input-icon"></i>
                                <select id="periode_id" name="periode_id" class="form-control-custom @error('periode_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Periode Praktikum --</option>
                                    @foreach($activePeriods as $periode)
                                        <option value="{{ $periode->id }}" {{ old('periode_id') == $periode->id ? 'selected' : '' }}>
                                            Praktikum ke-{{ $periode->praktikum_ke }} ({{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->format('d M Y') }})
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-caret"></i>
                            </div>
                            @error('periode_id')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label" for="kelas_id">Pilih Kelas <span class="optional">(Opsional)</span></label>
                            <div class="input-icon-wrapper custom-select-wrapper">
                                <i class="fas fa-layer-group input-icon"></i>
                                <select id="kelas_id" name="kelas_id" class="form-control-custom @error('kelas_id') is-invalid @enderror">
                                    <option value="">-- Kosongkan Jika Belum Tahu --</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-caret"></i>
                            </div>
                            @error('kelas_id')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section-title mt-5">
                            <i class="fas fa-address-book"></i> Info Kontak
                        </div>

                        <div class="form-group mb-5">
                            <label class="form-label" for="no_hp_wa">No. WhatsApp <span class="optional">(Opsional)</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fab fa-whatsapp input-icon" style="color: #25D366;"></i>
                                <input type="text" id="no_hp_wa" name="no_hp_wa" class="form-control-custom @error('no_hp_wa') is-invalid @enderror" 
                                       value="{{ old('no_hp_wa') }}" placeholder="Contoh: 081234567890">
                            </div>
                            @error('no_hp_wa')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i> Simpan Data Peserta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nimInput = document.getElementById('nim');
        const nimWrapper = document.getElementById('nim-wrapper');
        
        // Create the valid checkmark icon
        const checkIcon = document.createElement('i');
        checkIcon.className = 'fas fa-check-circle valid-indicator';
        checkIcon.style.display = 'none'; // hidden by default
        nimWrapper.appendChild(checkIcon);

        function validateNim() {
            // Remove non-numeric characters automatically
            let val = nimInput.value.replace(/\D/g, '');
            nimInput.value = val;
            
            // Show checkmark if exactly 9 digits
            if (val.length === 9) {
                checkIcon.style.display = 'block';
                nimInput.style.borderColor = '#10b981'; // green border
                nimInput.style.paddingRight = '3rem'; // make room for icon
            } else {
                checkIcon.style.display = 'none';
                nimInput.style.borderColor = ''; // reset border
            }
        }

        // Run validation on typing and initial load (if validation failed but old value exists)
        nimInput.addEventListener('input', validateNim);
        if (nimInput.value) validateNim();
    });
</script>
@endpush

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
        padding: 1rem 1.25rem 1rem 3rem;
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

    /* Valid Indicator Icon */
    .valid-indicator {
        position: absolute;
        right: 1.25rem;
        color: #10b981; /* Emerald 500 */
        font-size: 1.1rem;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        animation: popIn 0.3s forwards;
    }

    @keyframes popIn {
        0% { transform: scale(0); opacity: 0; }
        80% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Custom Select */
    .custom-select-wrapper {
        position: relative;
    }

    select.form-control-custom {
        appearance: none;
        cursor: pointer;
        padding-right: 3rem;
    }

    .select-caret {
        position: absolute;
        right: 1.25rem;
        color: #94a3b8;
        pointer-events: none;
        transition: transform 0.3s;
    }

    .custom-select-wrapper:focus-within .select-caret {
        transform: rotate(180deg);
        color: var(--primary-color);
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

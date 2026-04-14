@extends('layouts.admin')

@section('title', 'Edit Jadwal Praktikum')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Edit Jadwal Praktikum</h2>
                    <p class="banner-subtitle">Perbarui informasi jadwal, alokasi instruktur, atau pindahkan ruangan praktikum.</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.jadwal.index') }}" class="btn-back">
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
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Panduan Edit Jadwal</h3>
                    <p>Perubahan jadwal dapat memengaruhi mahasiswa yang telah mendaftar. Lakukan penyesuaian dengan hati-hati.</p>
                    
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-exclamation-triangle text-primary"></i>
                            <div>
                                <strong>Perubahan Signifikan</strong>
                                <span>Mengubah hari atau jam berlaku untuk seluruh peserta di kelas ini. Informasikan perubahan jika perlu.</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-info-circle text-primary"></i>
                            <div>
                                <strong>Instruktur Pengganti</strong>
                                <span>Jika ada pergantian instruktur darurat, Anda bisa mengubah alokasinya di sini.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: The Edit Form -->
            <div class="form-column">
                <div class="data-card">
                    <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" class="modern-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-section-title">
                            <i class="fas fa-clipboard-list"></i> Informasi Dasar Praktikum
                        </div>

                        <div class="form-row grid-2-columns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group mb-4">
                                <label class="form-label">Periode <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-business-time input-icon"></i>
                                    <select name="periode_id" class="form-control-custom @error('periode_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Periode --</option>
                                        @foreach($periode as $p)
                                            <option value="{{ $p->id }}" 
                                                    data-praktikum-ke="{{ $p->praktikum_ke }}" 
                                                    {{ old('periode_id', $jadwal->periode_id) == $p->id ? 'selected' : '' }}>
                                                {{ $p->tahun_akademik }} - {{ $p->semester }} (Ke-{{ $p->praktikum_ke_romawi }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('periode_id')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Praktikum <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-flask input-icon"></i>
                                    <select name="praktikum_id" class="form-control-custom @error('praktikum_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Praktikum --</option>
                                        @foreach($praktikum as $p)
                                            <option value="{{ $p->id }}" 
                                                    data-praktikum-ke="{{ $p->praktikum_ke }}" 
                                                    {{ old('praktikum_id', $jadwal->praktikum_id) == $p->id ? 'selected' : '' }}>
                                                {{ $p->nama_praktikum }} (Ke-{{ $p->praktikum_ke }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('praktikum_id')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label">Mata Kuliah <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-book-open input-icon"></i>
                                <input type="text" name="mata_kuliah" class="form-control-custom @error('mata_kuliah') is-invalid @enderror" 
                                       value="{{ old('mata_kuliah', $jadwal->mata_kuliah) }}" placeholder="Contoh: Basis Data 1" required>
                            </div>
                            @error('mata_kuliah')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row grid-2-columns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div class="form-group mb-4">
                                <label class="form-label">Kelas <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-users input-icon"></i>
                                    <select name="kelas_id" class="form-control-custom @error('kelas_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id }}" {{ old('kelas_id', $jadwal->kelas_id) == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kelas_id')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Instruktur <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-chalkboard-teacher input-icon"></i>
                                    <select name="instruktur_id" class="form-control-custom @error('instruktur_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Instruktur --</option>
                                        @foreach($instruktur as $i)
                                            <option value="{{ $i->id }}" {{ old('instruktur_id', $jadwal->instruktur_id) == $i->id ? 'selected' : '' }}>
                                                {{ $i->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('instruktur_id')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-section-title mt-2 pt-2" style="border-top: 1px dashed var(--border-color);">
                            <i class="fas fa-clock"></i> Waktu dan Tempat
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label">Ruangan / Laboratorium <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-door-open input-icon"></i>
                                <select name="ruangan_id" class="form-control-custom @error('ruangan_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Ruangan --</option>
                                    @foreach($ruangan as $r)
                                        <option value="{{ $r->id }}" {{ old('ruangan_id', $jadwal->ruangan_id) == $r->id ? 'selected' : '' }}>
                                            {{ $r->nama_ruangan }} (Ruang {{ $r->kode_ruangan }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('ruangan_id')
                                <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row grid-3-columns" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                            <div class="form-group mb-5">
                                <label class="form-label">Hari <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-calendar-day input-icon"></i>
                                    <select name="hari" class="form-control-custom @error('hari') is-invalid @enderror" required style="padding-left: 2.8rem;">
                                        <option value="">-- Hari --</option>
                                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                            <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('hari')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-5">
                                <label class="form-label">Jam Mulai <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="far fa-clock input-icon"></i>
                                    <input type="time" name="jam_mulai" class="form-control-custom @error('jam_mulai') is-invalid @enderror" 
                                           value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}" required style="padding-left: 2.8rem;">
                                </div>
                                @error('jam_mulai')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-5">
                                <label class="form-label">Jam Selesai <span class="required">*</span></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-stopwatch input-icon"></i>
                                    <input type="time" name="jam_selesai" class="form-control-custom @error('jam_selesai') is-invalid @enderror" 
                                           value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}" required style="padding-left: 2.8rem;">
                                </div>
                                @error('jam_selesai')
                                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('admin.jadwal.index') }}" class="btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const periodeSelect = document.querySelector('select[name="periode_id"]');
        const praktikumSelect = document.querySelector('select[name="praktikum_id"]');
        
        // Simpan praktikum terpilih yang asli
        const originalPraktikumId = "{{ old('praktikum_id', $jadwal->praktikum_id) }}";
        
        function filterPraktikum() {
            const selectedPeriode = periodeSelect.options[periodeSelect.selectedIndex];
            if (!selectedPeriode || !selectedPeriode.value) return;

            const targetKe = selectedPeriode.getAttribute('data-praktikum-ke');
            
            let matchFound = false;
            let matches = [];
            let allOptions = Array.from(praktikumSelect.options).filter(opt => opt.value !== '');

            allOptions.forEach(opt => {
                const optKe = opt.getAttribute('data-praktikum-ke');
                if (targetKe && targetKe !== '-' && optKe == targetKe) {
                    matches.push(opt);
                }
            });

            const showAll = matches.length === 0;

            allOptions.forEach(opt => {
                const optKe = opt.getAttribute('data-praktikum-ke');
                
                if (showAll) {
                    opt.style.display = '';
                } else {
                    if (optKe == targetKe) {
                        opt.style.display = '';
                        // Cek jika ID opsi ini sama dengan yg dipilih sebelumnya
                        if (opt.value == originalPraktikumId) {
                            matchFound = true;
                        }
                    } else {
                        opt.style.display = 'none';
                    }
                }
            });

            // Set nilai praktikum jika original terpilih dan valid, atau ambil nilai awal dari filter
            if(!showAll && !matchFound && matches.length > 0 && praktikumSelect.value !== originalPraktikumId) {
                praktikumSelect.value = matches[0].value;
            } else if (matchFound) {
                praktikumSelect.value = originalPraktikumId;
            }
        }

        if(periodeSelect) {
            periodeSelect.addEventListener('change', function() {
                // reset saat diubah secara manual
                praktikumSelect.value = '';
                filterPraktikum();
            });
            // Run on load
            filterPraktikum();
        }
    });
</script>
@endpush

@push('styles')
<style>
    /* ========================================================
       PREMIUM EDIT FORM DESIGN (JADWAL - INDIGO)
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
        .grid-2-columns, .grid-3-columns { grid-template-columns: 1fr !important; gap: 0 !important; }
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
        width: 100%; padding: 1rem 1.25rem 1rem 3.25rem; font-size: 0.95rem; color: var(--text-main);
        background-color: #f8fafc; border: 2px solid transparent; border-radius: var(--radius-lg);
        transition: all 0.3s; box-sizing: border-box;
    }
    select.form-control-custom { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 1.25rem center; background-size: 16px 12px; }
    input[type="time"].form-control-custom::-webkit-calendar-picker-indicator { cursor: pointer; opacity: 0.6; transition: 0.3s; }
    input[type="time"].form-control-custom::-webkit-calendar-picker-indicator:hover { opacity: 1; }
    .form-control-custom:focus { outline: none; background-color: white; border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    .form-control-custom:focus + .input-icon, .input-icon-wrapper:focus-within .input-icon { color: var(--primary-color); }
    .form-control-custom.is-invalid { border-color: #ef4444; background-color: #fef2f2; }
    .invalid-feedback { color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.35rem; }

    .form-actions { display: flex; justify-content: flex-end; padding-top: 1.5rem; border-top: 1px solid var(--border-color); gap: 0.75rem; }
    .btn-cancel { background: white; color: var(--text-muted); border: 1px solid var(--border-color); padding: 1rem 2rem; font-size: 1rem; font-weight: 600; border-radius: var(--radius-lg); cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.2s; text-decoration: none; }
    .btn-cancel:hover { background: #f1f5f9; color: var(--text-main); }
    .btn-submit { background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%); color: white; border: none; padding: 1rem 2rem; font-size: 1rem; font-weight: 600; border-radius: var(--radius-lg); cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4); }
    
    .info-card, .data-card { animation: slideUp 0.5s ease-out forwards; }
    .data-card { animation-delay: 0.1s; opacity: 0; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

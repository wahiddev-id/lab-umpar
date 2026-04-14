@extends('layouts.instruktur')

@section('title', 'Input Nilai')

@section('content')
<div class="ins-dashboard">

    {{-- Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-edit ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-edit"></i>
                Input Nilai Praktikum
            </h2>
            <p class="ins-header-subtitle">
                {{ $jadwal->mata_kuliah ?? '-' }} • 
                {{ $jadwal->praktikum->nama_praktikum ?? '-' }} 
                (Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }})
            </p>
        </div>
    </div>

    {{-- Formulir Input Nilai --}}
    <form action="{{ route('instruktur.nilai.update', $jadwal) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="ins-card">
            <div class="ins-card-header">
                <h3 class="ins-card-title">
                    <i class="fas fa-users" style="color: #059669;"></i>
                    Daftar Peserta ({{ $pendaftaran->count() }} Mahasiswa)
                </h3>
            </div>

            <div class="ins-card-body">
                @if($pendaftaran->count() > 0)
                <div class="ins-student-list">
                    @foreach($pendaftaran as $index => $p)
                    <div class="ins-student-row">
                        <div class="ins-student-left">
                            <div class="ins-student-number">{{ $index + 1 }}</div>
                            <div class="ins-student-avatar">
                                @if(isset($p->peserta->user->avatar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->peserta->user->avatar))
                                    <img src="{{ asset('storage/' . $p->peserta->user->avatar) }}" alt="Foto Profil {{ $p->peserta->nama }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                @else
                                    {{ strtoupper(substr($p->peserta->nama ?? 'P', 0, 1)) }}
                                @endif
                            </div>
                            <div class="ins-student-details">
                                <h4>{{ $p->peserta->nama ?? '-' }}</h4>
                                <span>{{ $p->peserta->nim ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="ins-student-right" style="flex-wrap: wrap;">
                            <input type="hidden" name="nilai[{{ $index }}][pendaftaran_id]" value="{{ $p->id }}">
                            
                            @foreach($jadwal->komponenPenilaian as $kIdx => $komp)
                                @php
                                    $nk = $p->nilaiKomponen->where('komponen_id', $komp->id)->first();
                                @endphp
                                <div class="ins-input-group ins-input-nilai">
                                    <label title="{{ $komp->nama }}">{{ \Illuminate\Support\Str::limit($komp->nama, 12) }} ({{rtrim(rtrim((string)$komp->bobot, '0'), '.')}}%)</label>
                                    <input type="number" name="nilai[{{ $index }}][komponen][{{ $komp->id }}]" 
                                           value="{{ $nk && $nk->nilai !== null ? rtrim(rtrim(number_format($nk->nilai, 2), '0'), '.') : '' }}"
                                           min="0" max="100" step="0.01"
                                           placeholder="0-100" class="ins-form-control ins-score-input input-komponen-{{$index}}"
                                           data-bobot="{{ $komp->bobot }}"
                                           oninput="kalkulasiTotal({{$index}})"
                                           tabindex="{{ ($index * 10) + $kIdx + 1 }}">
                                </div>
                            @endforeach
                            <div class="ins-input-group ins-input-nilai">
                                <label>Total (Auto)</label>
                                <input type="text" class="ins-form-control ins-score-input total-auto-{{$index}}" 
                                       value="{{ $p->nilai && $p->nilai->nilai_akhir !== null ? rtrim(rtrim(number_format($p->nilai->nilai_akhir, 2), '0'), '.') : '-' }}" disabled
                                       style="background: #f1f5f9; color: #0f172a; border-color: #cbd5e1;">
                            </div>
                            
                            <div class="ins-input-group ins-input-catatan" style="flex: 1 1 100%;">
                                <label>Catatan (Opsional)</label>
                                <input type="text" name="nilai[{{ $index }}][catatan]" 
                                       value="{{ $p->nilai->catatan ?? '' }}"
                                       placeholder="Tambahkan catatan..." class="ins-form-control"
                                       tabindex="{{ ($index * 10) + 9 }}">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="ins-empty-state">
                    <div class="ins-empty-icon">
                        <i class="fas fa-users-slash"></i>
                    </div>
                    <h4>Belum Ada Peserta</h4>
                    <p>Tidak ada mahasiswa yang terdaftar atau diterima (Acc) pada jadwal kelas ini.</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Baris Aksi (Tombol Simpan & Kembali) --}}
        <div class="ins-action-bar">
            <a href="{{ route('instruktur.nilai.index') }}" class="ins-btn-outline-slate" tabindex="{{ ($pendaftaran->count() * 2) + 2 }}">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            @if($pendaftaran->count() > 0)
            <button type="submit" class="ins-btn-action-green" tabindex="{{ ($pendaftaran->count() * 2) + 1 }}">
                <i class="fas fa-save"></i>
                Simpan Penilaian
            </button>
            @endif
        </div>
    </form>

</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       INSTRUKTUR NILAI EDIT — EMERALD GREEN NAVY-TEAL
       =================================================== */

    .ins-dashboard {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* -------- HEADER HALAMAN -------- */
    .ins-page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2rem 2.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
        border: 1px solid #059669;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.25);
    }

    .ins-page-header::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
        z-index: 1;
    }

    .ins-page-header::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
        background-size: 20px 20px;
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-watermark {
        position: absolute;
        right: 5%;
        bottom: -20%;
        font-size: 14rem;
        color: rgba(255, 255, 255, 0.08);
        transform: rotate(15deg);
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-content {
        position: relative;
        z-index: 2;
    }

    .ins-header-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ins-header-title i {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.6rem;
        border-radius: 12px;
        font-size: 1.35rem;
        backdrop-filter: blur(4px);
    }

    .ins-header-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 500;
        background: rgba(0, 0, 0, 0.15);
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        display: inline-block;
    }

    /* -------- KARTU UTAMA -------- */
    .ins-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .ins-card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
    }

    .ins-card-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .ins-card-body {
        padding: 1.5rem;
        background: #f8fafc;
    }

    /* -------- DAFTAR PESERTA -------- */
    .ins-student-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .ins-student-row {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        transition: all 0.2s;
    }

    .ins-student-row:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }

    /* Bagian Kiri (Info Mahasiswa) */
    .ins-student-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
        min-width: 0;
    }

    .ins-student-number {
        width: 36px;
        height: 36px;
        background: #f1f5f9;
        color: #64748b;
        font-weight: 700;
        font-size: 0.85rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ins-student-avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: 800;
        font-size: 1.2rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }

    .ins-student-details {
        min-width: 0;
    }

    .ins-student-details h4 {
        margin: 0 0 0.25rem 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ins-student-details span {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
        background: #f1f5f9;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
    }

    /* Bagian Kanan (Input Nilai) */
    .ins-student-right {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex: 1.5;
    }

    .ins-input-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .ins-input-group label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ins-input-nilai {
        width: 120px;
        flex-shrink: 0;
    }

    .ins-input-catatan {
        flex: 1;
    }

    .ins-form-control {
        width: 100%;
        padding: 0.65rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        color: #1e293b;
        background: #ffffff;
        transition: all 0.2s;
        font-family: inherit;
    }

    .ins-form-control:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
    }

    .ins-score-input {
        text-align: center;
        font-weight: 800;
        font-size: 1.1rem;
        color: #059669;
    }

    .ins-score-input::placeholder {
        color: #cbd5e1;
        font-weight: 500;
    }

    /* -------- BARIS AKSI -------- */
    .ins-action-bar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 1rem;
        padding-top: 1rem;
    }

    .ins-btn-action-green {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.8rem 1.75rem;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        border: none;
        cursor: pointer;
    }

    .ins-btn-action-green:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .ins-btn-outline-slate {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        color: #475569;
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        border: 2px solid #e2e8f0;
        cursor: pointer;
    }

    .ins-btn-outline-slate:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
    }

    /* ------- KEADAAN KOSONG -------- */
    .ins-empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 12px;
        border: 2px dashed #e2e8f0;
    }

    .ins-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #94a3b8;
    }

    .ins-empty-state h4 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 0.5rem;
    }

    .ins-empty-state p {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0 auto;
        max-width: 400px;
        line-height: 1.5;
    }

    /* -------- DESAIN RESPONSIF -------- */
    @media (max-width: 1024px) {
        .ins-student-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.5rem;
        }

        .ins-student-left, .ins-student-right {
            width: 100%;
        }

        .ins-student-right {
            padding-top: 1.5rem;
            border-top: 1px dashed #e2e8f0;
        }
    }

    @media (max-width: 640px) {
        .ins-page-header {
            padding: 1.5rem;
            border-radius: 16px;
        }

        .ins-header-title {
            font-size: 1.3rem;
        }

        .ins-header-watermark {
            font-size: 8rem;
        }

        .ins-student-right {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .ins-input-nilai {
            width: 100%;
        }

        .ins-action-bar {
            flex-direction: column-reverse; /* Membalik urutan tombol di mobile */
            gap: 1rem;
        }

        .ins-btn-action-green, .ins-btn-outline-slate {
            width: 100%;
            justify-content: center;
        }
    }
</style>
</style>

<script>
    function kalkulasiTotal(index) {
        let total = 0;
        let hasValue = false;
        
        const inputs = document.querySelectorAll('.input-komponen-' + index);
        inputs.forEach(input => {
            const val = parseFloat(input.value);
            if (!isNaN(val)) {
                hasValue = true;
                const bobot = parseFloat(input.getAttribute('data-bobot'));
                total += (val * (bobot / 100));
            }
        });
        
        const targetElement = document.querySelector('.total-auto-' + index);
        if (targetElement) {
            if (hasValue) {
                // Round to 2 decimal places and remove trailing zeros if possible
                total = Math.round(total * 100) / 100;
                targetElement.value = total;
            } else {
                targetElement.value = '-';
            }
        }
    }
</script>
@endpush


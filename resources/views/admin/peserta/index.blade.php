@extends('layouts.admin')

@section('title', 'Data Peserta')

@section('content')
<!-- Header Page -->
<div class="page-header-wrapper">
    <div class="page-header-bg"></div>
    <div class="page-header-content">
        <div class="page-title-section">
            <div class="page-title-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="page-title-text">
                <h1>Daftar Peserta</h1>
                <p>Manajemen data mahasiswa praktikum</p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.peserta.create') }}" class="btn-custom btn-primary-custom">
                <i class="fas fa-plus"></i>
                <span>Tambah Peserta</span>
            </a>
            <a href="{{ route('admin.peserta.export', request()->query()) }}" class="btn-custom btn-success-custom">
                <i class="fas fa-file-excel"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.peserta.export-pdf', request()->query()) }}" class="btn-custom btn-danger-custom">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
            
            @php
                $hasPrintFilter = request()->filled('kelas_id') || request()->filled('praktikum_id');
            @endphp
            <a href="{{ $hasPrintFilter ? route('admin.peserta.print-kartu-kontrol', request()->query()) : 'javascript:void(0)' }}" 
               class="btn-custom btn-info-custom"
               onclick="{{ !$hasPrintFilter ? 'requireFilterForPrint(event)' : '' }}">
                <i class="fas fa-print"></i>
                <span>Cetak Semua Kartu</span>
            </a>
        </div>
    </div>
</div>

<div class="content-wrapper">
    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.peserta.index') }}" method="GET" class="filter-form">
            <div class="filter-grid">
                <div class="filter-group">
                    <label for="kelas_id">
                        <div class="label-icon"><i class="fas fa-layer-group"></i></div>
                        Filter Kelas
                    </label>
                    <div class="select-wrapper">
                        <select name="kelas_id" id="kelas_id" class="filter-input" onchange="this.form.submit()">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                </div>
                
                <div class="filter-group">
                    <label for="praktikum_id">
                        <div class="label-icon"><i class="fas fa-flask"></i></div>
                        Filter Praktikum
                    </label>
                    <div class="select-wrapper">
                        <select name="praktikum_id" id="praktikum_id" class="filter-input" onchange="this.form.submit()">
                            <option value="">Semua Praktikum</option>
                            @foreach($praktikumList as $praktikum)
                                <option value="{{ $praktikum->id }}" {{ request('praktikum_id') == $praktikum->id ? 'selected' : '' }}>
                                    {{ $praktikum->praktikum_ke }} - {{ $praktikum->nama_praktikum }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                </div>
                
                <div class="filter-group">
                    <label for="search">
                        <div class="label-icon"><i class="fas fa-search"></i></div>
                        Cari Peserta
                    </label>
                    <div class="search-input-wrapper">
                        <input type="text" name="search" id="search" class="filter-input" placeholder="Cari NIM atau Nama..." value="{{ request('search') }}">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            @if(request('kelas_id') || request('praktikum_id') || request('search'))
            <div class="filter-actions">
                <a href="{{ route('admin.peserta.index') }}" class="btn-custom btn-reset">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
            </div>
            @endif
        </form>
    </div>

    {{-- Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="40%">Identitas Mahasiswa</th>
                        <th width="35%" class="text-center">Riwayat Pendaftaran</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                    <tr class="table-row-animate" style="animation-delay: {{ $index * 0.05 }}s;">
                        <td class="text-center">
                            <span class="row-number">{{ $users->firstItem() + $index }}</span>
                        </td>
                        <td class="text-left">
                            <div class="user-profile" style="justify-content: flex-start; text-align: left;">
                                @if(isset($user->avatar) && $user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar {{ $user->nama }}" class="user-avatar-img">
                                @elseif(isset($user->foto_profil) && $user->foto_profil)
                                    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar {{ $user->nama }}" class="user-avatar-img">
                                @else
                                    <div class="user-avatar">
                                        {{ substr($user->nama ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                                <div class="user-info">
                                    <div class="user-name-wrapper">
                                        <strong class="user-name marquee-text">{{ $user->nama }}</strong>
                                    </div>
                                    <span class="user-nim">{{ $user->nim }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info btn-detail-pendaftaran" 
                                    data-nama="{{ $user->nama }}" 
                                    data-pendaftaran="{{ json_encode($user->pendaftaran) }}">
                                <i class="fas fa-list-ul"></i> Lihat {{ $user->pendaftaran->count() }} Praktikum
                            </button>
                        </td>
                        <td class="text-center">
                            <div class="action-buttons">
                                @php
                                    $firstPesertaId = $user->pendaftaran->first()->peserta_id ?? null;
                                @endphp
                                @if($firstPesertaId)
                                    <a href="{{ route('admin.peserta.edit', $firstPesertaId) }}" class="action-btn btn-edit" title="Edit Identitas">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.peserta.destroy', $firstPesertaId) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-delete" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-table-state">
                                <div class="empty-icon-wrapper">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <h4>Data Mahasiswa Tidak Ditemukan</h4>
                                <p>Belum ada data mahasiswa yang terdaftar atau sesuai filter pencarian Anda.</p>
                                @if(request('kelas_id') || request('praktikum_id') || request('search'))
                                    <a href="{{ route('admin.peserta.index') }}" class="btn-custom btn-reset mt-3">
                                        <i class="fas fa-sync-alt"></i> Reset Filter
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
        <div class="pagination-container">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Custom Detail Pendaftaran Modal -->
<div class="custom-modal" id="modalDetailPendaftaran">
    <div class="custom-modal-dialog">
        <div class="custom-modal-content">
            <div class="custom-modal-header border-0 pb-0" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); padding: 1.5rem; border-radius: var(--radius-xl) var(--radius-xl) 0 0; position: relative;">
                <div class="d-flex align-items-center mb-3" style="display: flex; align-items: center;">
                    <div class="bg-white text-indigo p-2 rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <i class="fas fa-microscope fa-lg text-primary" style="color: var(--primary-color);"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-primary-dark mb-0" style="margin: 0; font-size: 1.25rem; color: var(--primary-dark); font-weight: 700;">Detail Pendaftaran Praktikum</h5>
                        <p class="text-muted mb-0 small" id="detailNamaMahasiswa" style="margin: 0; color: #64748b; font-size: 0.875rem;">Nama Mahasiswa</p>
                    </div>
                </div>
                <button type="button" class="btn-close-modal" id="closeModalBtn" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="custom-modal-body" style="background: var(--bg-body);">
                <div class="table-responsive">
                    <table class="table modern-table mb-0" id="detailPendaftaranTable">
                        <thead>
                            <tr>
                                <th width="20%">Waktu Daftar</th>
                                <th width="25%">Kelas & Praktikum</th>
                                <th width="15%" class="text-center">Kontrol</th>
                                <th width="15%" class="text-center">KRS</th>
                                <th width="15%" class="text-center">Bukti Bayar</th>
                                <th width="10%" class="text-center">Aksi Lanjutan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Diisi via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="custom-modal-footer" style="padding: 1.25rem; background: white; text-align: right; border-radius: 0 0 var(--radius-xl) var(--radius-xl);">
                <button type="button" class="btn btn-secondary px-4 btn-close-modal-footer" style="padding: 0.5rem 1.5rem; background: #64748b; color: white; border: none; border-radius: 50px; cursor: pointer; font-weight: 600;">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM ADMIN PESERTA DESIGN (INDIGO THEME)
       ======================================================== */
    
    :root {
        --primary-color: #4f46e5;
        --primary-light: #6366f1;
        --primary-dark: #4338ca;
        --secondary-color: #f8fafc;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-body: #f1f5f9;
        
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --info: #0ea5e9;
        
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
        --shadow-lg: 0 10px 25px -3px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.025);
    }
    
    /* Global Adjustments */
    .content-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        padding-bottom: 2rem;
    }
    
    /* Page Header */
    .page-header-wrapper {
        position: relative;
        border-radius: var(--radius-xl);
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.3);
        border: 1px solid #4338ca;
        overflow: hidden;
    }
    
    .page-header-bg {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 50%;
        background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.15) 0%, transparent 60%);
        pointer-events: none;
        z-index: 1;
    }

    .page-header-wrapper::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.1);
        pointer-events: none;
        z-index: 1;
    }

    .page-header-wrapper::before {
        content: '';
        position: absolute;
        bottom: -80px;
        right: 150px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
        border: 1px dashed rgba(255, 255, 255, 0.1);
        pointer-events: none;
        z-index: 0;
    }
    
    .page-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }
    
    .page-title-section {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }
    
    .page-title-icon {
        width: 56px;
        height: 56px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        box-shadow: none;
        backdrop-filter: blur(4px);
    }
    
    .page-title-text h1 {
        font-size: 1.5rem;
        font-weight: 800;
        color: white;
        margin: 0 0 0.25rem 0;
        letter-spacing: -0.02em;
    }
    
    .page-title-text p {
        margin: 0;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .page-header-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    /* Buttons */
    .btn-custom {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.25rem;
        border-radius: var(--radius-md);
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
    }
    
    .btn-custom i { font-size: 1rem; }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
    .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35); color: white; }
    
    .btn-success-custom {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }
    .btn-success-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35); color: white; }
    
    .btn-danger-custom {
        background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(225, 29, 72, 0.25);
    }
    .btn-danger-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(225, 29, 72, 0.35); color: white; }
    
    .btn-info-custom {
        background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.25);
    }
    .btn-info-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(14, 165, 233, 0.35); color: white; }
    
    /* Filter Card */
    .filter-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 1.5rem 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        position: relative;
    }
    
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
    }
    
    .filter-group label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .label-icon {
        width: 24px;
        height: 24px;
        background: var(--bg-body);
        color: var(--primary-color);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
    }
    
    .select-wrapper {
        position: relative;
    }
    
    .select-icon {
        position: absolute;
        right: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        pointer-events: none;
        font-size: 0.8rem;
    }
    
    .filter-input {
        width: 100%;
        padding: 0.75rem 1.25rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        color: var(--text-main);
        background: #f8fafc;
        transition: all 0.2s;
        appearance: none;
        font-weight: 500;
    }
    
    .filter-input:focus {
        border-color: var(--primary-color);
        background: white;
        outline: none;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
    
    .search-input-wrapper {
        display: flex;
        position: relative;
    }
    
    .search-input-wrapper .filter-input {
        padding-right: 3.5rem;
    }
    
    .btn-search {
        position: absolute;
        right: 0.5rem;
        top: 0.5rem;
        bottom: 0.5rem;
        border: none;
        background: var(--primary-light);
        color: white;
        width: 36px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    
    .btn-search:hover {
        background: var(--primary-dark);
        transform: scale(1.05);
    }
    
    .filter-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px dashed var(--border-color);
    }
    
    .btn-reset {
        background: white;
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }
    .btn-reset:hover {
        background: #f1f5f9;
        color: var(--danger);
        border-color: #cbd5e1;
    }
    
    /* Table Section */
    .data-card {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }
    
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }
    
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .modern-table th {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        padding: 1rem 1.25rem;
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid var(--border-color);
        white-space: nowrap;
    }
    
    .modern-table td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
        white-space: nowrap; /* Memaksa semua td menjadi 1 baris */
    }
    
    .modern-table tbody tr {
        transition: all 0.3s ease;
    }
    
    .modern-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    
    /* Row Animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .table-row-animate {
        animation: fadeInUp 0.4s ease forwards;
        opacity: 0;
    }
    
    /* Elements inside table */
    .row-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background: var(--bg-body);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-muted);
    }
    
    .user-profile {
        display: flex;
        align-items: center;
        gap: 1rem;
        max-width: 250px;
    }
    
    .user-avatar, .user-avatar-img {
        width: 44px;
        height: 44px;
        border-radius: 14px; /* Persegi rounded - squircle modern */
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
        border: 2px solid white;
    }

    .user-avatar {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.25rem;
        color: var(--primary-dark);
    }

    .user-avatar-img {
        object-fit: cover;
    }
    
    .user-info {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        flex: 1;
        text-align: left;
        align-items: flex-start;
    }
    
    .user-name-wrapper {
        width: 100%;
        overflow: hidden;
        white-space: nowrap;
        position: relative;
        text-align: left;
    }

    .user-name {
        display: inline-block;
        font-size: 0.95rem;
        color: var(--text-main);
        margin-bottom: 0.1rem;
        white-space: nowrap;
        text-align: left;
    }

    /* Marquee Animation Khusus Nama Panjang */
    .marquee-text:hover {
        animation: marquee 5s linear infinite;
    }

    @keyframes marquee {
        0%   { transform: translateX(0); }
        100% { transform: translateX(calc(-100% + 150px)); /* Sesuai lebar sisa kolom */ }
    }
    
    .user-nim {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .user-nim {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-weight: 500;
    }
    
    /* Badges */
    .badge-group {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }
    
    .badge-group-inline {
        flex-direction: row;
        flex-wrap: nowrap;
        white-space: nowrap;
    }
    
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .badge-kelas {
        background: #eef2ff;
        color: var(--primary-dark);
        border: 1px solid #e0e7ff;
    }
    
    .badge-praktikum {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #d1fae5;
    }
    
    /* WhatsApp Button */
    .btn-whatsapp {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.8rem;
        background: #dcfce7;
        color: #16a34a;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #bbf7d0;
    }
    
    .btn-whatsapp:hover {
        background: #16a34a;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(22, 163, 74, 0.2);
    }
    
    .empty-state-text {
        color: #cbd5e1;
        font-weight: 700;
    }
    
    /* File Actions */
    .file-action-group {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .file-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        transition: all 0.2s;
        text-decoration: none;
        position: relative;
    }
    
    .btn-kontrol {
        background: #f1f5f9;
        color: var(--text-muted);
    }
    .btn-kontrol:hover { background: var(--primary-color); color: white; transform: translateY(-2px); }
    
    .btn-bayar {
        background: #fffbeb;
        color: #d97706;
    }
    .btn-bayar:hover { background: #f59e0b; color: white; transform: translateY(-2px); }
    
    .btn-krs {
        background: #f0fdf4;
        color: #16a34a;
    }
    .btn-krs:hover { background: #16a34a; color: white; transform: translateY(-2px); }
    
    /* Tooltip styling using plain CSS */
    .file-btn[data-tooltip]::before {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(-5px);
        background: rgba(15, 23, 42, 0.9);
        color: white;
        padding: 0.4rem 0.75rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s;
        pointer-events: none;
        z-index: 10;
    }
    
    .file-btn[data-tooltip]::after {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(0);
        border-width: 5px;
        border-style: solid;
        border-color: rgba(15, 23, 42, 0.9) transparent transparent transparent;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s;
        pointer-events: none;
    }
    
    .file-btn:hover[data-tooltip]::before,
    .file-btn:hover[data-tooltip]::after {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(-8px);
    }
    .file-btn:hover[data-tooltip]::after {
        transform: translateX(-50%) translateY(-3px);
    }
    
    /* Date Container */
    .date-container {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.75rem;
        background: var(--bg-body);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
    }
    .date-icon {
        color: var(--primary-light);
    }
    
    /* Action Buttons (Edit/Delete) */
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.85rem;
        box-shadow: var(--shadow-sm);
    }
    
    .btn-edit {
        background: white;
        color: var(--primary-color);
        border: 1px solid var(--border-color);
    }
    .btn-edit:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-2px);
    }
    
    .btn-delete {
        background: white;
        color: var(--danger);
        border: 1px solid var(--border-color);
    }
    .btn-delete:hover {
        background: var(--danger);
        color: white;
        border-color: var(--danger);
        transform: translateY(-2px);
    }
    
    /* Empty State */
    .empty-table-state {
        padding: 4rem 2rem;
        text-align: center;
    }
    
    .empty-icon-wrapper {
        width: 80px;
        height: 80px;
        background: var(--bg-body);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #cbd5e1;
    }
    
    .empty-table-state h4 {
        margin: 0 0 0.5rem 0;
        color: var(--text-main);
        font-weight: 700;
        font-size: 1.25rem;
    }
    
    .empty-table-state p {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.95rem;
    }
    
    /* Pagination */
    .pagination-container {
        padding: 1.25rem 1.5rem;
        border-top: 1px solid var(--border-color);
        background: #f8fafc;
        display: flex;
        justify-content: center;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 1024px) {
        .page-header-content {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .page-header-actions {
            width: 100%;
        }
    }
    
    @media (max-width: 768px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
        
        .badge-group {
            flex-direction: row;
            flex-wrap: wrap;
        }
    }
    /* Custom Modal Styles */
    .custom-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9999;
        background-color: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        opacity: 0;
        transition: opacity 0.3s ease;
        /* Centering */
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 1.5rem;
    }

    .custom-modal.show {
        display: flex;
        opacity: 1;
    }

    .custom-modal-dialog {
        position: relative;
        width: 95vw;
        max-width: 1200px;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        transform: scale(0.92) translateY(30px);
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .custom-modal.show .custom-modal-dialog {
        transform: scale(1) translateY(0);
    }

    .custom-modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-height: 85vh;
        background-color: #fff;
        border: 0;
        border-radius: var(--radius-xl);
        outline: 0;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .custom-modal-body {
        overflow-y: auto;
        flex: 1;
    }

    /* Force single-line content in modal table */
    #detailPendaftaranTable td,
    #detailPendaftaranTable th {
        white-space: nowrap;
    }

    .btn-close-modal {
        position: absolute;
        top: 1rem;
        right: 1.25rem;
        background: rgba(255, 255, 255, 0.7);
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-dark);
        cursor: pointer;
        transition: all 0.2s;
        font-size: 1rem;
        z-index: 10;
    }

    .btn-close-modal:hover {
        background: white;
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .custom-modal {
            padding: 0.75rem;
        }
        .custom-modal-dialog {
            width: 100%;
            max-height: 90vh;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.btn-detail-pendaftaran');
    const modalElement = document.getElementById('modalDetailPendaftaran');
    
    // IMPORTANT: Move modal to document.body to escape the .page-content's
    // CSS animation transform which breaks position:fixed centering
    document.body.appendChild(modalElement);
    
    const closeBtns = document.querySelectorAll('#closeModalBtn, .btn-close-modal-footer');
    const tbody = document.querySelector('#detailPendaftaranTable tbody');
    const namaLabel = document.getElementById('detailNamaMahasiswa');

    // Function to open modal
    function openModal() {
        modalElement.style.display = 'flex';
        setTimeout(() => {
            modalElement.classList.add('show');
            document.body.style.overflow = 'hidden';
        }, 10);
    }

    // Function to close modal
    function closeModal() {
        modalElement.classList.remove('show');
        document.body.style.overflow = '';
        setTimeout(() => {
            modalElement.style.display = 'none';
        }, 300); // match CSS transition duration
    }

    // Close buttons
    closeBtns.forEach(btn => {
        btn.addEventListener('click', closeModal);
    });

    // Close on backdrop click
    modalElement.addEventListener('click', function(e) {
        if (e.target === modalElement) {
            closeModal();
        }
    });

    // Handle detail buttons
    detailButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const nama = this.getAttribute('data-nama');
            const pendaftaranRaw = this.getAttribute('data-pendaftaran');
            let pendaftaranList = [];
            
            try {
                pendaftaranList = JSON.parse(pendaftaranRaw);
            } catch (e) {
                console.error("Gagal parsing data pendaftaran", e);
                return;
            }

            namaLabel.textContent = nama;
            tbody.innerHTML = '';
            
            if (pendaftaranList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4" style="text-align:center; padding: 2rem;">Tidak ada data pendaftaran praktikum</td></tr>';
            } else {
                pendaftaranList.forEach(p => {
                    const kelasNama = p.kelas ? p.kelas.nama_kelas : '-';
                    const praktikumNama = p.praktikum ? 'Praktikum ke-' + p.praktikum.praktikum_ke : '-';
                    
                    // Format Date safely
                    let tglDaftar = '-';
                    if (p.tanggal_daftar) {
                        const dateObj = new Date(p.tanggal_daftar);
                        tglDaftar = dateObj.toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' });
                    }
                    
                    // URLs
                    const urlKontrol = `{{ url('admin/peserta') }}/${p.id}/kartu-kontrol`;
                    const urlKrs = p.krs_path ? `{{ url('storage') }}/${p.krs_path}` : '#';
                    const urlBayar = p.berkas_path ? `{{ url('storage') }}/${p.berkas_path}` : '#';
                    
                    const krsBtn = p.krs_path 
                        ? `<a href="${urlKrs}" target="_blank" class="action-btn" style="background:#e0f2fe; color:#0369a1; border:none; width:auto; padding:0.25rem 0.75rem; font-weight:600;"><i class="fas fa-file-pdf" style="margin-right: 5px;"></i> Lihat</a>`
                        : `<span style="font-size: 0.8rem; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px; color: #64748b;">Belum</span>`;
                        
                    const bayarBtn = p.berkas_path 
                        ? `<a href="${urlBayar}" target="_blank" class="action-btn" style="background:#dcfce7; color:#15803d; border:none; width:auto; padding:0.25rem 0.75rem; font-weight:600;"><i class="fas fa-receipt" style="margin-right: 5px;"></i> Lihat</a>`
                        : `<span style="font-size: 0.8rem; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px; color: #64748b;">Belum</span>`;
                        
                    let actionButtons = '';
                    if (p.peserta_id) {
                        const urlEdit = `{{ url('admin/peserta') }}/${p.peserta_id}/edit`;
                        actionButtons = `
                            <div style="display:flex; justify-content:center; gap:0.5rem;">
                                <a href="${urlEdit}" class="action-btn btn-edit" title="Edit Peserta Ini"><i class="fas fa-pen"></i></a>
                            </div>
                        `;
                    }

                    const rowHtml = `
                        <tr>
                            <td><div style="display:flex; align-items:center; color:#64748b; font-size:0.9rem;"><i class="far fa-calendar-alt" style="margin-right:8px; color:var(--primary-color);"></i> ${tglDaftar}</div></td>
                            <td><span style="font-weight:600; color:#1e293b;"><i class="fas fa-layer-group" style="color:var(--primary-color); margin-right:4px;"></i>${kelasNama}</span> <span style="color:#94a3b8;">—</span> <span style="color:#64748b;"><i class="fas fa-microscope" style="margin-right:4px;"></i>${praktikumNama}</span></td>
                            <td class="text-center">
                                <a href="${urlKontrol}" style="display:inline-flex; align-items:center; background:var(--primary-color); color:white; padding:0.35rem 1rem; border-radius:50px; text-decoration:none; font-size:0.85rem; font-weight:600; box-shadow:0 2px 4px rgba(79,70,229,0.2); transition:transform 0.2s;"><i class="fas fa-id-card" style="margin-right:6px;"></i> Cetak</a>
                            </td>
                            <td class="text-center">${krsBtn}</td>
                            <td class="text-center">${bayarBtn}</td>
                            <td class="text-center">${actionButtons}</td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', rowHtml);
                });
            }
            
            openModal();
        });
    });
});

// Validasi cetak kartu kontrol wajib filter
function requireFilterForPrint(e) {
    e.preventDefault();
    Swal.fire({
        icon: 'warning',
        title: 'Filter Diperlukan',
        text: 'Harap pilih Kelas atau Praktikum terlebih dahulu pada menu filter sebelum mencetak kartu kontrol. Hal ini untuk mencegah tercetaknya seluruh data mahasiswa sekaligus.',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Mengerti'
    });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

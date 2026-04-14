@extends('layouts.admin')

@section('title', 'Data Instruktur')

@section('content')
<!-- Header Page -->
<div class="page-header-wrapper">
    <div class="page-header-bg"></div>
    <div class="page-header-content">
        <div class="page-title-section">
            <div class="page-title-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="page-title-text">
                <h1>Daftar Instruktur</h1>
                <p>Manajemen data akun instruktur praktikum</p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.instruktur.create') }}" class="btn-custom btn-primary-custom">
                <i class="fas fa-plus"></i>
                <span>Tambah Instruktur</span>
            </a>
        </div>
    </div>
</div>

<div class="content-wrapper">
    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.instruktur.index') }}" method="GET" style="margin: 0; padding: 0;">
            <div style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; justify-content: space-between !important; align-items: flex-end !important; gap: 2rem; width: 100%;">
                <!-- Kolom Kiri: Pencarian -->
                <div style="flex: 1; min-width: 0;">
                    <label for="search" style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 700; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">
                        <div class="label-icon"><i class="fas fa-search"></i></div>
                        Cari Instruktur
                    </label>
                    <div class="search-input-wrapper" style="position: relative;">
                        <input type="text" name="search" id="search" class="filter-input" placeholder="Ketik Nama atau Username..." value="{{ request('search') }}" style="width: 100%;">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Kolom Kanan: Total Counter + Reset -->
                <div style="display: flex; align-items: center; gap: 1rem; flex-shrink: 0;">
                    <div class="instruktur-total-card">
                        <div class="instruktur-total-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <span class="instruktur-total-label">Total Instruktur</span>
                            <strong class="instruktur-total-value">{{ $instruktur->total() }}</strong>
                        </div>
                    </div>

                    @if(request('search'))
                    <a href="{{ route('admin.instruktur.index') }}" class="btn-custom btn-reset" style="white-space: nowrap; height: 48px; display: flex; align-items: center; border-radius: 12px;">
                        <i class="fas fa-times"></i> Reset
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="30%">Profil Instruktur</th>
                        <th width="25%">Kontak & Email</th>
                        <th width="20%" class="text-center">Praktikum Diampu</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instruktur as $index => $i)
                    <tr class="table-row-animate" style="animation-delay: {{ $index * 0.05 }}s;">
                        <td class="text-center">
                            <span class="row-number">{{ $instruktur->firstItem() + $index }}</span>
                        </td>
                        <td class="text-left">
                            <div class="user-profile" style="justify-content: flex-start; text-align: left;">
                                @if(isset($i->avatar) && $i->avatar)
                                    <img src="{{ asset('storage/' . $i->avatar) }}" alt="Avatar {{ $i->nama }}" class="user-avatar-img">
                                @else
                                    <div class="user-avatar">
                                        {{ substr($i->nama ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                                <div class="user-info">
                                    <div class="user-name-wrapper">
                                        <strong class="user-name marquee-text">{{ $i->nama }}</strong>
                                    </div>
                                    <span class="user-nim">{{ '@' . $i->username }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-left">
                            <div style="display: flex; flex-direction: column; gap: 0.5rem; justify-content: flex-start; text-align: left;">
                                <div style="font-size: 0.85rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                                    <div style="width: 24px; height: 24px; background: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #64748b;">
                                        <i class="far fa-envelope"></i>
                                    </div>
                                    {{ $i->email }}
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 24px; height: 24px; background: #dcfce7; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #16a34a;">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                    @if($i->no_hp_wa)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $i->no_hp_wa) }}" target="_blank" class="text-success fw-bold text-decoration-none" style="font-size: 0.85rem;">
                                            {{ $i->no_hp_wa }}
                                        </a>
                                    @else
                                        <span class="text-muted" style="font-size: 0.8rem; font-style: italic;">Belum diatur</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @if($i->jadwal->count() > 0)
                                <button type="button" class="btn btn-sm btn-info btn-detail-praktikum" 
                                        data-nama="{{ $i->nama }}" 
                                        data-jadwal="{{ json_encode($i->jadwal) }}"
                                        style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; padding: 0.4rem 0.8rem; border-radius: 8px; font-weight: 600; font-size: 0.8rem; box-shadow: 0 2px 4px rgba(79,70,229,0.1); transition: all 0.2s;">
                                    <i class="fas fa-microscope"></i> Lihat {{ $i->jadwal->count() }} Jadwal
                                </button>
                            @else
                                <span style="font-size: 0.8rem; background: #f8fafc; color: #94a3b8; padding: 0.35rem 0.75rem; border-radius: 8px; border: 1px dashed #cbd5e1; font-style: italic;">
                                    Belum ada kelas
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-buttons" style="display: flex; justify-content: center; gap: 0.5rem;">
                                <a href="{{ route('admin.instruktur.edit', $i) }}" class="action-btn btn-edit" title="Edit Instruktur">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.instruktur.destroy', $i) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus instruktur ini?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-table-state">
                                <div class="empty-icon-wrapper">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <h4>Data Instruktur Tidak Ditemukan</h4>
                                <p>Belum ada data instruktur yang terdaftar atau sesuai filter pencarian Anda.</p>
                                @if(request('search'))
                                    <a href="{{ route('admin.instruktur.index') }}" class="btn-custom btn-reset mt-3" style="display: inline-flex;">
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
        
        @if($instruktur->hasPages())
        <div class="pagination-container">
            {{ $instruktur->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Custom Detail Jadwal Modal -->
<div class="custom-modal" id="modalDetailPraktikum">
    <div class="custom-modal-dialog">
        <div class="custom-modal-content">
            <div class="custom-modal-header border-0 pb-0" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); padding: 1.5rem; border-radius: var(--radius-xl) var(--radius-xl) 0 0; position: relative;">
                <div class="d-flex align-items-center mb-3" style="display: flex; align-items: center;">
                    <div class="bg-white text-indigo p-2 rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <i class="fas fa-chalkboard-teacher fa-lg" style="color: var(--primary-color);"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-primary-dark mb-0" style="margin: 0; font-size: 1.25rem; color: var(--primary-dark); font-weight: 700;">Jadwal Praktikum Diampu</h5>
                        <p class="text-muted mb-0 small" id="detailNamaInstruktur" style="margin: 0; color: #64748b; font-size: 0.875rem;">Nama Instruktur</p>
                    </div>
                </div>
                <button type="button" class="btn-close-modal" id="closeModalInstrukturBtn" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="custom-modal-body" style="background: var(--bg-body); padding: 0;">
                <div class="table-responsive">
                    <table class="table modern-table mb-0" id="detailPraktikumTable" style="margin: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th width="20%">Kelas</th>
                                <th width="30%">Praktikum</th>
                                <th width="25%">Mata Kuliah</th>
                                <th width="25%">Hari & Jam</th>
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
       PREMIUM ADMIN INSTRUKTUR DESIGN (INDIGO THEME)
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
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        padding: 2.5rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.3);
        border: 1px solid var(--primary-dark);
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
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        box-shadow: none;
        backdrop-filter: blur(4px);
    }
    
    .page-title-text h1 {
        font-size: 1.6rem;
        font-weight: 800;
        color: white;
        margin: 0 0 0.25rem 0;
        letter-spacing: -0.02em;
    }
    
    .page-title-text p {
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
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
        padding: 0.7rem 1.4rem;
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
    }
    
    .btn-custom i { font-size: 1rem; }
    
    .btn-primary-custom {
        background: white;
        color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }
    .btn-primary-custom:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3); 
        color: var(--primary-dark); 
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
    
    /* Filter Card */
    .filter-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 1.5rem 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        position: relative;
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
        font-size: 0.85rem;
    }
    
    .filter-input {
        width: 100%;
        padding: 0.85rem 1.25rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.95rem;
        color: var(--text-main);
        background: #f8fafc;
        transition: all 0.2s;
        appearance: none;
        font-weight: 500;
    }
    
    .filter-input:focus {
        border-color: var(--primary-light);
        background: white;
        outline: none;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
    
    .search-input-wrapper {
        display: flex;
        position: relative;
    }
    
    .search-input-wrapper .filter-input {
        padding-right: 4rem;
    }
    
    .btn-search {
        position: absolute;
        right: 0.5rem;
        top: 0.5rem;
        bottom: 0.5rem;
        border: none;
        background: var(--primary-color);
        color: white;
        width: 42px;
        border-radius: calc(var(--radius-sm) + 2px);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 1.1rem;
    }
    
    .btn-search:hover {
        background: var(--primary-dark);
        transform: scale(1.05);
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
        padding: 1.25rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid var(--border-color);
        white-space: nowrap;
    }
    
    .modern-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
        white-space: nowrap;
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
        width: 32px;
        height: 32px;
        background: var(--bg-body);
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-muted);
    }
    
    .user-profile {
        display: flex;
        align-items: center;
        gap: 1.2rem;
        max-width: 300px;
    }
    
    .user-avatar, .user-avatar-img {
        width: 48px;
        height: 48px;
        border-radius: 14px; /* Squircle modern */
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.15);
        border: 2px solid white;
    }
    
    .user-avatar {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.4rem;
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
        font-size: 1rem;
        color: var(--text-main);
        margin-bottom: 0.15rem;
        white-space: nowrap;
        text-align: left;
    }

    /* Marquee Animation Khusus Nama Panjang */
    .marquee-text:hover {
        animation: marquee 5s linear infinite;
    }

    @keyframes marquee {
        0%   { transform: translateX(0); }
        100% { transform: translateX(calc(-100% + 150px)); }
    }
    
    .user-nim {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    /* Action Buttons */
    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        font-size: 1rem;
    }
    
    .btn-edit {
        background: #eef2ff;
        color: var(--primary-color);
    }
    
    .btn-edit:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
    }
    
    .btn-delete {
        background: #fef2f2;
        color: var(--danger);
    }
    
    .btn-delete:hover {
        background: var(--danger);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
    }
    
    /* Empty State */
    .empty-table-state {
        padding: 4rem 2rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .empty-icon-wrapper {
        width: 80px;
        height: 80px;
        background: #f8fafc;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }
    
    .empty-table-state h4 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.5rem;
    }
    
    .empty-table-state p {
        font-size: 0.95rem;
        color: var(--text-muted);
        max-width: 400px;
        margin-bottom: 0;
        line-height: 1.5;
    }
    
    /* Pagination Container */
    .pagination-container {
        padding: 1.5rem 2rem;
        border-top: 1px solid var(--border-color);
        background: white;
        display: flex;
        justify-content: center;
    }

    /* Filter Card Custom Layout */
    .instruktur-filter-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        width: 100%;
        gap: 1.5rem;
    }
    
    .instruktur-search-col {
        flex: 1;
        min-width: 250px;
        max-width: 550px;
        margin-bottom: 0;
    }
    
    .instruktur-counter-col {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-shrink: 0;
    }
    
    .instruktur-total-card {
        background: var(--bg-body);
        border: 2px solid var(--border-color);
        padding: 0.85rem 1.5rem;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02), 0 1px 3px rgba(0,0,0,0.04);
    }
    
    .instruktur-total-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: var(--primary-dark);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
    }
    
    .instruktur-total-label {
        display: block;
        font-size: 0.7rem;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.15rem;
        line-height: 1;
    }
    
    .instruktur-total-value {
        display: block;
        font-size: 1.4rem;
        color: var(--text-main);
        line-height: 1;
    }
    
    .instruktur-reset-btn {
        padding: 0 1.25rem;
        border-radius: 12px;
        height: 48px;
        display: flex;
        align-items: center;
        margin-bottom: 0;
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
        max-width: 1000px;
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

    #detailPraktikumTable td,
    #detailPraktikumTable th {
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
    
    .btn-detail-praktikum:hover {
        transform: translateY(-2px);
        background: var(--primary-color) !important;
        color: white !important;
    }

    @media (max-width: 850px) {
        .instruktur-filter-row {
            flex-direction: column;
            align-items: stretch;
            gap: 1.25rem;
        }
        .instruktur-search-col {
            max-width: 100%;
        }
        .instruktur-counter-col {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 768px) {
        .custom-modal {
            padding: 0.75rem;
        }
        .custom-modal-dialog {
            width: 100%;
            max-height: 90vh;
        }
        .page-header-wrapper {
            padding: 1.5rem;
        }
        .page-header-content {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .page-title-section {
            flex-direction: column;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.btn-detail-praktikum');
    const modalElement = document.getElementById('modalDetailPraktikum');
    
    if (!modalElement) return;

    // Move modal to document.body to escape any CSS animations that interfere with position:fixed centering
    document.body.appendChild(modalElement);
    
    const closeBtns = modalElement.querySelectorAll('.btn-close-modal, .btn-close-modal-footer');
    const tbody = document.querySelector('#detailPraktikumTable tbody');
    const namaLabel = document.getElementById('detailNamaInstruktur');

    function openModal() {
        modalElement.style.display = 'flex';
        setTimeout(() => {
            modalElement.classList.add('show');
            document.body.style.overflow = 'hidden';
        }, 10);
    }

    function closeModal() {
        modalElement.classList.remove('show');
        document.body.style.overflow = '';
        setTimeout(() => {
            modalElement.style.display = 'none';
        }, 300);
    }

    closeBtns.forEach(btn => btn.addEventListener('click', closeModal));
    modalElement.addEventListener('click', function(e) {
        if (e.target === modalElement) closeModal();
    });

    detailButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const nama = this.getAttribute('data-nama');
            const jadwalRaw = this.getAttribute('data-jadwal');
            let jadwalList = [];
            
            try {
                jadwalList = JSON.parse(jadwalRaw);
            } catch (e) {
                console.error("Gagal format jadwal", e);
                return;
            }

            namaLabel.textContent = nama;
            tbody.innerHTML = '';
            
            if (jadwalList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted" style="text-align:center; padding: 3rem;">Tidak ada jadwal praktikum yang diampu</td></tr>';
            } else {
                jadwalList.forEach(j => {
                    const kelasNama = j.kelas ? j.kelas.nama_kelas : '-';
                    const praktikumNama = j.praktikum ? j.praktikum.nama_praktikum : '-';
                    const mkNama = j.mata_kuliah || '-';
                    const jamMulai = j.jam_mulai ? j.jam_mulai.substring(0,5) : '';
                    const jamSelesai = j.jam_selesai ? j.jam_selesai.substring(0,5) : '';
                    const hariJam = `${j.hari || '-'}, ${jamMulai} - ${jamSelesai}`;
                    
                    const rowHtml = `
                        <tr>
                            <td><span style="font-weight:600; color:#1e293b;"><i class="fas fa-layer-group" style="color:var(--primary-color); margin-right:4px;"></i>${kelasNama}</span></td>
                            <td><span style="color:#475569;"><i class="fas fa-microscope" style="margin-right:4px; color:#64748b;"></i>${praktikumNama}</span></td>
                            <td><span style="color:#475569;"><i class="fas fa-book" style="margin-right:4px; color:#64748b;"></i>${mkNama}</span></td>
                            <td><div style="display:flex; align-items:center; color:#64748b; font-size:0.9rem;"><i class="far fa-clock" style="margin-right:8px; color:var(--primary-color);"></i> ${hariJam}</div></td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', rowHtml);
                });
            }
            openModal();
        });
    });
});
</script>
@endpush

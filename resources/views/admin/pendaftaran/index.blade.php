@extends('layouts.admin')

@section('title', 'Pendaftaran Praktikum')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Pendaftaran Praktikum</h2>
                    <p class="banner-subtitle">Kelola pendaftaran mahasiswa, verifikasi berkas, dan tentukan status penerimaan.</p>
                </div>
                <div class="banner-actions">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn-custom btn-refresh">
                        <i class="fas fa-sync-alt"></i> Segarkan Data
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="custom-alert success-alert">
            <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
            <div class="alert-content">
                <h4>Berhasil!</h4>
                <p>{{ session('success') }}</p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none';"><i class="fas fa-times"></i></button>
        </div>
    @endif

    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.pendaftaran.index') }}" method="GET">
            <div class="filter-flex-container">
                
                <div class="filter-item search-item">
                    <label class="form-label" for="search"><i class="fas fa-search text-primary"></i> Cari Peserta</label>
                    <div class="search-input-wrapper">
                        <input type="text" name="search" id="search" class="form-control-custom" 
                               placeholder="Nama atau NIM..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="filter-item">
                    <label class="form-label" for="status"><i class="fas fa-filter text-primary"></i> Status</label>
                    <div class="select-wrapper">
                        <select name="status" id="status" class="form-control-custom" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                </div>

                <div class="filter-item">
                    <label class="form-label" for="periode_id"><i class="fas fa-calendar-alt text-primary"></i> Periode</label>
                    <div class="select-wrapper">
                        <select name="periode_id" id="periode_id" class="form-control-custom" onchange="this.form.submit()">
                            <option value="">-- Semua Periode --</option>
                            @foreach($periode as $p)
                                <option value="{{ $p->id }}" {{ request('periode_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->tahun_akademik }} - {{ $p->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-item form-actions-filter" style="display: flex; gap: 0.5rem; flex: 0 0 auto;">
                    <button type="submit" class="btn-search">
                        <i class="fas fa-search"></i>
                    </button>
                    @if(request('search') || request('status') || request('periode_id'))
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn-reset" title="Reset Semua Filter">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="15%">Waktu Daftar</th>
                        <th width="22%">Peserta</th>
                        <th width="23%">Praktikum</th>
                        <th width="12%">Kelas</th>
                        <th width="10%">Status</th>
                        <th class="text-center" width="13%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftaran as $index => $p)
                        <tr class="table-row-hover">
                            <td class="text-center fw-bold text-muted">{{ $pendaftaran->firstItem() + $index }}</td>
                            <td>
                                <div class="time-info-modern">
                                    <span class="day-badge-modern"><i class="far fa-calendar-alt text-primary mr-1"></i> {{ $p->tanggal_daftar->format('d/m/Y') }}</span>
                                    <div class="time-range-modern mt-1">
                                        <i class="far fa-clock text-primary"></i> 
                                        <span>{{ $p->created_at->format('H:i') }} WITA</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="instructor-profile">
                                    <div class="avatar-circle">
                                        {{ substr($p->peserta->nama ?? $p->user->nama ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="instructor-details">
                                        <div class="instructor-name">{{ $p->peserta->nama ?? $p->user->nama ?? '-' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem; font-family: monospace;">{{ $p->peserta->nim ?? $p->user->nim ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $romans = [1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI', 7=>'VII', 8=>'VIII'];
                                @endphp
                                <div class="course-info-modern">
                                    <div class="course-name">
                                        @if($p->praktikum)
                                            {{ $p->praktikum->nama_praktikum }}
                                        @else
                                            Belum Ditentukan
                                        @endif
                                    </div>
                                    @if($p->praktikum)
                                        <div class="praktikum-detail">
                                            <i class="fas fa-vial text-primary"></i>
                                            <span class="badge-ke">Praktikum {{ $romans[$p->praktikum->praktikum_ke] ?? $p->praktikum->praktikum_ke }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge-class-modern">
                                    <i class="fas fa-users" style="margin-right: 4px;"></i> {{ $p->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @switch($p->status)
                                    @case('pending')
                                        <span class="status-badge-modern pending"><i class="fas fa-clock"></i> Pending</span>
                                        @break
                                    @case('diterima')
                                        <span class="status-badge-modern success"><i class="fas fa-check-circle"></i> Diterima</span>
                                        @break
                                    @case('ditolak')
                                        <span class="status-badge-modern danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="text-center">
                                @php
                                    $modalData = [
                                        "nama" => $p->peserta->nama ?? $p->user->nama ?? "-",
                                        "nim" => $p->peserta->nim ?? $p->user->nim ?? "-",
                                        "praktikum" => $p->praktikum ? 
                                            (($romans[$p->praktikum->praktikum_ke] ?? $p->praktikum->praktikum_ke) . " - " . $p->praktikum->nama_praktikum) 
                                            : "Belum Ditentukan",
                                        "kelas" => $p->kelas->nama_kelas ?? "-",
                                        "periode" => ($p->periode->tahun_akademik ?? "-") . " - " . ($p->periode->semester ?? "-"),
                                        "tanggal" => $p->tanggal_daftar->format("d F Y") . " pukul " . $p->created_at->format("H:i"),
                                        "foto" => $p->kartu_kontrol_path ? asset("storage/" . $p->kartu_kontrol_path) : null,
                                        "krs" => $p->krs_path ? asset("storage/" . $p->krs_path) : null,
                                        "berkas" => $p->berkas_path ? asset("storage/" . $p->berkas_path) : null,
                                        "id" => $p->id
                                    ];
                                @endphp
                                <div class="action-buttons justify-content-center">
                                    <button type="button" class="btn-action view" title="Detail & Verifikasi" 
                                        data-detail="{{ json_encode($modalData) }}"
                                        onclick="openDetailModal(this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.pendaftaran.destroy', $p->id) }}" method="POST" class="d-inline delete-form" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Hapus Pendaftaran" onclick="confirmDelete(event, this)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-file-signature"></i>
                                    </div>
                                    <h4>Tidak Ada Data Pendaftaran</h4>
                                    <p class="text-muted">Gunakan filter untuk mencari data riwayat pendaftaran lain.</p>
                                    @if(request('search') || request('status') || request('periode_id'))
                                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn-create mt-3" style="display:inline-flex; border: 1px solid var(--border-color); color: var(--text-main); text-decoration: none;">
                                            <i class="fas fa-sync-alt mr-2"></i> Reset Filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendaftaran->hasPages())
            <div class="pagination-wrapper mt-4">
                {{ $pendaftaran->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Detail Modal - Premium Indigo Theme --}}
<div id="detailModal" class="modal-overlay-indigo">
    <div class="modal-content-indigo">
        <div class="modal-header-indigo">
            <h3><i class="fas fa-file-contract"></i> Detail & Verifikasi Berkas</h3>
            <button type="button" class="close-btn-indigo" onclick="closeDetailModal()">&times;</button>
        </div>
        <div class="modal-body-indigo">
            <div class="profile-banner-modal">
                <div class="modal-avatar-large" id="modalValidAvatar">M</div>
                <div class="modal-profile-info">
                    <h4 id="modalNama">Mahasiswa</h4>
                    <span id="modalNim"><i class="fas fa-id-card"></i> -</span>
                </div>
            </div>
            
            <div class="modal-grid-info">
                <div class="info-box">
                    <span class="info-label">Praktikum</span>
                    <strong class="info-value text-primary" id="modalPraktikum">-</strong>
                </div>
                <div class="info-box">
                    <span class="info-label">Kelas</span>
                    <strong class="info-value" id="modalKelas">-</strong>
                </div>
                <div class="info-box">
                    <span class="info-label">Periode</span>
                    <strong class="info-value" id="modalPeriode">-</strong>
                </div>
                <div class="info-box">
                    <span class="info-label">Waktu Daftar</span>
                    <strong class="info-value" id="modalTanggal">-</strong>
                </div>
            </div>

            <div class="berkas-section">
                <h5 class="section-title"><i class="fas fa-folder-open text-primary"></i> Berkas Upload Mahasiswa</h5>
                <div class="berkas-grid">
                    <div class="berkas-card">
                        <div class="berkas-icon"><i class="fas fa-image"></i></div>
                        <div class="berkas-details">
                            <strong>Pas Foto</strong>
                        </div>
                        <div class="berkas-action">
                            <a href="#" target="_blank" id="btnFoto" class="btn-view-berkas tooltip-trigger" title="Lihat Dokumen"><i class="fas fa-external-link-alt"></i></a>
                        </div>
                    </div>
                    <div class="berkas-card">
                        <div class="berkas-icon"><i class="fas fa-file-alt"></i></div>
                        <div class="berkas-details">
                            <strong>KRS</strong>
                        </div>
                        <div class="berkas-action">
                            <a href="#" target="_blank" id="btnKrs" class="btn-view-berkas tooltip-trigger" title="Lihat Dokumen"><i class="fas fa-external-link-alt"></i></a>
                        </div>
                    </div>
                    <div class="berkas-card">
                        <div class="berkas-icon"><i class="fas fa-money-check-alt"></i></div>
                        <div class="berkas-details">
                            <strong>Bukti Bayar</strong>
                        </div>
                        <div class="berkas-action">
                            <a href="#" target="_blank" id="btnBerkas" class="btn-view-berkas tooltip-trigger" title="Lihat Dokumen"><i class="fas fa-external-link-alt"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer-indigo">
            <form id="statusForm" method="POST" class="d-flex w-100 justify-content-between align-items-center" style="display: flex; width: 100%; justify-content: space-between; align-items: center;">
                @csrf
                @method('PATCH')
                <button type="button" class="btn-close-modal" onclick="closeDetailModal()">Batal</button>
                <div class="action-buttons-wrapper">
                    <button type="button" onclick="confirmStatus('ditolak')" class="btn-decision btn-tolak">
                        <i class="fas fa-times-circle"></i> Tolak
                    </button>
                    <button type="button" onclick="confirmStatus('diterima')" class="btn-decision btn-terima">
                        <i class="fas fa-check-circle"></i> Terima & Verifikasi
                    </button>
                </div>
                <input type="hidden" name="status" id="statusInput">
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(e, button) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Pendaftaran?',
            text: "Data pendaftaran ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }

    function confirmStatus(status) {
        const title = status === 'diterima' ? 'Verifikasi & Terima?' : 'Tolak Pendaftaran?';
        const text = status === 'diterima' 
            ? 'Mahasiswa akan resmi terdaftar di praktikum ini dan dapat mencetak kartu.' 
            : 'Pendaftaran mahasiswa ini akan ditolak.';
        const icon = status === 'diterima' ? 'success' : 'warning';
        const confirmColor = status === 'diterima' ? '#4f46e5' : '#ef4444';

        /* Tutup modal form dulu */
        closeDetailModal();

        setTimeout(() => {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('statusInput').value = status;
                    document.getElementById('statusForm').submit();
                } else {
                    // Kalau batal, buka lagi modalnya
                    const modal = document.getElementById('detailModal');
                    modal.style.display = 'flex';
                    setTimeout(() => modal.classList.add('active'), 10);
                }
            });
        }, 300); // Tunggu modal sblmny hlg
    }

    function openDetailModal(btn) {
        const data = JSON.parse(btn.dataset.detail);

        document.getElementById('modalNama').textContent = data.nama;
        document.getElementById('modalNim').innerHTML = '<i class="fas fa-id-card"></i> ' + data.nim;
        document.getElementById('modalValidAvatar').textContent = data.nama.charAt(0).toUpperCase();
        document.getElementById('modalPraktikum').textContent = data.praktikum;
        document.getElementById('modalKelas').textContent = data.kelas;
        document.getElementById('modalPeriode').textContent = data.periode;
        document.getElementById('modalTanggal').textContent = data.tanggal;

        // Files
        setupFileBtn('btnFoto', data.foto);
        setupFileBtn('btnKrs', data.krs);
        setupFileBtn('btnBerkas', data.berkas);

        // Update Form Action
        const form = document.getElementById('statusForm');
        form.action = `/admin/pendaftaran/${data.id}/status`;

        const modal = document.getElementById('detailModal');
        modal.style.display = 'flex';
        setTimeout(() => modal.classList.add('active'), 10);
    }

    function setupFileBtn(id, url) {
        const btn = document.getElementById(id);
        const card = btn.closest('.berkas-card');
        if (url) {
            btn.href = url;
            card.classList.remove('disabled');
            btn.classList.remove('disabled');
        } else {
            btn.href = '#';
            card.classList.add('disabled');
            btn.classList.add('disabled');
        }
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.remove('active');
        setTimeout(() => modal.style.display = 'none', 300);
    }

    // Close on click outside
    document.getElementById('detailModal').addEventListener('click', function(e) {
        if (e.target === this) closeDetailModal();
    });
</script>
@endpush

@push('styles')
<style>
    /* ========================================================
       PREMIUM INDEX PAGE DESIGN (PENDAFTARAN - INDIGO THEME)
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

    body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
    .main-content-wrapper { padding: 0 1.5rem 2rem 1.5rem; }

    /* Banner */
    .page-banner {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        padding: 2.5rem 2rem 4rem 2rem; border-radius: 0 0 2rem 2rem;
        position: relative; overflow: hidden; margin-bottom: -2rem; margin-top: -1.5rem;
        margin-left: -1.5rem; margin-right: -1.5rem; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }
    .banner-bg { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z" fill="%23ffffff" fill-opacity="0.05" fill-rule="evenodd"/%3E%3C/svg%3E'); }
    .banner-title { color: white; font-size: 1.8rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.025em; }
    .banner-subtitle { color: var(--primary-light); font-size: 0.95rem; margin: 0; opacity: 0.9; }

    .btn-custom { padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; transition: all 0.3s; font-size: 0.9rem; }
    .btn-refresh { background: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(4px); margin-top: 10px;}
    .btn-refresh:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); color: white; }

    /* Filter Card */
    .filter-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem; margin-bottom: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); position: relative; z-index: 20; border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .filter-flex-container { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end; width: 100%; }
    .filter-item { flex: 1; min-width: 180px; }
    .search-item { flex: 1.5; min-width: 250px; }
    
    .form-label { display: block; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; font-size: 0.9rem; }
    
    .select-wrapper { position: relative; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); overflow: hidden; }
    .select-wrapper::after { content: '\f107'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
    .select-wrapper select { appearance: none; width: 100%; border: none; background: transparent; padding: 0.75rem 2.5rem 0.75rem 1rem; font-size: 0.95rem; color: var(--text-main); cursor: pointer; }
    .select-wrapper select:focus { outline: none; background: white; }
    .select-wrapper:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

    .search-input-wrapper { display: flex; align-items: center; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 0; transition: all 0.3s; overflow: hidden; }
    .search-input-wrapper:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); background: white; }
    .form-control-custom { border: none; background: transparent; padding: 0.75rem 1rem; width: 100%; font-size: 0.95rem; color: var(--text-main); }
    .form-control-custom:focus { outline: none; }
    
    .btn-search { background: var(--primary-color); color: white; border: none; width: 42px; height: 42px; border-radius: var(--radius-lg); font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);}
    .btn-search:hover { transform: translateY(-2px); box-shadow: 0 6px 10px -1px rgba(79, 70, 229, 0.3); }
    
    .btn-reset { background: #fee2e2; color: #ef4444; border: none; width: 42px; height: 42px; border-radius: var(--radius-lg); cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; text-decoration: none;}
    .btn-reset:hover { background: #ef4444; color: white; transform: translateY(-2px); }

    /* Data Card & Premium Table */
    .data-card { background: white; border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8); padding: 0 0.5rem; }
    .premium-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .premium-table th { background: #fdfdfd; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1.25rem 1rem; border-bottom: 2px solid var(--border-color); white-space: nowrap; }
    .premium-table td { padding: 1.25rem 1rem; vertical-align: middle; border-bottom: 1px solid var(--border-color); color: var(--text-main); }
    .premium-table th:first-child, .premium-table td:first-child { padding-left: 1.5rem; }
    .premium-table th:last-child, .premium-table td:last-child { padding-right: 1.5rem; }
    .table-row-hover { transition: background-color 0.2s; }
    .table-row-hover:hover { background-color: #f8fafc; }

    /* Custom Row Elements */
    .time-info-modern { display: flex; flex-direction: column; gap: 0.3rem; align-items: flex-start; }
    .day-badge-modern { background: transparent; color: var(--text-main); font-size: 0.85rem; font-weight: 600; display: inline-block; white-space: nowrap;}
    .time-range-modern { color: var(--text-muted); font-size: 0.8rem; display: flex; align-items: center; gap: 0.35rem; font-weight: 500; white-space: nowrap;}
    
    .badge-class-modern { background: #f1f5f9; color: #475569; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; border: 1px solid #e2e8f0; display: inline-block; white-space: nowrap;}

    .course-info-modern { display: flex; flex-direction: column; gap: 0.3rem; }
    .course-name { font-weight: 700; color: var(--text-main); font-size: 0.9rem; line-height: 1.3;}
    .praktikum-detail { display: flex; align-items: center; gap: 0.4rem; font-size: 0.8rem; color: var(--text-muted); }
    .badge-ke { font-weight: 600; color: var(--primary-color);}

    .instructor-profile { display: flex; align-items: center; gap: 0.75rem; }
    .avatar-circle { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: var(--primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 2px solid white;}
    .instructor-name { font-weight: 700; color: var(--text-main); font-size: 0.9rem; }

    .status-badge-modern { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.35rem 0.75rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; white-space: nowrap;}
    .status-badge-modern.pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .status-badge-modern.success { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .status-badge-modern.danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Actions */
    .action-buttons { display: flex; gap: 0.5rem; justify-content: center; align-items: center; }
    .btn-action { width: 34px; height: 34px; border-radius: 10px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; font-size: 0.9rem; }
    .btn-action.view { background: var(--primary-light); color: var(--primary-color); }
    .btn-action.view:hover { background: var(--primary-color); color: white; transform: translateY(-2px); }
    .btn-action.delete { background: #fef2f2; color: #ef4444; }
    .btn-action.delete:hover { background: #ef4444; color: white; transform: translateY(-2px); }

    /* Empty State */
    .empty-state { text-align: center; padding: 3rem 1rem; }
    .empty-state-icon { font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem; }
    .empty-state h4 { color: var(--text-main); font-weight: 700; margin-bottom: 0.5rem; }

    /* Alerts */
    .custom-alert { display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem; border-radius: var(--radius-lg); margin-bottom: 2rem; position: relative; animation: slideDown 0.4s ease-out; }
    .success-alert { background-color: #f0fdf4; border: 1px solid #bbf7d0; }
    .alert-icon { font-size: 1.5rem; color: #16a34a; }
    .alert-content h4 { margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 700; color: #166534; }
    .alert-content p { margin: 0; font-size: 0.9rem; color: #15803d; }
    .alert-close { position: absolute; top: 1rem; right: 1rem; background: transparent; border: none; font-size: 1.1rem; cursor: pointer; color: #94a3b8; }
    .alert-close:hover { color: var(--text-main); }
    @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

    /* MODAL INDIGO THEME */
    .modal-overlay-indigo {
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);
        z-index: 10000; display: none; align-items: center; justify-content: center; opacity: 0;
        transition: opacity 0.3s ease; padding: 1rem;
    }
    .modal-overlay-indigo.active { display: flex; opacity: 1; }
    .modal-content-indigo {
        background: white; width: 100%; max-width: 550px; border-radius: var(--radius-xl);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); transform: translateY(20px);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); overflow: hidden;
        display: flex; flex-direction: column; max-height: 90vh;
    }
    .modal-overlay-indigo.active .modal-content-indigo { transform: translateY(0); }
    
    .modal-header-indigo {
        background: white; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color);
        display: flex; justify-content: space-between; align-items: center;
    }
    .modal-header-indigo h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 0; display: flex; align-items: center; gap: 0.5rem; }
    .modal-header-indigo h3 i { color: var(--primary-color); }
    .close-btn-indigo { background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--text-muted); cursor: pointer; transition: all 0.2s; }
    .close-btn-indigo:hover { background: #fee2e2; color: #ef4444; }
    
    .modal-body-indigo { overflow-y: auto; padding: 0; }
    
    .profile-banner-modal {
        background: linear-gradient(to right, #f8fafc, #f1f5f9); padding: 1.5rem;
        display: flex; align-items: center; gap: 1.25rem; border-bottom: 1px dashed var(--border-color);
    }
    .modal-avatar-large {
        width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color) 0%, #818cf8 100%);
        border-radius: 20px; color: white; display: flex; align-items: center; justify-content: center;
        font-size: 1.75rem; font-weight: 800; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3); border: 2px solid white;
    }
    .modal-profile-info h4 { margin: 0 0 0.25rem 0; color: var(--text-main); font-size: 1.25rem; font-weight: 800; }
    .modal-profile-info span { color: var(--text-muted); font-size: 0.9rem; font-family: monospace; font-weight: 600;}
    
    .modal-grid-info { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; padding: 1.5rem; }
    .info-box { background: white; padding: 1rem; border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .info-box .info-label { display: block; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem; letter-spacing: 0.05em; }
    .info-box .info-value { display: block; font-weight: 700; color: var(--text-main); font-size: 0.95rem; }
    
    .berkas-section { padding: 0 1.5rem 1.5rem 1.5rem; }
    .section-title { font-size: 0.95rem; font-weight: 800; color: var(--text-main); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
    
    .berkas-grid { display: flex; flex-direction: column; gap: 0.75rem; }
    .berkas-card { display: flex; align-items: center; padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; gap: 1rem; transition: background 0.2s;}
    .berkas-card:hover { background: white; border-color: var(--primary-light); }
    .berkas-card.disabled { opacity: 0.6; filter: grayscale(1); }
    .berkas-icon { width: 36px; height: 36px; background: var(--primary-light); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
    .berkas-details { flex: 1; }
    .berkas-details strong { display: block; font-size: 0.9rem; color: var(--text-main); font-weight: 700; }
    .btn-view-berkas { width: 32px; height: 32px; background: white; color: var(--primary-color); border: 1px solid var(--primary-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .btn-view-berkas:hover { background: var(--primary-color); color: white; }
    .btn-view-berkas.disabled { pointer-events: none; background: #e2e8f0; color: #94a3b8; border-color: transparent;}
    
    .modal-footer-indigo { background: #fdfdfd; padding: 1.25rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
    .btn-close-modal { background: white; color: var(--text-muted); border: 1px solid var(--border-color); padding: 0.6rem 1.2rem; border-radius: var(--radius-lg); font-weight: 600; cursor: pointer; transition: all 0.2s;}
    .btn-close-modal:hover { background: #f1f5f9; color: var(--text-main); }
    
    .action-buttons-wrapper { display: flex; gap: 0.75rem; }
    .btn-decision { padding: 0.6rem 1.25rem; border-radius: var(--radius-lg); font-weight: 700; font-size: 0.9rem; border: none; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s;}
    .btn-tolak { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;}
    .btn-tolak:hover { background: #ef4444; color: white; }
    .btn-terima { background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%); color: white; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3); }
    .btn-terima:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4); }

    @media (max-width: 768px) {
        .page-banner .d-flex { flex-direction: column; gap: 1rem; align-items: flex-start !important; }
        .filter-item { min-width: 100%; }
        .modal-grid-info { grid-template-columns: 1fr; }
        .modal-footer-indigo form { flex-direction: column; gap: 1rem; }
        .action-buttons-wrapper { width: 100%; display: grid; grid-template-columns: 1fr 1fr; }
        .btn-close-modal { width: 100%; }
    }
</style>
@endpush

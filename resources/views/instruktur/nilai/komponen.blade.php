@extends('layouts.instruktur')

@section('title', 'Atur Komponen Penilaian')

@section('content')
<div class="ins-dashboard">

    {{-- Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-sliders-h ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-sliders-h"></i>
                Komponen Penilaian
            </h2>
            <p class="ins-header-subtitle">
                {{ $jadwal->mata_kuliah ?? '-' }} • 
                {{ $jadwal->praktikum->nama_praktikum ?? '-' }} 
                (Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }})
            </p>
        </div>
        <div class="ins-header-actions">
            <a href="{{ route('instruktur.nilai.show', $jadwal) }}" class="ins-btn-header-outline-white">
                <i class="fas fa-arrow-left"></i> Kembali ke Rekap
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('error'))
    <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4" style="background-color: #fef2f2; color: #dc2626;">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian:</strong> {{ session('error') }}
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4" style="background-color: #ecfdf5; color: #059669;">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Alert --}}
    <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4" style="background-color: #e0f2fe; color: #0284c7;">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Informasi:</strong> Tentukan komponen penilaian (misal: Laporan, Kehadiran, UTS) beserta bobot masing-masing. Total kombinasi seluruh bobot harus tepat <strong>100%</strong>. Anda <strong>wajib</strong> mengatur komponen ini sebelum dapat menginput nilai.
    </div>

    <form action="{{ route('instruktur.nilai.store-komponen', $jadwal) }}" method="POST" id="form-komponen">
        @csrf
        
        <div class="ins-card">
            <div class="ins-card-header d-flex justify-content-between align-items-center">
                <h3 class="ins-card-title">
                    <i class="fas fa-list-ol" style="color: #059669;"></i>
                    Daftar Komponen
                </h3>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-bold" style="color: #475569; font-size: 0.95rem;">Total Bobot:</span>
                    <span id="total-bobot-badge" class="badge" style="background: #10b981; font-size: 1.1rem; padding: 0.5rem 1rem; border-radius: 8px;">0%</span>
                </div>
            </div>
            <div class="ins-card-body">
                <div class="table-responsive">
                    <table class="table ins-table mb-0" id="komponen-table">
                        <thead>
                            <tr>
                                <th width="60%">Nama Komponen</th>
                                <th width="30%">Bobot (%)</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(old('komponen'))
                                @foreach(old('komponen') as $index => $k)
                                <tr class="komponen-row">
                                    <td>
                                        <input type="text" name="komponen[{{$index}}][nama]" class="form-control" placeholder="Contoh: Laporan Mingguan" value="{{ $k['nama'] }}" required>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" name="komponen[{{$index}}][bobot]" class="form-control komponen-bobot" placeholder="Contoh: 30" min="0" max="100" step="0.01" value="{{ $k['bobot'] }}" required>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger btn-hapus-komponen">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            @elseif($jadwal->komponenPenilaian->count() > 0)
                                @foreach($jadwal->komponenPenilaian as $index => $komponen)
                                <tr class="komponen-row">
                                    <td>
                                        <input type="text" name="komponen[{{$index}}][nama]" class="form-control" placeholder="Contoh: Laporan Mingguan" value="{{ $komponen->nama }}" required>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" name="komponen[{{$index}}][bobot]" class="form-control komponen-bobot" placeholder="Contoh: 30" min="0" max="100" step="0.01" value="{{ $komponen->bobot }}" required>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger btn-hapus-komponen">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr class="komponen-row">
                                    <td>
                                        <input type="text" name="komponen[0][nama]" class="form-control" placeholder="Contoh: Laporan Mingguan" required>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" name="komponen[0][bobot]" class="form-control komponen-bobot" placeholder="Contoh: 30" min="0" max="100" step="0.01" required>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger btn-hapus-komponen" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-center">
                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold" id="btn-tambah-komponen">
                        <i class="fas fa-plus me-2"></i> Tambah Komponen
                    </button>
                </div>
            </div>
            <div class="ins-card-footer" style="padding: 1.5rem; background: #f8fafc; border-top: 1px solid #f1f5f9;">
                <button type="submit" class="btn btn-success fw-bold px-4" id="btn-simpan">
                    <i class="fas fa-save me-2"></i> Simpan Komponen
                </button>
            </div>
        </div>
    </form>
</div>

@endsection

@push('styles')
<style>
/* Reusing styles from show/edit (emerald green theme) */
.ins-dashboard { font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; max-width: 1200px; margin: 0 auto; }
.ins-page-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 20px; padding: 2rem 2.5rem; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden; border: 1px solid #059669; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.25); }
.ins-header-watermark { position: absolute; right: 5%; bottom: -20%; font-size: 14rem; color: rgba(255, 255, 255, 0.08); transform: rotate(15deg); z-index: 1; pointer-events: none; }
.ins-header-content { position: relative; z-index: 2; }
.ins-header-title { font-size: 1.6rem; font-weight: 800; color: #ffffff; margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 0.75rem; }
.ins-header-title i { background: rgba(255, 255, 255, 0.2); padding: 0.6rem; border-radius: 12px; font-size: 1.35rem; backdrop-filter: blur(4px); }
.ins-header-subtitle { color: rgba(255, 255, 255, 0.9); font-size: 0.95rem; margin: 0; font-weight: 500; background: rgba(0, 0, 0, 0.15); padding: 0.4rem 0.8rem; border-radius: 8px; display: inline-block; }
.ins-header-actions { position: relative; z-index: 2; }
.ins-btn-header-outline-white { background: transparent; color: white; padding: 0.8rem 1.5rem; border-radius: 12px; font-size: 0.95rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.6rem; border: 2px solid rgba(255, 255, 255, 0.5); transition: all 0.25s; }
.ins-btn-header-outline-white:hover { background: rgba(255, 255, 255, 0.15); border-color: white; color: white; }
.ins-card { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04); border: 1px solid #f1f5f9; overflow: hidden; margin-bottom: 2rem; }
.ins-card-header { padding: 1.5rem; border-bottom: 1px solid #f1f5f9; }
.ins-card-title { font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 0.6rem; }
.ins-card-body { padding: 1.5rem; }
.ins-table th { background: #f8fafc; font-size: 0.85rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; }
.ins-table td { vertical-align: middle; padding: 1rem 0.75rem; border-bottom: 1px solid #f1f5f9; }
.form-control { border-radius: 8px; border: 1px solid #cbd5e1; padding: 0.6rem 1rem; }
.form-control:focus { border-color: #10b981; box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25); }
.input-group-text { border-radius: 0 8px 8px 0; background: #f1f5f9; border-color: #cbd5e1; font-weight: 600; color: #64748b; }
.input-group .form-control { border-radius: 8px 0 0 8px; }
.btn-hapus-komponen { border-radius: 8px; width: 36px; height: 36px; display: inline-flex; justify-content: center; align-items: center; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('#komponen-table tbody');
    const btnTambah = document.getElementById('btn-tambah-komponen');
    const badgeBobot = document.getElementById('total-bobot-badge');
    const formKomponen = document.getElementById('form-komponen');
    let rowCount = tableBody.querySelectorAll('tr').length;

    function updateTotalBobot() {
        let total = 0;
        document.querySelectorAll('.komponen-bobot').forEach(input => {
            const val = parseFloat(input.value);
            if (!isNaN(val)) total += val;
        });
        
        // Fix floating point issues
        total = Math.round(total * 100) / 100;
        
        badgeBobot.textContent = total + '%';
        
        if (total === 100) {
            badgeBobot.style.background = '#10b981'; // Green
        } else if (total > 100) {
            badgeBobot.style.background = '#ef4444'; // Red
        } else {
            badgeBobot.style.background = '#f59e0b'; // Yellow/Orange
        }

        updateDeleteButtons();
    }

    function updateDeleteButtons() {
        const rows = document.querySelectorAll('.komponen-row');
        const btns = document.querySelectorAll('.btn-hapus-komponen');
        
        if (rows.length === 1) {
            btns[0].disabled = true;
        } else {
            btns.forEach(btn => btn.disabled = false);
        }
    }

    btnTambah.addEventListener('click', function() {
        const newRow = document.createElement('tr');
        newRow.className = 'komponen-row';
        newRow.innerHTML = `
            <td>
                <input type="text" name="komponen[${rowCount}][nama]" class="form-control" placeholder="Contoh: Kuis" required>
            </td>
            <td>
                <div class="input-group">
                    <input type="number" name="komponen[${rowCount}][bobot]" class="form-control komponen-bobot" placeholder="Contoh: 20" min="0" max="100" step="0.01" required>
                    <span class="input-group-text">%</span>
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger btn-hapus-komponen">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tableBody.appendChild(newRow);
        rowCount++;
        
        // Re-attach events
        attachRowEvents(newRow);
        updateDeleteButtons();
        updateTotalBobot();
    });

    function attachRowEvents(row) {
        row.querySelector('.komponen-bobot').addEventListener('input', updateTotalBobot);
        row.querySelector('.btn-hapus-komponen').addEventListener('click', function() {
            if (document.querySelectorAll('.komponen-row').length > 1) {
                row.remove();
                updateTotalBobot();
            }
        });
    }

    // Attach to existing rows
    document.querySelectorAll('.komponen-row').forEach(row => attachRowEvents(row));

    // Initial calculation
    updateTotalBobot();

    formKomponen.addEventListener('submit', function(e) {
        let total = 0;
        document.querySelectorAll('.komponen-bobot').forEach(input => {
            const val = parseFloat(input.value);
            if (!isNaN(val)) total += val;
        });

        total = Math.round(total * 100) / 100;

        if (total !== 100) {
            e.preventDefault();
            alert('Gagal menyimpan! Total bobot harus persis 100%. Saat ini: ' + total + '%');
        }
    });
});
</script>
@endpush

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua Kartu Kontrol</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ========================================================
           RESET & BASE
           ======================================================== */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        @page { size: A4; margin: 10mm; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            color: #000;
            background: #f1f5f9;
            line-height: 1.3;
        }

        /* ========================================================
           SCREEN-ONLY: Premium Preview Header
           ======================================================== */
        .preview-toolbar {
            background: linear-gradient(135deg, #3730a3 0%, #4f46e5 50%, #6366f1 100%);
            color: white;
            padding: 0;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            box-shadow: 0 4px 25px rgba(79, 70, 229, 0.35);
            font-family: 'Inter', sans-serif;
        }

        .toolbar-pattern {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        }

        .toolbar-inner {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.25rem 2rem;
            position: relative; z-index: 2;
        }

        .toolbar-left { display: flex; align-items: center; gap: 1rem; }

        .toolbar-icon {
            width: 48px; height: 48px; border-radius: 14px;
            background: rgba(255,255,255,0.15); backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; border: 1px solid rgba(255,255,255,0.1);
        }

        .toolbar-title { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.025em; }
        .toolbar-subtitle { font-size: 0.85rem; opacity: 0.8; font-weight: 400; margin-top: 2px; }

        .toolbar-actions { display: flex; gap: 0.75rem; }

        .btn-toolbar {
            padding: 0.75rem 1.5rem; border-radius: 50px; font-size: 0.9rem;
            font-weight: 700; cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.5rem;
            font-family: 'Inter', sans-serif; transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .btn-toolbar-back {
            background: rgba(255,255,255,0.15); color: white;
            backdrop-filter: blur(4px);
        }
        .btn-toolbar-back:hover { background: rgba(255,255,255,0.25); transform: translateY(-1px); }

        .btn-toolbar-print {
            background: white; color: #4f46e5; border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .btn-toolbar-print:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }

        /* ========================================================
           SCREEN-ONLY: Info Box
           ======================================================== */
        .content-wrapper {
            margin-top: 100px; padding: 2rem;
            max-width: 1000px; margin-left: auto; margin-right: auto;
            font-family: 'Inter', sans-serif;
        }

        .summary-box {
            background: white; border-radius: 20px; padding: 2rem 2.5rem;
            display: flex; align-items: center; gap: 2rem;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            margin-bottom: 2rem; border: 1px solid #e2e8f0;
        }

        .summary-icon {
            width: 64px; height: 64px; border-radius: 18px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem; flex-shrink: 0;
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.25);
        }

        .summary-text h2 {
            font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.25rem;
        }
        .summary-text p {
            color: #64748b; font-size: 0.95rem; line-height: 1.5;
        }
        .summary-text .highlight {
            color: #4f46e5; font-weight: 700;
        }

        .cards-preview-label {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .cards-preview-label i { color: #4f46e5; }

        /* ========================================================
           PRINT CARDS (formal style, preserved for printing)
           ======================================================== */
        .kartu-kontrol {
            width: 180mm; margin: 0 auto 24px; padding: 12mm;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-radius: 12px;
            page-break-inside: avoid; page-break-after: always;
            border: 1px solid #e2e8f0;
            transition: box-shadow 0.3s;
        }

        .kartu-kontrol:hover { box-shadow: 0 8px 30px rgba(0,0,0,0.12); }
        .kartu-kontrol:last-child { page-break-after: auto; }

        /* Kartu Header */
        .kartu-header {
            display: flex; align-items: flex-start;
            justify-content: space-between; margin-bottom: 12px;
        }

        .logo-placeholder {
            width: 40px; height: 40px; border: 1px solid #333;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 7pt;
        }

        .header-center { flex: 1; text-align: center; }

        .kartu-title {
            font-size: 14pt; font-weight: bold; margin: 0; letter-spacing: 1.5px;
        }

        .header-line { height: 1px; background: #000; margin: 2px 15px; }
        .header-line.thick { height: 2px; margin: 4px 15px; }

        .lab-name { font-size: 9pt; font-weight: bold; margin: 2px 0; }
        .univ-name { font-size: 8pt; font-weight: bold; margin: 0; }
        .mata-kuliah { font-size: 10pt; font-weight: bold; margin: 4px 0 0; text-transform: uppercase; }

        /* Student Info */
        .student-info-section {
            display: flex; justify-content: space-between; margin: 12px 0;
        }

        .student-data { flex: 1; }

        .info-table { border-collapse: collapse; }
        .info-table td { padding: 2px 0; font-size: 9pt; vertical-align: top; }
        .info-table .label { width: 70px; }
        .info-table .separator { width: 10px; text-align: center; }
        .info-table .value { font-weight: bold; }

        .student-photo {
            width: 70px; height: 90px; border: 1px solid #333;
            display: flex; align-items: center; justify-content: center;
            background: #f8f8f8; overflow: hidden;
        }

        .photo-img { width: 100%; height: 100%; object-fit: cover; }
        .photo-placeholder { font-size: 7pt; color: #999; text-align: center; }

        /* Attendance Table */
        .attendance-section { margin: 10px 0; }

        .attendance-table { width: 100%; border-collapse: collapse; font-size: 8pt; }
        .attendance-table th, .attendance-table td { border: 1px solid #333; padding: 4px 6px; }
        .attendance-table th { background: #f0f0f0; font-weight: bold; text-align: center; }
        .attendance-table .col-no { width: 25px; text-align: center; }
        .attendance-table .col-tanggal { width: 70px; text-align: center; }
        .attendance-table .col-paraf { width: 50px; text-align: center; }
        .attendance-table tbody td { height: 22px; }

        /* Footer Signature */
        .kartu-footer { margin-top: 15px; display: flex; justify-content: flex-end; }
        .signature-section { text-align: center; min-width: 150px; }
        .signature-section p { margin: 0; font-size: 9pt; }
        .signature-section .title { margin-bottom: 40px; }
        .signature-section .name-bold { font-weight: bold; text-decoration: underline; }

        /* ========================================================
           PRINT OVERRIDES
           ======================================================== */
        @media print {
            .preview-toolbar { display: none !important; }
            .summary-box { display: none !important; }
            .cards-preview-label { display: none !important; }

            .content-wrapper { margin-top: 0; padding: 0; max-width: none; }

            body { background: white; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

            .kartu-kontrol {
                box-shadow: none; margin: 0 auto; width: 100%;
                border-radius: 0; border: none;
            }
        }

        /* ========================================================
           ANIMATIONS
           ======================================================== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .summary-box { animation: fadeInUp 0.5s ease-out forwards; }
        .kartu-kontrol { animation: fadeInUp 0.4s ease-out forwards; opacity: 0; }
    </style>
</head>
<body>
    {{-- Premium Preview Toolbar --}}
    <div class="preview-toolbar">
        <div class="toolbar-pattern"></div>
        <div class="toolbar-inner">
            <div class="toolbar-left">
                <div class="toolbar-icon">
                    <i class="fas fa-print"></i>
                </div>
                <div>
                    <div class="toolbar-title">Cetak Kartu Kontrol</div>
                    <div class="toolbar-subtitle">{{ $allKartuKontrol->count() }} kartu siap dicetak</div>
                </div>
            </div>
            <div class="toolbar-actions">
                <a href="{{ route('admin.peserta.index') }}" class="btn-toolbar btn-toolbar-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button onclick="window.print()" class="btn-toolbar btn-toolbar-print">
                    <i class="fas fa-print"></i> Cetak Sekarang
                </button>
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        {{-- Summary Box --}}
        <div class="summary-box">
            <div class="summary-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="summary-text">
                <h2>Total: <span class="highlight">{{ $allKartuKontrol->count() }}</span> Kartu Kontrol</h2>
                <p>Pratinjau di bawah ini menampilkan semua kartu kontrol yang akan dicetak. Klik tombol <strong>"Cetak Sekarang"</strong> di toolbar atas untuk memulai proses pencetakan.</p>
            </div>
        </div>

        <div class="cards-preview-label">
            <i class="fas fa-eye"></i> Pratinjau Kartu Kontrol
        </div>

        {{-- Loop Kartu --}}
        @foreach($allKartuKontrol as $index => $kartu)
        <div class="kartu-kontrol" style="animation-delay: {{ $index * 0.05 }}s;">
            {{-- Header --}}
            <div class="kartu-header">
                <div class="logo-placeholder">UMPAR</div>
                <div class="header-center">
                    <h1 class="kartu-title">KARTU KONTROL</h1>
                    <div class="header-line"></div>
                    <h2 class="lab-name">LABORATORIUM TEKNIK INFORMATIKA</h2>
                    <h3 class="univ-name">UNIVERSITAS MUHAMMADIYAH PAREPARE</h3>
                    <div class="header-line thick"></div>
                    <h2 class="mata-kuliah">{{ $kartu['jadwal']->mata_kuliah ?? 'PRAKTIKUM' }}</h2>
                </div>
                <div class="logo-placeholder">LOGO</div>
            </div>

            {{-- Student Info --}}
            <div class="student-info-section">
                <div class="student-data">
                    <table class="info-table">
                        <tr>
                            <td class="label">NIM</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $kartu['user']->nim ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Nama</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $kartu['user']->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kelas</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $kartu['pendaftaran']->kelas->nama_kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Praktikum Ke</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $kartu['pendaftaran']->periode->praktikum_ke_romawi ?? $kartu['pendaftaran']->periode->praktikum_ke }}</td>
                        </tr>
                    </table>
                </div>
                <div class="student-photo">
                    @if($kartu['pendaftaran']->kartu_kontrol_path)
                        <img src="{{ asset('storage/' . $kartu['pendaftaran']->kartu_kontrol_path) }}" alt="Foto" class="photo-img">
                    @else
                        <div class="photo-placeholder">PAS<br>FOTO<br>3x4</div>
                    @endif
                </div>
            </div>

            {{-- Attendance Table --}}
            <div class="attendance-section">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th class="col-no">No.</th>
                            <th class="col-tanggal">Tanggal</th>
                            <th>Uraian Materi</th>
                            <th class="col-paraf">Paraf</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= 10; $i++)
                            <tr>
                                <td class="col-no">{{ $i }}.</td>
                                <td class="col-tanggal"></td>
                                <td></td>
                                <td class="col-paraf"></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            {{-- Footer --}}
            <div class="kartu-footer">
                <div class="signature-section">
                    <p>Parepare, _____________</p>
                    <p class="title">Kepala LAB TI,</p>
                    <p class="signature-line">&nbsp;</p>
                    <p class="name-bold">Ir. Untung Suwardoyo, S.Kom., M.T., I.P.P.</p>
                    <p>NBM. 1288 973</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>

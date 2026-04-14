<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Sertifikat - {{ $jadwal->praktikum->nama_praktikum ?? 'Praktikum' }} ({{ $jadwal->kelas->nama_kelas ?? '' }})</title>
    <style>
        @page { size: A4 landscape; margin: 0; }
        body { margin: 0; font-family: 'Times New Roman', serif; background: #fff; }

        .certificate-container {
            width: 297mm;
            height: 210mm;
            padding: 15mm 20mm;
            box-sizing: border-box;
            position: relative;
            border: 8px double #0f766e;
            page-break-after: always;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .certificate-container:last-child {
            page-break-after: auto;
        }

        /* Decorative corners */
        .certificate-container::before {
            content: '';
            position: absolute;
            top: 8px; left: 8px; right: 8px; bottom: 8px;
            border: 2px solid #0f766e;
            pointer-events: none;
        }

        .header { text-align: center; margin-bottom: 10px; }
        .logo-placeholder {
            width: 70px; height: 70px; background: #0f766e; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px; color: white; font-weight: bold; font-family: sans-serif; font-size: 20px;
        }
        .univ-name { font-size: 20px; font-weight: bold; text-transform: uppercase; color: #333; margin: 0; }
        .lab-name { font-size: 14px; color: #666; margin: 4px 0 0; }

        .title {
            font-size: 42px; font-weight: bold; color: #0f766e;
            margin: 15px 0; letter-spacing: 3px; text-transform: uppercase;
            text-align: center;
        }

        .content { text-align: center; flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .sub-text { font-size: 16px; color: #666; margin-bottom: 5px; }
        .name {
            font-size: 32px; font-weight: bold;
            border-bottom: 2px solid #ccc; display: inline-block;
            padding: 0 30px 8px; margin: 10px 0; color: #000;
        }
        .text { font-size: 18px; line-height: 1.6; color: #444; max-width: 700px; margin: 0 auto; }
        .highlight { font-weight: bold; color: #0f766e; }

        .footer {
            display: flex; justify-content: space-between; align-items: flex-end;
            padding-top: 20px;
        }
        .qr-section { text-align: center; }
        .qr-text { font-size: 9px; color: #888; margin-top: 6px; }
        .signature { text-align: center; }
        .sign-line { border-bottom: 1px solid #000; width: 200px; margin-bottom: 5px; }

        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        /* No-print toolbar */
        .print-toolbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 9999;
            background: #1e293b; color: white; padding: 12px 24px;
            display: flex; justify-content: space-between; align-items: center;
            font-family: 'Inter', sans-serif; box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .print-toolbar span { font-size: 14px; font-weight: 600; }
        .print-toolbar button {
            background: #10b981; color: white; border: none; padding: 8px 24px;
            border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 14px;
        }
        .print-toolbar button:hover { background: #059669; }

        @media print {
            .print-toolbar { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="print-toolbar">
        <span><i class="fas fa-certificate"></i> {{ count($sertifikats) }} Sertifikat — {{ $jadwal->praktikum->nama_praktikum ?? '' }} ({{ $jadwal->kelas->nama_kelas ?? '' }})</span>
        <button onclick="window.print()">🖨️ Cetak Semua</button>
    </div>

    @foreach($sertifikats as $item)
        @php
            $s = $item['sertifikat'];
            $p = $item['pendaftaran'];
            $qr = $item['qrcode'];
        @endphp
        <div class="certificate-container">
            <div class="header">
                <div class="logo-placeholder">UP</div>
                <div class="univ-name">Universitas Muhammadiyah Parepare</div>
                <div class="lab-name">Laboratorium Praktikum Terpadu</div>
            </div>

            <div class="content">
                <div class="title">Sertifikat Praktikum</div>
                <div class="sub-text">Nomor: {{ strtoupper(substr($s->kode_unik, 0, 8)) }}</div>
                <div class="text" style="margin-bottom: 10px;">Diberikan kepada:</div>
                <div class="name">{{ $p->peserta->nama ?? '-' }}</div>
                <div class="text">
                    NIM: <strong>{{ $p->peserta->nim ?? '-' }}</strong>
                </div>
                <div class="text" style="margin-top: 10px;">
                    Atas kelulusannya dalam mengikuti kegiatan praktikum<br>
                    <span class="highlight">{{ $p->praktikum->nama_praktikum ?? '-' }}</span>
                </div>
                <div class="text" style="margin-top: 8px;">
                    Diselenggarakan pada Periode <span class="highlight">{{ $p->periode->nama_periode ?? '-' }}</span>
                </div>
            </div>

            <div class="footer">
                <div class="qr-section">
                    <div class="qr-code">{!! $qr !!}</div>
                    <div class="qr-text">Scan untuk verifikasi keaslian</div>
                </div>
                <div class="signature">
                    <div style="margin-bottom: 60px;">Parepare, {{ $s->tanggal_terbit->format('d F Y') }}</div>
                    <div class="sign-line"></div>
                    <div>Kepala Laboratorium</div>
                </div>
            </div>
        </div>
    @endforeach

</body>
</html>

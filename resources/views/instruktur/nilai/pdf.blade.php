<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Rekapitulasi Nilai - {{ $jadwal->mata_kuliah }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #0f172a;
        }
        .header p {
            margin: 0;
            font-size: 14px;
            color: #475569;
            font-weight: bold;
        }
        .stats-container {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .stats-container td {
            width: 25%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            text-align: center;
            vertical-align: top;
        }
        .stats-title {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
        }
        .stats-value {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            display: block;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #94a3b8;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #f1f5f9;
            font-size: 11px;
            text-transform: uppercase;
            color: #475569;
        }
        .text-center {
            text-align: center !important;
        }
        .grade-badge {
            display: inline-block;
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            border-radius: 4px;
            font-weight: bold;
            border: 1px solid;
            font-size: 12px;
        }
        .grade-A { background: #ecfdf5; color: #059669; border-color: #a7f3d0; }
        .grade-B { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
        .grade-C { background: #fffbeb; color: #d97706; border-color: #fde68a; }
        .grade-DE { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
        .grade-none { background: #f1f5f9; color: #64748b; border-color: #e2e8f0; }
        .footer {
            margin-top: 50px;
            width: 100%;
        }
        .signature-box {
            float: right;
            width: 250px;
            text-align: center;
        }
    </style>
</head>
<body>

    @php
        $nilaiList = $pendaftaran->pluck('nilai.nilai_akhir')->filter(function ($value) {
            return !is_null($value);
        });
        
        $rataRata = $nilaiList->count() > 0 ? number_format($nilaiList->avg(), 2) : '0.00';
        $nilaiTertinggi = $nilaiList->count() > 0 ? number_format($nilaiList->max(), 2) : '0.00';
        $nilaiTerendah = $nilaiList->count() > 0 ? number_format($nilaiList->min(), 2) : '0.00';
        $sudahDinilai = $nilaiList->count();
        $totalPeserta = $pendaftaran->count();
    @endphp

    <div class="header">
        <h2>Rekapitulasi Nilai</h2>
        <p>{{ $jadwal->mata_kuliah ?? '-' }} • Praktikum {{ $jadwal->praktikum->nama_praktikum ?? '-' }} (Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }})</p>
    </div>

    @if($totalPeserta > 0)
    <table class="stats-container">
        <tr>
            <td>
                <span class="stats-title">Rata-rata Kelas</span>
                <span class="stats-value">{{ $rataRata }}</span>
            </td>
            <td>
                <span class="stats-title">Nilai Tertinggi</span>
                <span class="stats-value">{{ $nilaiTertinggi }}</span>
            </td>
            <td>
                <span class="stats-title">Nilai Terendah</span>
                <span class="stats-value">{{ $nilaiTerendah }}</span>
            </td>
            <td>
                <span class="stats-title">Status Penilaian</span>
                <span class="stats-value">{{ $sudahDinilai }}/{{ $totalPeserta }}</span>
            </td>
        </tr>
    </table>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">NIM</th>
                <th width="30%">Nama Mahasiswa</th>
                @if($jadwal->komponenPenilaian && $jadwal->komponenPenilaian->count() > 0)
                    @foreach($jadwal->komponenPenilaian as $komp)
                        <th class="text-center">{{ \Illuminate\Support\Str::limit($komp->nama, 8) }}</th>
                    @endforeach
                @endif
                <th width="12%" class="text-center">Nilai Akhir</th>
                <th width="8%" class="text-center">Grade</th>
                <th width="20%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftaran as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $p->peserta->nim ?? '-' }}</td>
                <td>{{ $p->peserta->nama ?? '-' }}</td>
                @if($jadwal->komponenPenilaian && $jadwal->komponenPenilaian->count() > 0)
                    @foreach($jadwal->komponenPenilaian as $komp)
                        @php
                            $nk = $p->nilaiKomponen->where('komponen_id', $komp->id)->first();
                        @endphp
                        <td class="text-center">
                            {{ $nk && $nk->nilai !== null ? rtrim(rtrim(number_format($nk->nilai, 2), '0'), '.') : '-' }}
                        </td>
                    @endforeach
                @endif
                <td class="text-center">
                    {{ $p->nilai && $p->nilai->nilai_akhir !== null ? rtrim(rtrim(number_format($p->nilai->nilai_akhir, 2), '0'), '.') : '-' }}
                </td>
                <td class="text-center">
                    @if($p->nilai && $p->nilai->nilai_akhir !== null)
                        @php
                            $nilai = $p->nilai->nilai_akhir;
                            $grade = $nilai >= 85 ? 'A' : ($nilai >= 70 ? 'B' : ($nilai >= 55 ? 'C' : ($nilai >= 40 ? 'D' : 'E')));
                            // Dinamis DOMPDF class
                            $gradeClass = $nilai >= 85 ? 'grade-A' : ($nilai >= 70 ? 'grade-B' : ($nilai >= 55 ? 'grade-C' : 'grade-DE'));
                        @endphp
                        <span class="grade-badge {{ $gradeClass }}">{{ $grade }}</span>
                    @else
                        <span class="grade-badge grade-none">-</span>
                    @endif
                </td>
                <td>{{ $p->nilai->catatan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Dicetak pada: {{ now()->format('d M Y') }}</p>
            <br><br><br><br>
            <p><strong>{{ Auth::user()->nama ?? 'Instruktur' }}</strong></p>
            <p style="margin-top:-10px; font-size: 11px; color: #64748b;">Instruktur Praktikum</p>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>

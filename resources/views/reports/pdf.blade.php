<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi - {{ $startDate->translatedFormat('F Y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2563eb; padding-bottom: 15px; }
        .header h1 { font-size: 20px; color: #1e293b; }
        .header p { color: #64748b; margin-top: 5px; }
        .meta { margin-bottom: 20px; }
        .meta p { margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #2563eb; color: white; padding: 8px 6px; text-align: left; font-size: 11px; }
        td { padding: 6px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) { background: #f8fafc; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; color: #94a3b8; }
        @media print {
            body { padding: 0; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI KARYAWAN</h1>
        <p>Periode: {{ $startDate->translatedFormat('F Y') }}</p>
        @if($department)
            <p>Departemen: {{ $department->name }}</p>
        @endif
    </div>

    <div class="meta">
        <p><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y H:i') }}</p>
        <p><strong>Jumlah Karyawan:</strong> {{ count($reportData) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th class="text-center">Hadir</th>
                <th class="text-center">Terlambat</th>
                <th class="text-center">Lembur (m)</th>
                <th class="text-center">Pulang Awal</th>
                <th class="text-center">Total Jam</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $data['employee']->employee_id }}</td>
                    <td>{{ $data['employee']->name }}</td>
                    <td>{{ $data['employee']->department?->name ?? '-' }}</td>
                    <td class="text-center font-bold">{{ $data['total_hadir'] }}</td>
                    <td class="text-center">{{ $data['total_terlambat'] }}</td>
                    <td class="text-center">{{ $data['total_lembur_menit'] }}</td>
                    <td class="text-center">{{ $data['total_pulang_awal'] }}</td>
                    <td class="text-center font-bold">{{ $data['total_jam_kerja'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh sistem AbsensiKu pada {{ now()->translatedFormat('d F Y H:i:s') }}</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Jadwal Kereta</title>
    <style>
        @page { margin: 26px 24px 38px; }
        body { font-family: DejaVu Sans, sans-serif; color: #20283e; font-size: 10px; }
        .header { border-bottom: 3px solid #3154b7; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { color: #3154b7; font-size: 21px; font-weight: bold; letter-spacing: 2px; }
        .subtitle { color: #6b7280; margin-top: 4px; }
        h1 { font-size: 17px; margin: 18px 0 5px; }
        .meta { color: #6b7280; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef2fb; color: #3c4b69; font-size: 8px; text-align: left; text-transform: uppercase; letter-spacing: .3px; }
        th, td { border: 1px solid #d9dfeb; padding: 8px 7px; vertical-align: middle; }
        tr:nth-child(even) td { background: #fafbfe; }
        .image { width: 72px; height: 42px; object-fit: cover; }
        .empty { text-align: center; color: #777; padding: 22px; }
        .footer { position: fixed; bottom: -22px; left: 0; right: 0; border-top: 1px solid #d9dfeb; padding-top: 7px; color: #7b8496; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">HARIS RAILWAYS</div>
        <div class="subtitle">Sistem Informasi Jadwal Kereta Api</div>
    </div>
    <h1>Laporan Data Jadwal Kereta</h1>
    <div class="meta">Dicetak {{ now()->format('d-m-Y H:i') }} · Total {{ $jadwals->count() }} jadwal</div>
    <table>
        <thead>
            <tr>
                <th>ID Jadwal</th>
                <th>Gambar</th>
                <th>Nama Kereta</th>
                <th>Stasiun Awal</th>
                <th>Stasiun Tujuan</th>
                <th>Waktu Keberangkatan</th>
                <th>Waktu Kedatangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwals as $jadwal)
                <tr>
                    <td>{{ $jadwal->id_jadwal }}</td>
                    <td>@if($jadwal->gambar_pdf)<img class="image" src="{{ $jadwal->gambar_pdf }}" alt="">@else—@endif</td>
                    <td>{{ $jadwal->nama_kereta }}</td>
                    <td>{{ $jadwal->stasiun_awal }}</td>
                    <td>{{ $jadwal->stasiun_tujuan }}</td>
                    <td>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</td>
                    <td>{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Belum ada data jadwal.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">Haris Railways · Laporan jadwal perjalanan kereta</div>
</body>
</html>

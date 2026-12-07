@php $fmt = fn($n) => number_format($n, 0, ',', '.'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 22px 28px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 8.5px; color: #000; }
    table.meta td { padding: 1px 4px; vertical-align: top; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table.data th, table.data td { border: 1px solid #000; padding: 3px 4px; }
    table.data th { text-align: center; background: #eee; }
    .r { text-align: right; } .c { text-align: center; }
    table.ttd { width: 100%; margin-top: 14px; }
    table.ttd td { width: 33%; text-align: center; vertical-align: top; }
</style>
</head>
<body>
    <table class="meta">
        <tr><td>Daftar</td><td>:</td><td>{{ $judul }}</td></tr>
        <tr><td>Satker</td><td>:</td><td>{{ $s['satker'] }}</td></tr>
        <tr><td>Tahun Anggaran</td><td>:</td><td>{{ $tahun }}</td></tr>
        <tr><td>Program</td><td>:</td><td>{{ $s['program'] }}</td></tr>
        <tr><td>Aktivitas</td><td>:</td><td>{{ $s['aktivitas'] }}</td></tr>
        <tr><td>KRO</td><td>:</td><td>{{ $s['kro'] }}</td></tr>
        <tr><td>RO</td><td>:</td><td>{{ $s['ro'] }}</td></tr>
        <tr><td>Komponen</td><td>:</td><td>{{ $s['komponen'] }}</td></tr>
        <tr><td>Mata Anggaran</td><td>:</td><td>{{ $s['mata_anggaran'] }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No.</th><th>Nama</th><th>Gol</th><th>Bertugas Sebagai</th><th>Vol (Dok)</th>
                <th>Upah/Volume (Rp)</th><th>Jumlah Bruto (Rp)</th><th>PPH 21 (Rp)</th>
                <th>Jumlah Bersih (Rp)</th><th>Nomor Rekening</th>
            </tr>
            <tr>
                @foreach (range(1, 10) as $n)<th>({{ $n }})</th>@endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r['nama'] }}</td>
                    <td class="c">{{ $r['gol'] }}</td>
                    <td class="c">{{ $s['bertugas_sebagai'] }}</td>
                    <td class="c">{{ $r['vol'] }}</td>
                    <td class="r">{{ $fmt($upah) }}</td>
                    <td class="r">{{ $fmt($r['bruto']) }}</td>
                    <td class="r">{{ $r['pph'] ? $fmt($r['pph']) : '-' }}</td>
                    <td class="r">{{ $fmt($r['bersih']) }}</td>
                    <td class="c">{{ $r['rekening'] ?: '-' }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="c"><b>Jumlah</b></td>
                <td class="c"><b>{{ $fmt($total['vol']) }}</b></td>
                <td></td>
                <td class="r"><b>{{ $fmt($total['bruto']) }}</b></td>
                <td class="r"><b>{{ $fmt($total['pph']) }}</b></td>
                <td class="r"><b>{{ $fmt($total['bersih']) }}</b></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p style="margin: 6px 0 0;">Terbilang : <b>{{ $terbilang }}</b></p>

    <table class="ttd">
        <tr>
            <td>
                Lunas pada tanggal,<br>Bendahara Pengeluaran,<br>{{ $s['satker'] }}<br><br><br><br>
                {{ $s['bendahara_nama'] }}<br>NIP. {{ $s['bendahara_nip'] }}
            </td>
            <td>
                Setuju Dibayar<br>Pejabat Pembuat Komitmen<br><br><br><br><br>
                {{ $s['ppk_nama'] }}<br>NIP. {{ $s['ppk_nip'] }}
            </td>
            <td>
                {{ $s['tempat'] }}, {{ $tanggal }}<br>Pembuat Daftar,<br><br><br><br><br>
                {{ $s['pembuat_nama'] }}<br>NIP. {{ $s['pembuat_nip'] }}
            </td>
        </tr>
    </table>
</body>
</html>
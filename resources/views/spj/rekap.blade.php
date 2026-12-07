@php
    $fmt = fn($n) => number_format($n, 0, ',', '.');
    $uraian = 'Rekap ' . $judulDasar;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 22px 28px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
            color: #000;
        }

        table.meta td {
            padding: 1px 4px;
            vertical-align: top;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 3px 4px;
        }

        table.data th {
            text-align: center;
            background: #eee;
        }

        .r {
            text-align: right;
        }

        .c {
            text-align: center;
        }

        table.ttd {
            width: 100%;
            margin-top: 14px;
        }

        table.ttd td {
            width: 33%;
            text-align: center;
            vertical-align: top;
        }
    </style>
</head>

<body>
    <table class="meta">
        <tr>
            <td>Daftar</td>
            <td>:</td>
            <td>{{ $judul }}</td>
        </tr>
        <tr>
            <td>Satker</td>
            <td>:</td>
            <td>{{ $s['satker'] }}</td>
        </tr>
        <tr>
            <td>Tahun Anggaran</td>
            <td>:</td>
            <td>{{ $tahun }}</td>
        </tr>
        <tr>
            <td>Program</td>
            <td>:</td>
            <td>{{ $s['program'] }}</td>
        </tr>
        <tr>
            <td>Kegiatan</td>
            <td>:</td>
            <td>{{ $s['aktivitas'] }}</td>
        </tr>
        <tr>
            <td>Output</td>
            <td>:</td>
            <td>{{ $s['kro'] }}</td>
        </tr>
        <tr>
            <td>Komponen</td>
            <td>:</td>
            <td>{{ $s['komponen'] }}</td>
        </tr>
        <tr>
            <td>Mata Anggaran</td>
            <td>:</td>
            <td>{{ $s['mata_anggaran'] }}</td>
        </tr>
        <tr>
            <td>Bulan Kegiatan</td>
            <td>:</td>
            <td>{{ trim($s['bulan_kegiatan'] . ' ' . $tahun) }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width:30px">No</th>
                <th>Uraian</th>
                <th>Jumlah Dokumen</th>
                <th>Jumlah Bruto (Rp)</th>
                <th>PPH 21 (Rp)</th>
                <th>Jumlah Bersih (Rp)</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                @foreach (range(1, 7) as $n)
                    <th>({{ $n }})</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="c">1</td>
                <td>{{ $uraian }}</td>
                <td class="c">{{ $fmt($total['vol']) }}</td>
                <td class="r">{{ $fmt($total['bruto']) }}</td>
                <td class="r">{{ $total['pph'] ? $fmt($total['pph']) : '-' }}</td>
                <td class="r">{{ $fmt($total['bersih']) }}</td>
                <td></td>
            </tr>
            <tr>    
                <td colspan="3" class="c"><b>Jumlah</b></td>
                <td class="r"><b>{{ $fmt($total['bruto']) }}</b></td>
                <td class="r">{{ $total['pph'] ? $fmt($total['pph']) : '' }}</td>
                <td class="r"><b>{{ $fmt($total['bersih']) }}</b></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p style="margin: 8px 0 0;">Terbilang : <b>{{ $terbilang }}</b></p>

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

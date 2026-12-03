<?php

namespace App\Http\Controllers;

use App\Models\DataDssls;
use App\Models\DataDsrt;
use App\Models\PetugasEntry;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SpjController extends Controller
{
    private const JENIS = [
        'pemutakhiran' => 'Pemutakhiran',
        'susenas'      => 'Susenas',
        'seruti'       => 'Seruti',
    ];

    private function guard(): void
    {
        /** @var \App\Models\User|null $u */
        $u = Auth::user();

        if (!$u || (!$u->isSuperAdmin() && !$u->isAdminIpds())) {
            abort(403, 'Akses ditolak.');
        }
    }

    private function jenisFrom(Request $request): string
    {
        $j = (string) $request->input('jenis', $request->query('jenis', 'susenas'));
        return isset(self::JENIS[$j]) ? $j : 'susenas';
    }

    private function periodeOptions(string $jenis): array
    {
        return $jenis === 'seruti'
            ? ['Triwulan I', 'Triwulan II', 'Triwulan III', 'Triwulan IV']
            : ['Maret', 'September'];
    }

    private function periodeFrom(Request $request, string $jenis): string
    {
        $opsi = $this->periodeOptions($jenis);
        $p = (string) $request->input('periode', $request->query('periode', ''));
        return in_array($p, $opsi, true) ? $p : $opsi[0];
    }

    private function fields(): array
    {
        return [
            'satker',
            'program',
            'aktivitas',
            'kro',
            'ro',
            'komponen',
            'mata_anggaran',
            'bertugas_sebagai',
            'upah',
            'tempat',
            'bendahara_nama',
            'bendahara_nip',
            'ppk_nama',
            'ppk_nip',
            'pembuat_nama',
            'pembuat_nip',
            'bulan_kegiatan',
        ];
    }

    private function defaults(): array
    {
        return [
            'satker'           => 'BPS Kabupaten Ogan Ilir',
            'program'          => 'Program Penyediaan dan Pelayanan Informasi Statistik (054.01.GG)',
            'aktivitas'        => 'Penyediaan dan Pengembangan Statistik Kesejahteraan Rakyat (2906)',
            'kro'              => 'Data dan Informasi Publik (2906.BMA)',
            'ro'               => 'Publikasi/Laporan Susenas (2906.BMA.006)',
            'komponen'         => 'Dukungan Penyelenggaraan Tugas dan Fungsi Unit (005)',
            'mata_anggaran'    => 'Belanja Honor Output Kegiatan (521213)',
            'bertugas_sebagai' => 'Petugas Pengolahan',
            'upah'             => 0,
            'tempat'           => 'Indralaya',
            'bendahara_nama'   => 'Pusvitasari, S.Sos, MP.',
            'bendahara_nip'    => '198307172007012008',
            'ppk_nama'         => 'Yolanda Rizkie Aprilia, S.Tr. Stat',
            'ppk_nip'          => '199904172022012006',
            'pembuat_nama'     => 'Dea Anisa Irawan, S.Tr.Stat',
            'pembuat_nip'      => '199908102022012003',
            'bulan_kegiatan'   => '',
        ];
    }

    private function allSettings(): array
    {
        return Storage::exists('spj_settings.json')
            ? (json_decode(Storage::get('spj_settings.json'), true) ?: [])
            : [];
    }

    private function settings(string $jenis): array
    {
        return array_merge($this->defaults(), $this->allSettings()[$jenis] ?? []);
    }

    private function statusLabel($v): string
    {
        $s = strtolower(trim((string) $v));
        if ($s === '1' || $s === 'mitra') return 'Mitra';
        if ($s === '2' || $s === 'staf kabupaten') return 'Staf Kabupaten';
        return (string) $v;
    }

    /** Petugas entri beserta jumlah tugasnya (Vol) untuk jenis SPJ ini. */
    private function rows(string $jenis)
    {
        $counts = match ($jenis) {
            'pemutakhiran' => DataDssls::query()
                ->whereNotNull('petugas_entry')->where('petugas_entry', '!=', '')
                ->select('petugas_entry as kode', DB::raw('count(*) as vol'))
                ->groupBy('petugas_entry')->pluck('vol', 'kode'),
            'susenas' => DataDsrt::forProgram('susenas')
                ->whereNotNull('petugas_susenas')->where('petugas_susenas', '!=', '')
                ->select('petugas_susenas as kode', DB::raw('count(*) as vol'))
                ->groupBy('petugas_susenas')->pluck('vol', 'kode'),
            'seruti' => DataDsrt::forProgram('seruti')
                ->whereNotNull('petugas_seruti')->where('petugas_seruti', '!=', '')
                ->select('petugas_seruti as kode', DB::raw('count(*) as vol'))
                ->groupBy('petugas_seruti')->pluck('vol', 'kode'),
        };

        return PetugasEntry::whereIn('kode_petugas', $counts->keys())
            ->orderBy('nama_petugas')
            ->get()
            ->map(fn($p) => [
                'kode'     => $p->kode_petugas,
                'nama'     => $p->nama_petugas,
                'gol'      => $this->statusLabel($p->status),
                'vol'      => (int) ($counts[$p->kode_petugas] ?? 0),
                'rekening' => $p->getAttribute('nomor_rekening'),
            ])
            ->values();
    }

    public function index(Request $request)
    {
        $this->guard();
        $jenis = $this->jenisFrom($request);

        return view('spj.index', [
            'jenis'         => $jenis,
            'jenisOptions'  => self::JENIS,
            'periode'       => $this->periodeFrom($request, $jenis),
            'periodeOptions' => $this->periodeOptions($jenis),
            'tahun'         => now()->year,
            's'             => $this->settings($jenis),
            'rows'          => $this->rows($jenis),
            'tanggal'       => Carbon::now()->locale('id')->translatedFormat('j F Y'),
        ]);
    }

    public function save(Request $request)
    {
        $this->guard();
        $jenis = $this->jenisFrom($request);

        $values = $request->only($this->fields());
        $values['upah'] = max(0, (int) preg_replace('/\D/', '', (string) ($values['upah'] ?? '')));

        $all = $this->allSettings();
        $all[$jenis] = $values;
        Storage::put('spj_settings.json', json_encode($all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return redirect()
            ->route('spj.index', ['jenis' => $jenis, 'periode' => $this->periodeFrom($request, $jenis)])
            ->with('success', 'Pengaturan SPJ ' . self::JENIS[$jenis] . ' disimpan.');
    }

    private function hitung(Request $request): array
    {
        $jenis   = $this->jenisFrom($request);
        $periode = $this->periodeFrom($request, $jenis);
        $s       = array_merge($this->defaults(), $request->only($this->fields()));
        $upah    = max(0, (int) preg_replace('/\D/', '', (string) ($s['upah'] ?? '')));
        $pph     = (array) $request->input('pph', []);

        $rows = $this->rows($jenis)->map(function ($r) use ($upah, $pph) {
            $bruto = $r['vol'] * $upah;
            $p     = min($bruto, max(0, (int) ($pph[$r['kode']] ?? 0)));
            return $r + ['bruto' => $bruto, 'pph' => $p, 'bersih' => $bruto - $p];
        })->values();

        $total = [
            'vol'    => $rows->sum('vol'),
            'bruto'  => $rows->sum('bruto'),
            'pph'    => $rows->sum('pph'),
            'bersih' => $rows->sum('bersih'),
        ];

        $tahun = now()->year;

        return [
            'judulDasar' => 'Biaya Honor Petugas Pengolahan ' . self::JENIS[$jenis] . ' ' . $periode . ' ' . $tahun,
            's'          => $s,
            'upah'       => $upah,
            'tahun'      => $tahun,
            'rows'       => $rows,
            'total'      => $total,
            'terbilang'  => $this->terbilang((int) $total['bersih']),
            'tanggal'    => $request->input('tanggal') ?: Carbon::now()->locale('id')->translatedFormat('j F Y'),
        ];
    }

    public function pdf(Request $request)
    {
        $this->guard();
        $d = $this->hitung($request);

        return Pdf::loadView('spj.pdf', $d + ['judul' => $d['judulDasar']])
            ->setPaper('a4', 'landscape')
            ->stream('SPJ ' . $d['judulDasar'] . '.pdf');
    }

    public function rekap(Request $request)
    {
        $this->guard();
        $d     = $this->hitung($request);
        $judul = 'Rekap ' . $d['judulDasar'];

        return Pdf::loadView('spj.rekap', $d + ['judul' => $judul])
            ->setPaper('a4', 'landscape')
            ->stream($judul . '.pdf');
    }

    private function terbilang(int $n): string
    {
        if ($n === 0) return 'Nol Rupiah';
        return ucwords(trim($this->kata($n))) . ' Rupiah';
    }

    private function kata(int $n): string
    {
        $h = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        if ($n < 12) return $h[$n];
        if ($n < 20) return $this->kata($n - 10) . ' belas';
        if ($n < 100) return $this->kata(intdiv($n, 10)) . ' puluh' . ($n % 10 ? ' ' . $this->kata($n % 10) : '');
        if ($n < 200) return 'seratus' . ($n - 100 ? ' ' . $this->kata($n - 100) : '');
        if ($n < 1000) return $this->kata(intdiv($n, 100)) . ' ratus' . ($n % 100 ? ' ' . $this->kata($n % 100) : '');
        if ($n < 2000) return 'seribu' . ($n - 1000 ? ' ' . $this->kata($n - 1000) : '');
        if ($n < 1000000) return $this->kata(intdiv($n, 1000)) . ' ribu' . ($n % 1000 ? ' ' . $this->kata($n % 1000) : '');
        if ($n < 1000000000) return $this->kata(intdiv($n, 1000000)) . ' juta' . ($n % 1000000 ? ' ' . $this->kata($n % 1000000) : '');
        return $this->kata(intdiv($n, 1000000000)) . ' miliar' . ($n % 1000000000 ? ' ' . $this->kata($n % 1000000000) : '');
    }
}

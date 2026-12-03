@extends('layouts.app')

@php session()->now('active_tab', 'spj'); @endphp

@section('content')
    <div class="space-y-6">
        <div class="glass p-6 rounded-md">
            <h3 class="text-2xl font-bold text-bps-dark">SPJ Honor Petugas Pengolahan</h3>
            <p class="text-gray-500 text-sm">Cetak daftar honor petugas entri dalam format PDF</p>

            <form method="GET" action="{{ route('spj.index') }}" class="mt-4 flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Jenis</label>
                    <select name="jenis" onchange="this.form.submit()"
                        class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs w-48">
                        @foreach ($jenisOptions as $k => $label)
                            <option value="{{ $k }}" @selected($jenis === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label
                        class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Periode</label>
                    <select name="periode" onchange="this.form.submit()"
                        class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs w-48">
                        @foreach ($periodeOptions as $o)
                            <option value="{{ $o }}" @selected($periode === $o)>{{ $o }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Tahun
                        Anggaran</label>
                    <input type="text" value="{{ $tahun }}" readonly
                        class="rounded-xl border border-gray-200 bg-gray-100 px-3 py-2 text-xs w-32">
                </div>
            </form>
        </div>

        <form method="POST" action="{{ route('spj.pdf') }}" target="_blank" class="space-y-6">
            @csrf
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <input type="hidden" name="periode" value="{{ $periode }}">

            <div class="glass p-6 rounded-md space-y-4">
                <h4 class="font-bold text-bps-dark">Isian Dokumen</h4>
                @php
                    $fields = [
                        'satker' => 'Satker',
                        'program' => 'Program',
                        'aktivitas' => 'Aktivitas',
                        'kro' => 'KRO',
                        'ro' => 'RO',
                        'komponen' => 'Komponen',
                        'mata_anggaran' => 'Mata Anggaran',
                        'bertugas_sebagai' => 'Bertugas Sebagai',
                    ];
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($fields as $name => $label)
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">{{ $label }}</label>
                            <input type="text" name="{{ $name }}" value="{{ $s[$name] }}"
                                class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                        </div>
                    @endforeach
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Bulan
                            Kegiatan (untuk Rekap)</label>
                        <input type="text" name="bulan_kegiatan" value="{{ $s['bulan_kegiatan'] }}"
                            placeholder="September - Oktober"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Upah per
                            Volume (Rp)</label>
                        <input type="text" inputmode="numeric" id="upah" name="upah"
                            value="{{ number_format((int) $s['upah'], 0, ',', '.') }}"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Tempat</label>
                        <input type="text" name="tempat" value="{{ $s['tempat'] }}"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">Tanggal
                            Cetak</label>
                        <input type="text" name="tanggal" value="{{ $tanggal }}"
                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                    </div>
                </div>

                <h4 class="font-bold text-bps-dark pt-2">Penandatangan</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach (['bendahara' => 'Bendahara Pengeluaran', 'ppk' => 'Pejabat Pembuat Komitmen', 'pembuat' => 'Pembuat Daftar'] as $k => $label)
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">{{ $label }}
                                (Nama)
                            </label>
                            <input type="text" name="{{ $k }}_nama" value="{{ $s[$k . '_nama'] }}"
                                class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1.5">{{ $label }}
                                (NIP)</label>
                            <input type="text" name="{{ $k }}_nip" value="{{ $s[$k . '_nip'] }}"
                                class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass p-6 rounded-md overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="py-3 px-3 text-center w-10">No</th>
                            <th class="py-3 px-3 text-left">Nama</th>
                            <th class="py-3 px-3 text-left">Gol</th>
                            <th class="py-3 px-3 text-center">Vol (Dok)</th>
                            <th class="py-3 px-3 text-right">Jumlah Bruto</th>
                            <th class="py-3 px-3 text-right">PPH 21</th>
                            <th class="py-3 px-3 text-right">Jumlah Bersih</th>
                            <th class="py-3 px-3 text-left">No. Rekening</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($rows as $i => $r)
                            <tr class="spj-row" data-vol="{{ $r['vol'] }}">
                                <td class="py-2.5 px-3 text-center">{{ $i + 1 }}</td>
                                <td class="py-2.5 px-3 font-bold text-gray-800">{{ $r['nama'] }}</td>
                                <td class="py-2.5 px-3">{{ $r['gol'] }}</td>
                                <td class="py-2.5 px-3 text-center font-bold">{{ $r['vol'] }}</td>
                                <td class="py-2.5 px-3 text-right bruto">0</td>
                                <td class="py-2.5 px-3 text-right">
                                    <input type="number" min="0" name="pph[{{ $r['kode'] }}]" value="0"
                                        class="pph w-24 rounded-lg border border-gray-200 px-2 py-1 text-right text-xs">
                                </td>
                                <td class="py-2.5 px-3 text-right font-bold bersih">0</td>
                                <td class="py-2.5 px-3">{{ $r['rekening'] ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-gray-400">Belum ada petugas entri yang
                                    ditugaskan untuk jenis ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 font-black">
                            <td colspan="3" class="py-3 px-3 text-right">Jumlah</td>
                            <td class="py-3 px-3 text-center" id="t-vol">0</td>
                            <td class="py-3 px-3 text-right" id="t-bruto">0</td>
                            <td class="py-3 px-3 text-right" id="t-pph">0</td>
                            <td class="py-3 px-3 text-right" id="t-bersih">0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" formaction="{{ route('spj.save') }}" formtarget="_self"
                    class="bg-bps-dark hover:bg-black text-white px-5 py-2.5 rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Pengaturan
                </button>
                <button type="submit" class="text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md"
                    style="background: linear-gradient(135deg, #FF8C00, #ff4c10);">
                    <i class="fa-solid fa-file-pdf mr-2"></i>Cetak PDF
                </button>
                <button type="submit" formaction="{{ route('spj.rekap') }}"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md">
                    <i class="fa-solid fa-file-lines mr-2"></i>Cetak Rekap PDF
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function digits(v) {
            return String(v || '').replace(/\D/g, '');
        }

        function rupiah(n) {
            return Number(n).toLocaleString('id-ID');
        }

        function ribuan(v) {
            var d = digits(v);
            return d ? parseInt(d, 10).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
        }

        function hitungSpj() {
            var upah = parseInt(digits($('#upah').val()), 10) || 0,
                tv = 0,
                tb = 0,
                tp = 0,
                tn = 0;
            $('.spj-row').each(function() {
                var vol = parseInt($(this).data('vol'), 10) || 0;
                var bruto = vol * upah;
                var pph = Math.min(bruto, parseInt($(this).find('.pph').val(), 10) || 0);
                var bersih = bruto - pph;
                $(this).find('.bruto').text(rupiah(bruto));
                $(this).find('.bersih').text(rupiah(bersih));
                tv += vol;
                tb += bruto;
                tp += pph;
                tn += bersih;
            });
            $('#t-vol').text(rupiah(tv));
            $('#t-bruto').text(rupiah(tb));
            $('#t-pph').text(rupiah(tp));
            $('#t-bersih').text(rupiah(tn));
        }

        $(document).on('input', '#upah', function() {
            this.value = ribuan(this.value);
            hitungSpj();
        });
        $(document).on('input', '.pph', hitungSpj);
        hitungSpj();
    </script>
@endpush

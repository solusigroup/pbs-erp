<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi - {{ $sale->id_penjualan }} - PT Pinastika Bhakti Semesta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; padding: 0 !important; font-size: 10pt; }
            @page { size: A4 portrait; margin: 10mm 12mm; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-4 sm:p-8">

    @php
        $jumlahDibayar = ($sale->payment ?? 0) > 0 ? $sale->payment : $sale->tagihan;
        $isLunas = ($sale->sisa_piutang ?? 0) <= 0 || strtolower($sale->status ?? '') === 'lunas';
        $kwtSignatures = \App\Models\DocumentSignature::forDoc('kuitansi');
        $mainSig = $kwtSignatures->first();
    @endphp

    <!-- Action Toolbar (Hidden in Print) -->
    <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('cugil.sales.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold border border-slate-700 flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Penjualan</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('cugil.sales.so', $sale->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-amber-600 text-slate-300 hover:text-white text-xs font-semibold border border-slate-700 flex items-center gap-1.5 transition">
                <i class="fas fa-file-contract text-xs"></i>
                <span>Sales Order</span>
            </a>
            <a href="{{ route('cugil.sales.surat-jalan', $sale->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white text-xs font-semibold border border-slate-700 flex items-center gap-1.5 transition">
                <i class="fas fa-truck text-xs"></i>
                <span>Surat Jalan</span>
            </a>
            <a href="{{ route('cugil.sales.invoice', $sale->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-emerald-600 text-slate-300 hover:text-white text-xs font-semibold border border-slate-700 flex items-center gap-1.5 transition">
                <i class="fas fa-file-invoice text-xs"></i>
                <span>Invoice</span>
            </a>
            <a href="{{ route('cugil.sales.faktur-pajak', $sale->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-purple-600 text-slate-300 hover:text-white text-xs font-semibold border border-slate-700 flex items-center gap-1.5 transition">
                <i class="fas fa-stamp text-xs"></i>
                <span>Faktur Pajak</span>
            </a>
            <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-lg shadow-teal-500/20 flex items-center gap-2">
                <i class="fas fa-print"></i>
                <span>Cetak / PDF</span>
            </button>
        </div>
    </div>

    <!-- Paper Canvas -->
    <div class="max-w-4xl mx-auto bg-white text-slate-900 rounded-2xl shadow-2xl p-8 border border-slate-200">

        <!-- Corporate Header -->
        <div class="flex items-start justify-between pb-4 border-b-2 border-slate-950">
            <div class="flex items-center gap-4">
                <div class="h-16 w-16 shrink-0 flex items-center justify-center">
                    <img src="{{ asset('images/logo-pbs.png') }}" alt="Logo PT Pinastika Bhakti Semesta" class="h-full w-full object-contain">
                </div>
                <div>
                    <h1 class="text-xl font-black tracking-tight text-slate-950 uppercase">{{ $perusahaan->nama_perusahaan ?? 'PT PINASTIKA BHAKTI SEMESTA' }}</h1>
                    <p class="text-xs text-slate-600 mt-0.5">{{ $perusahaan->alamat ?? 'Jl. Suromulang Barat VI/20, Mojokerto, Jawa Timur' }}</p>
                    <p class="text-[11px] text-slate-500">NPWP: {{ $perusahaan->npwp ?? '0436882328602000' }} | Telp: {{ $perusahaan->telepon ?? '+62 821 4164 3495' }} | Email: {{ $perusahaan->email ?? 'kurniawan@pinastika.co.id' }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded bg-teal-900 text-white font-black text-xs uppercase tracking-wider">
                    KUITANSI PEMBAYARAN
                </span>
                <div class="mt-1 text-xs text-slate-800 font-mono font-bold">
                    No: KWT-PBS/{{ date('Y') }}/{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
                </div>
                <div class="mt-1">
                    @if($isLunas)
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 font-black text-[10px] uppercase tracking-wider">
                            LUNAS
                        </span>
                    @else
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 font-black text-[10px] uppercase tracking-wider">
                            PEMBAYARAN SEBAGIAN
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Document Title -->
        <div class="text-center py-3 border-b border-slate-200">
            <h2 class="text-base font-black text-slate-950 uppercase tracking-wide">KUITANSI / TANDA BUKTI PELUNASAN PEMBAYARAN</h2>
            <p class="text-[11px] text-slate-600">Ref. Penjualan: <span class="font-mono font-bold text-slate-800">{{ $sale->id_penjualan }}</span> • Ref. Invoice: <span class="font-mono font-bold text-slate-800">INV-PBS/{{ date('Y') }}/{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span></p>
        </div>

        <!-- Receipt Core Fields -->
        <div class="py-5 space-y-3 text-xs">
            <div class="grid grid-cols-12 border-b border-slate-200 pb-2.5">
                <div class="col-span-4 font-bold text-slate-600 uppercase text-[11px]">Sudah Terima Dari</div>
                <div class="col-span-8 font-bold text-slate-950">
                    : {{ $sale->nama_buyer ?? ($sale->customer->nama_customer ?? $sale->kode_customer) }}
                    <span class="block text-[11px] font-normal text-slate-600 mt-0.5 pl-2">
                        {{ $sale->customer->alamat ?? '-' }}
                        @if(!empty($sale->customer->npwp))
                            • NPWP: <span class="font-mono">{{ $sale->customer->npwp }}</span>
                        @endif
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-12 border-b border-slate-200 pb-2.5 items-center">
                <div class="col-span-4 font-bold text-slate-600 uppercase text-[11px]">Uang Sejumlah</div>
                <div class="col-span-8">
                    <div class="p-2.5 rounded-lg bg-slate-100 border border-slate-300 font-bold italic text-slate-900 font-mono">
                        # {{ \App\Helpers\TerbilangHelper::make($jumlahDibayar) }} #
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 border-b border-slate-200 pb-2.5">
                <div class="col-span-4 font-bold text-slate-600 uppercase text-[11px]">
                    Untuk Pembayaran
                    <span class="block text-[9px] font-normal normal-case text-teal-600 no-print mt-0.5"><i class="fas fa-pen text-[8px]"></i> Klik teks untuk mengedit</span>
                </div>
                <div class="col-span-8 text-slate-800">
                    <div contenteditable="true" class="outline-none rounded px-1.5 py-0.5 -mx-1.5 hover:bg-amber-50/70 focus:bg-amber-50 focus:ring-1 focus:ring-teal-500 border border-transparent hover:border-dashed hover:border-slate-300 print:border-0 print:bg-transparent print:p-0 print:m-0 transition">
                        : {{ $isLunas ? 'Pelunasan' : 'Pembayaran' }} transaksi penjualan hasil olahan / barang sesuai dokumen <strong class="font-mono">{{ $sale->id_penjualan }}</strong>
                        tanggal {{ $sale->tanggal ? \Carbon\Carbon::parse($sale->tanggal)->translatedFormat('d F Y') : date('d F Y') }}.
                    </div>
                    @if($sale->items && $sale->items->count() > 0)
                        <div class="mt-2 border border-slate-200 rounded-lg overflow-hidden">
                            <table class="w-full text-[11px]">
                                <thead class="bg-slate-100 text-slate-700">
                                    <tr>
                                        <th class="text-left px-2.5 py-1.5 font-bold">Item / Barang</th>
                                        <th class="text-right px-2.5 py-1.5 font-bold">Qty</th>
                                        <th class="text-right px-2.5 py-1.5 font-bold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($sale->items as $item)
                                        <tr>
                                            <td class="px-2.5 py-1.5 text-slate-800">{{ $item->nama_barang ?? $item->kode_barang }}</td>
                                            <td class="px-2.5 py-1.5 text-right font-mono">{{ number_format($item->qty ?? 0, 2, ',', '.') }} {{ $item->satuan ?? 'Kg' }}</td>
                                            <td class="px-2.5 py-1.5 text-right font-mono font-semibold">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Nominal & Payment Summary -->
        <div class="grid grid-cols-2 gap-6 py-3 items-center">
            <div class="border-2 border-slate-900 rounded-xl p-4 bg-slate-50">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Jumlah Diterima</div>
                <div class="text-2xl font-black font-mono text-slate-950 mt-1">
                    Rp {{ number_format($jumlahDibayar, 0, ',', '.') }}
                </div>
            </div>

            <div class="border border-slate-300 rounded-xl p-3 bg-white text-xs">
                <table class="w-full text-xs">
                    <tr>
                        <td class="py-1 text-slate-600">Total Tagihan Penjualan</td>
                        <td class="py-1 text-right font-mono font-bold text-slate-900">Rp {{ number_format($sale->tagihan ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-emerald-700 font-semibold">Total Telah Dibayar</td>
                        <td class="py-1 text-right font-mono font-bold text-emerald-700">Rp {{ number_format($jumlahDibayar, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="border-t border-slate-200">
                        <td class="py-1 font-bold {{ $isLunas ? 'text-emerald-700' : 'text-rose-700' }}">Sisa Tagihan (Piutang)</td>
                        <td class="py-1 text-right font-mono font-bold {{ $isLunas ? 'text-emerald-700' : 'text-rose-700' }}">Rp {{ number_format(max(0, $sale->sisa_piutang ?? 0), 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Signature Box (Bagian Keuangan) -->
        <div class="grid grid-cols-2 gap-6 pt-6 text-xs">
            <div class="border border-slate-200 rounded-xl p-3 flex flex-col justify-between text-left text-[11px] text-slate-500">
                <div>
                    <h5 class="font-bold text-slate-800 uppercase mb-1">Keterangan:</h5>
                    <p>1. Kuitansi ini merupakan tanda bukti pembayaran/pelunasan yang sah apabila dana telah efektif diterima di rekening resmi {{ $perusahaan->nama_perusahaan ?? 'PT Pinastika Bhakti Semesta' }}.</p>
                    <p>2. Simpan dokumen ini sebagai arsip resmi transaksi.</p>
                </div>
                <div class="text-[10px] text-slate-400 mt-2">
                    Lembar 1: Asli (Pelanggan) • Lembar 2: Copy (Bagian Keuangan)
                </div>
            </div>

            <div class="border border-slate-900 rounded-xl p-3 bg-slate-50 text-center">
                <div class="text-[11px] text-slate-600 mb-1">
                    {{ $perusahaan->kota ?? 'Mojokerto' }}, {{ $sale->tanggal ? \Carbon\Carbon::parse($sale->tanggal)->translatedFormat('d F Y') : date('d F Y') }}
                </div>
                <span class="text-slate-800 block mb-2 font-bold uppercase">
                    {{ $mainSig->organisasi ?? 'BAGIAN KEUANGAN' }}
                </span>

                <div class="h-16 flex items-center justify-center">
                    <span class="inline-block border border-dashed border-slate-400 px-3 py-1 text-[9px] text-slate-400 rounded font-mono">
                        {{ $mainSig->catatan ?? 'TANDA TANGAN & STEMPEL' }}
                    </span>
                </div>

                <strong class="block border-t border-slate-900 pt-1 text-slate-950 font-black">
                    {{ $mainSig->nama_penandatangan ?? ($perusahaan->bod_finance_tax ?? 'Bagian Keuangan') }}
                </strong>
                <span class="text-[10px] text-slate-600 font-semibold block">
                    {{ $mainSig->jabatan_penandatangan ?? 'Bagian Keuangan' }}
                </span>
            </div>
        </div>

        <div class="mt-4 pt-2 border-t border-slate-200 text-center text-[10px] text-slate-400">
            Kuitansi Resmi {{ $perusahaan->nama_perusahaan ?? 'PT Pinastika Bhakti Semesta' }} • SimpleAkunting 3-6
        </div>
    </div>
</body>
</html>

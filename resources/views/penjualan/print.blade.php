<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan OptiStok</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; color: #1e293b; }
        .header p { margin: 5px 0 0 0; color: #64748b; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #cbd5e1; text-align: left; font-size: 14px; }
        th { background-color: #f1f5f9; color: #334155; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 40px; font-size: 12px; color: #94a3b8; text-align: center; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer;">Cetak Sekarang</button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #64748b; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header">
        <h1>Laporan Penjualan & Pengeluaran Stok</h1>
        <p>Sistem Manajemen OptiStok Intelligence</p>
        <p>Dicetak pada: {{ date('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">Tanggal</th>
                <th width="20%">Kode Barang</th>
                <th width="40%">Nama Produk</th>
                <th width="15%" class="text-center">Jumlah Terjual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualans as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($p->periode)->format('d M Y') }}</td>
                <td>{{ $p->barang->kode_barang ?? '-' }}</td>
                <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                <td class="text-center">{{ $p->jumlah_terjual }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="color: #64748b; padding: 20px;">Belum ada data penjualan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>&copy; {{ date('Y') }} OptiStok Intelligence Engine. Seluruh hak cipta dilindungi.</p>
    </div>
</body>
</html>
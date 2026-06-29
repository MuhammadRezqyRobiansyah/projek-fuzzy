<div style="width: 100%; max-width: 80mm; margin: 0 auto; font-family: 'Courier New', Courier, monospace; font-size: 12px; color: black; background: white; padding: 10px;">
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="margin: 0; font-size: 16px; letter-spacing: 1px;">OPTISTOK POS</h2>
        <p style="margin: 2px 0 0 0; font-size: 10px;">Jl. Teknologi Raya No. 1</p>
        <p style="margin: 2px 0 0 0; font-size: 10px;">Telp: 0812-3456-7890</p>
    </div>
    
    <div style="border-bottom: 1px dashed black; margin-bottom: 10px;"></div>
    
    <table style="width: 100%; font-size: 10px; margin-bottom: 10px;">
        <tr>
            <td style="text-align: left;">Tgl</td>
            <td style="text-align: right;">{{ $strukData['tanggal'] }}</td>
        </tr>
        <tr>
            <td style="text-align: left;">Kasir</td>
            <td style="text-align: right;">{{ $strukData['kasir'] }}</td>
        </tr>
    </table>

    <div style="border-bottom: 1px dashed black; margin-bottom: 10px;"></div>

    <table style="width: 100%; font-size: 11px; margin-bottom: 10px; border-collapse: collapse;">
        @foreach($strukData['items'] as $item)
        <tr>
            <td colspan="3" style="text-align: left; padding-bottom: 2px;">{{ $item['nama_barang'] }}</td>
        </tr>
        <tr>
            <td style="text-align: left; width: 25%;">{{ $item['qty'] }} x</td>
            <td style="text-align: right; width: 35%;">{{ number_format($item['harga'], 0, ',', '.') }}</td>
            <td style="text-align: right; width: 40%;">{{ number_format($item['subtotal'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div style="border-bottom: 1px dashed black; margin-bottom: 10px;"></div>

    <table style="width: 100%; font-size: 11px; margin-bottom: 10px;">
        <tr>
            <td style="text-align: right; font-weight: bold; width: 60%;">Total :</td>
            <td style="text-align: right; font-weight: bold; width: 40%;">Rp {{ number_format($strukData['total'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="text-align: right; width: 60%;">Bayar (Cash) :</td>
            <td style="text-align: right; width: 40%;">Rp {{ number_format($strukData['cash'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="text-align: right; width: 60%;">Kembali :</td>
            <td style="text-align: right; width: 40%;">Rp {{ number_format($strukData['kembalian'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <div style="border-bottom: 1px dashed black; margin-bottom: 10px;"></div>

    <div style="text-align: center; margin-top: 15px; font-size: 10px;">
        <p style="margin: 0; font-weight: bold;">Terima Kasih</p>
        <p style="margin: 3px 0 0 0;">Selamat Belanja Kembali</p>
        <p style="margin: 5px 0 0 0; font-size: 8px; color: #666;">OptiStok POS Intelligence Engine</p>
    </div>
</div>
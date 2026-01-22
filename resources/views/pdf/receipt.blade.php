<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
        }

        h2 {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td,
        th {
            padding: 6px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body>
    <h2>Struk Perbaikan Motor</h2>
    <p><strong>Nama:</strong> {{ $costumer->nama }}</p>
    <p><strong>Plat Nomor:</strong> {{ $costumer->motor?->plat_nomor }}</p>
    <p><strong>Tipe Motor:</strong> {{ $costumer->motor?->jenis_motor }}</p>

    <table>
        <tr>
            <th>Kerusakan</th>
            <td>{{ $transaksi->kerusakan }}</td>
        </tr>
        <tr>
            <th>Sparepart</th>
            <td>{{ $transaksi->sparepart }}</td>
        </tr>
        <tr>
            <th>Biaya Perbaikan</th>
            <td>Rp {{ number_format($transaksi->biaya_perbaikan) }}</td>
        </tr>
        <tr>
            <th>Biaya Sparepart</th>
            <td>Rp {{ number_format($transaksi->biaya_sparepart) }}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td><strong>Rp {{ number_format($transaksi->harga_final) }}</strong></td>
        </tr>
    </table>

    <p style="margin-top:20px;">Silahkan dateng ke bengkel untuk mengambil motor Anda. Terima kasih telah mempercayakan
        servis motor Anda.</p>
</body>

</html>

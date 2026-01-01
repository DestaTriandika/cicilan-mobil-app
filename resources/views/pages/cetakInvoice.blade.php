<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice Pembelian Cash - {{ $cash->Kode_cash }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .container {
            width: 700px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 5px 0;
        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .detail-table th,
        .detail-table td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h2>INVOICE PEMBELIAN CASH</h2>
            <p>Mantis</p>
        </div>

        <p><strong>No. Invoice:</strong> {{ $cash->Kode_cash }}</p>
        <p><strong>Tanggal:</strong> {{ $cash->Cash_tgl }}</p>

        <h4 class="section-title">Data Pembeli</h4>
        <table class="info-table">
            <tr>
                <td><strong>Nama</strong></td>
                <td>: {{ $cash->pembeli->Nama_pembeli }}</td>
            </tr>
            <tr>
                <td><strong>No. KTP</strong></td>
                <td>: {{ $cash->pembeli->KTP }}</td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>: {{ $cash->pembeli->Alamat_pembeli }}</td>
            </tr>
        </table>

        <h4 class="section-title">Detail Mobil</h4>
        <table class="detail-table">
            <tr>
                <th>Merk</th>
                <th>Type</th>
                <th>Harga</th>
            </tr>
            <tr>
                <td>{{ $cash->mobil->Merk }}</td>
                <td>{{ $cash->mobil->Type }}</td>
                <td>Rp {{ number_format($cash->Cash_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <h4 class="section-title">Total Pembayaran</h4>
        <table class="detail-table">
            <tr>
                <th>Total Bayar</th>
                <td class="right">Rp {{ number_format($cash->Cash_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="footer">
            <p>Hormat Kami,<br><br><br>__________________________</p>
        </div>

    </div>

    <script>
        window.print();
    </script>

</body>

</html>

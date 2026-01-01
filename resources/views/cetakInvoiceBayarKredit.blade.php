<!DOCTYPE html>
<html>

<head>
    <title>Invoice Pembayaran Cicilan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 30px;
        }

        .invoice-box {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="invoice-box">
        <h3 class="mb-3">Invoice Pembayaran Cicilan</h3>

        <table class="table table-bordered">
            <tr>
                <th>Kode Cicilan</th>
                <td>{{ $cicilan->Kode_cicilan }}</td>
            </tr>
            <tr>
                <th>Kode Kredit</th>
                <td>{{ $cicilan->kredit->Kode_kredit }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $cicilan->Tgl_cicilan }}</td>
            </tr>
            <tr>
                <th>Jumlah Cicilan</th>
                <td>Rp {{ number_format($cicilan->Jumlah_cicilan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Cicilan ke</th>
                <td>{{ $cicilan->Cicilan_ke }}</td>
            </tr>
            <tr>
                <th>Sisa Cicilan</th>
                <td>{{ $cicilan->Cicilan_sisa_ke }}</td>
            </tr>
            <tr>
                <th>Sisa Harga</th>
                <td>Rp {{ number_format($cicilan->Cicilan_sisa_harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Petugas</th>
                <td>{{ $cicilan->petugas->nama_petugas ?? '-' }}</td>
            </tr>
        </table>

        <p class="mt-4 text-muted">Dokumen ini dicetak otomatis saat halaman dibuka.</p>
    </div>

</body>

</html>

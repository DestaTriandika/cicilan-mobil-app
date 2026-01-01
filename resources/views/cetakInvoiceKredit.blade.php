<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice Kredit - {{ $kredit->Kode_kredit }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ccc;
        }

        .text-right {
            text-align: right;
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</head>

<body>

    <h2>Invoice Kredit Mobil</h2>

    <table>
        <tr>
            <td><strong>Kode Kredit</strong></td>
            <td>{{ $kredit->Kode_kredit }}</td>
        </tr>

        <tr>
            <td><strong>Nama Pembeli</strong></td>
            <td>{{ $kredit->pembeli->Nama_pembeli }}</td>
        </tr>

        <tr>
            <td><strong>Paket</strong></td>
            <td>{{ $kredit->paket->Kode_paket }}</td>
        </tr>

        <tr>
            <td><strong>Mobil</strong></td>
            <td>{{ $kredit->paket->mobil->Merk }} {{ $kredit->paket->mobil->Type }}</td>
        </tr>

        <tr>
            <td><strong>Tanggal Kredit</strong></td>
            <td>{{ $kredit->Tgl_kredit }}</td>
        </tr>

        <tr>
            <td><strong>Harga Mobil</strong></td>
            <td>Rp {{ number_format($kredit->paket->mobil->Harga_mobil, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <td><strong>DP</strong></td>
            <td>Rp {{ number_format($kredit->paket->Uang_muka, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <td><strong>Angsuran per Bulan</strong></td>
            <td>Rp {{ number_format($kredit->paket->Nilai_cicilan, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <td><strong>Lama Kredit</strong></td>
            <td>{{ $kredit->paket->Paket_jumlah_cicilan }} bulan</td>
        </tr>

    </table>

</body>

</html>

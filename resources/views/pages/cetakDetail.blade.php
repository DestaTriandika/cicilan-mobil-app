<!DOCTYPE html>
<html>

<head>
    <title>Cetak Pembayaran Cicilan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle,
        .info {
            text-align: center;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .info table {
            width: 60%;
            margin: 0 auto;
            font-size: 14px;
        }

        .info td {
            padding: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 13px;
            text-align: left;
        }

        th {
            background: #eaeaea;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <h2>Laporan Pembayaran Cicilan</h2>

    {{-- Informasi Kredit --}}
    <div class="info">
        <table>
            <tr>
                <td><b>Kode Kredit</b></td>
                <td>: {{ $kredit->Kode_kredit }}</td>
            </tr>

            <tr>
                <td><b>Nama Pembeli</b></td>
                <td>: {{ $kredit->pembeli->Nama_pembeli }}</td>
            </tr>

            <tr>
                <td><b>Mobil</b></td>
                <td>:
                    {{ $kredit->paket->mobil->Merk }}
                    {{ $kredit->paket->mobil->Type }}
                    ({{ $kredit->paket->mobil->Kode_mobil }})
                </td>
            </tr>

            <tr>
                <td><b>Harga Mobil</b></td>
                <td>: {{ number_format($kredit->paket->mobil->Harga_mobil, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td><b>Uang Muka</b></td>
                <td>: {{ number_format($kredit->paket->Uang_muka, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td><b>Total Cicilan</b></td>
                <td>: {{ $kredit->paket->Paket_jumlah_cicilan }}x</td>
            </tr>

            <tr>
                <td><b>Nilai Cicilan</b></td>
                <td>: {{ number_format($kredit->paket->Nilai_cicilan, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td><b>Status</b></td>
                <td>: {{ $lunas ? 'Lunas' : 'Belum Lunas' }}</td>
            </tr>
        </table>
    </div>

    {{-- Tabel Riwayat Pembayaran --}}
    <table>
        <thead>
            <tr>
                <th>Cicilan Ke</th>
                <th>Tanggal Bayar</th>
                <th>Jumlah Cicilan</th>
                <th>Sisa Cicilan (Rp)</th>
                <th>Sisa Cicilan (x)</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($cicilan as $c)
                <tr>
                    <td>{{ $c->Cicilan_ke }}</td>
                    <td>{{ $c->Tgl_cicilan }}</td>
                    <td>{{ number_format($c->Jumlah_cicilan, 0, ',', '.') }}</td>

                    <td>{{ number_format($c->Cicilan_sisa_harga, 0, ',', '.') }}</td>

                    <td>{{ $c->Cicilan_sisa_ke }}x</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>

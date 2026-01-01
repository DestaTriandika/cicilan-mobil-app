<!DOCTYPE html>
<html>

<head>
    <title>Cetak Data Pembayaran Cash</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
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

        /* Sembunyikan semua tombol / link */
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <h2>Laporan Data Riwayat Pembayaran Kredit</h2>

    <div class="subtitle">
        @if ($dari && $sampai)
            Periode: <b>{{ $dari }}</b> s/d <b>{{ $sampai }}</b>
        @elseif ($dari)
            Periode mulai <b>{{ $dari }}</b>
        @elseif ($sampai)
            Periode sampai <b>{{ $sampai }}</b>
        @else
            Semua Data
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Cicilan</th>
                <th>Pembeli</th>
                <th>Mobil</th>
                <th>Tanggal Bayar</th>
                <th>Jumlah Cicilan</th>
                <th>Cicilan ke</th>
                <th>Petugas</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($riwayatCicilan as $c)
                <tr>
                    <td>{{ $c->Kode_cicilan }}</td>

                    <td>{{ $c->kredit->pembeli->Nama_pembeli ?? '-' }}</td>

                    <td>
                        {{ $c->kredit->paket->Kode_paket }} -
                        {{ $c->kredit->paket->mobil->Merk }} {{ $c->kredit->paket->mobil->Type }}
                    </td>

                    <td>{{ $c->Tgl_cicilan }}</td>

                    <td>
                        Rp{{ number_format($c->Jumlah_cicilan, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $c->Cicilan_ke }}
                    </td>

                    <th>{{ $c->petugas->nama_petugas }}</th>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>

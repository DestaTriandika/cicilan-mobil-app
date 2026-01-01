<!DOCTYPE html>
<html>

<head>
    <title>Cetak Data Kredit</title>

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

    <h2>Laporan Data Kredit</h2>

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
                <th>Kode Kredit</th>
                <th>Pembeli</th>
                <th>Paket</th>
                <th>Tanggal Kredit</th>
                <th>Cicilan Dibayar</th>
                <th>Sisa Cicilan</th>
                <th>Total Sudah Bayar</th>
                <th>Sisa Harga</th>
                <th>Status</th>
                <th>Petugas</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($kredit as $k)
                <tr>
                    <td>{{ $k->Kode_kredit }}</td>

                    <td>{{ $k->pembeli->Nama_pembeli ?? '-' }}</td>

                    <td>
                        {{ $k->paket->Kode_paket }} -
                        {{ $k->paket->mobil->Merk }} {{ $k->paket->mobil->Type }}
                    </td>

                    <td>{{ $k->Tgl_kredit }}</td>

                    <td>{{ $k->info_laporan->cicilan_ke }}x</td>

                    <td>{{ $k->info_laporan->sisa_cicilan }}x</td>

                    <td>Rp {{ number_format($k->info_laporan->total_sudah_bayar, 0, ',', '.') }}</td>

                    <td>Rp {{ number_format($k->info_laporan->sisa_harga, 0, ',', '.') }}</td>

                    <td>
                        <b>{{ $k->info_laporan->status }}</b>
                    </td>
                    <td>{{ $k->petugas->nama_petugas }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>

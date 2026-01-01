<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Akta Kredit {{ $kredit->Kode_kredit }}</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 40px;
            font-size: 14px;
            line-height: 1.6;
        }

        h2,
        h3 {
            text-align: center;
            margin: 0;
            padding: 0;
        }

        hr {
            margin: 20px 0;
        }

        table.info td {
            padding: 3px 0;
        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
            text-decoration: underline;
        }

        .ttd {
            margin-top: 60px;
            width: 100%;
            text-align: center;
        }

        .ttd td {
            padding-top: 60px;
        }

        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <h2>AKTA PERJANJIAN KREDIT MOBIL</h2>
    <h3>No: {{ $kredit->Kode_kredit }}</h3>

    <hr>

    <p>Pada hari ini, tanggal
        <b>{{ \Carbon\Carbon::parse($kredit->Tgl_kredit)->translatedFormat('d F Y') }}</b>,
        telah dibuat perjanjian kredit antara pihak-pihak berikut:
    </p>

    {{-- DATA PEMBELI --}}
    <div class="section-title">I. DATA PEMBELI</div>
    <table class="info" width="100%">
        <tr>
            <td width="30%">Nama</td>
            <td>: {{ $kredit->pembeli->Nama_pembeli }}</td>
        </tr>
        <tr>
            <td>No. KTP</td>
            <td>: {{ $kredit->pembeli->KTP }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $kredit->pembeli->Alamat_pembeli }}</td>
        </tr>
    </table>

    {{-- DATA MOBIL --}}
    <div class="section-title">II. DATA MOBIL</div>
    <table class="info" width="100%">
        <tr>
            <td width="30%">Merk / Type</td>
            <td>: {{ $kredit->paket->mobil->Merk }} {{ $kredit->paket->mobil->Type }}</td>
        </tr>
        <tr>
            <td>Harga Mobil</td>
            <td>: Rp {{ number_format($kredit->paket->mobil->Harga_mobil, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Warna</td>
            <td>: {{ $kredit->paket->mobil->Warna }}</td>
        </tr>
    </table>

    {{-- DATA PAKET --}}
    <div class="section-title">III. DATA PAKET KREDIT</div>
    <table class="info" width="100%">
        <tr>
            <td width="30%">Kode Paket</td>
            <td>: {{ $kredit->paket->Kode_paket }}</td>
        </tr>
        <tr>
            <td>Uang Muka (DP)</td>
            <td>: Rp {{ number_format($kredit->paket->uang_muka, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Lama Cicilan</td>
            <td>: {{ $kredit->paket->lama_cicilan }} bulan</td>
        </tr>
        <tr>
            <td>Cicilan per Bulan</td>
            <td>: Rp {{ number_format($kredit->paket->jumlah_cicilan, 0, ',', '.') }}</td>
        </tr>
    </table>

    {{-- PERNYATAAN --}}
    <div class="section-title">IV. PERNYATAAN</div>

    <p>
        Dengan ini pihak Pembeli menyatakan bersedia dan sanggup untuk memenuhi kewajiban
        pembayaran cicilan setiap bulan sesuai dengan paket kredit yang telah disepakati,
        serta mematuhi seluruh ketentuan yang berlaku.
    </p>

    {{-- TANDA TANGAN --}}
    <table class="ttd">
        <tr>
            <td>Pembeli</td>
            <td>Petugas</td>
        </tr>
        <tr>
            <td>( {{ $kredit->pembeli->Nama_pembeli }} )</td>
            <td>( {{ auth()->user()->nama ?? 'Petugas' }} )</td>
        </tr>
    </table>

</body>

</html>

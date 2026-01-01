<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\Kredit;
use App\Models\Petugas;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{

    public function index(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $petugas = $request->petugas;

        $kredit = Kredit::with('pembeli')->get();

        $petugasList = Petugas::all();

        $bayarCicilan = BayarCicilan::with(['petugas', 'kredit.pembeli', 'kredit.paket.mobil'])
            ->when($dari, fn($q) => $q->whereDate('Tgl_cicilan', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('Tgl_cicilan', '<=', $sampai))
            ->when(
                $petugas,
                fn($q) =>
                $q->whereHas(
                    'petugas',
                    fn($p) =>
                    $p->where('id', $petugas)
                )
            )
            ->orderBy('Tgl_cicilan', 'asc')
            ->get();

        return view('pages.riwayatTransaksi', compact('bayarCicilan', 'petugasList', 'kredit'));
    }



    public function cetakRiwayat(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $petugas = $request->petugas;

        $riwayatCicilan = BayarCicilan::with(['petugas', 'kredit.pembeli', 'kredit.paket.mobil'])
            ->when($dari, fn($q) => $q->whereDate('Tgl_cicilan', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('Tgl_cicilan', '<=', $sampai))
            ->when(
                $petugas,
                fn($q) =>
                $q->whereHas(
                    'petugas',
                    fn($p) =>
                    $p->where('id', $petugas)
                )
            )
            ->get();

        return view('pages.cetakRiwayat', compact('riwayatCicilan', 'dari', 'sampai', 'petugas'));
    }


}

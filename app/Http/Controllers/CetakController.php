<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\BeliCash;
use App\Models\Kredit;
use Illuminate\Http\Request;

class CetakController extends Controller
{
    public function invoice($id)
    {
        $cash = BeliCash::with(['pembeli', 'mobil'])->findOrFail($id);

        return view('pages.cetakInvoice', compact('cash'));
    }

    public function cetakAkta($id)
    {
        $kredit = Kredit::with(['pembeli', 'paket.mobil'])->findOrFail($id);

        return view('pages.cetakAkta', compact('kredit'));
    }

    public function invoiceKredit($kode)
    {
        $kredit = Kredit::with(['pembeli', 'paket.mobil'])->findOrFail($kode);

        return view('cetakInvoiceKredit', compact('kredit'));
    }

    public function invoiceBayarKredit($kode)
    {
        $cicilan = BayarCicilan::with('kredit.paket.mobil', 'petugas')
            ->where('Kode_cicilan', $kode)
            ->firstOrFail();

        return view('cetakInvoiceBayarKredit', compact('cicilan'));
    }


}

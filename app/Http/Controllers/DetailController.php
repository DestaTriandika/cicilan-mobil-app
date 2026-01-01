<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\Kredit;
use App\Models\Pembeli;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    private function generateKodeCicilan()
    {
        $last = BayarCicilan::orderBy('Kode_cicilan', 'DESC')->first();

        if (!$last) {
            return 'CIC-0001';
        }

        $num = (int) str_replace('CIC-', '', $last->Kode_cicilan);
        $next = $num + 1;

        return 'CIC-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function index($id)
    {
        $nextKodeCicilan = $this->generateKodeCicilan();

        $kredit = Kredit::with('pembeli', 'paket.mobil')->where('Kode_kredit', $id)->first();
        $cicilan = BayarCicilan::where('Kode_kredit', $id)->get();

        $total_cicilan = $kredit->paket->Paket_jumlah_cicilan;
        $cicilan_ke = $cicilan->count() + 1;

        $cicilan_sisa_ke = $total_cicilan - ($cicilan_ke - 1);
        $cicilan_sisa_harga = ($kredit->paket->mobil->Harga_mobil - $kredit->paket->Uang_muka) - ($kredit->paket->Nilai_cicilan * ($cicilan_ke - 1));

        $lunas = $cicilan->count() >= $total_cicilan;

        return view('pages.detailPembeli', compact('cicilan', 'kredit', 'cicilan_ke', 'cicilan_sisa_ke', 'cicilan_sisa_harga', 'lunas', 'nextKodeCicilan'));
    }

    public function updatePembeli(Request $request, $id)
    {
        $request->validate([
            'Nama_pembeli' => 'required',
            'Alamat_pembeli' => 'required|nullable',
            'Telp_pembeli' => 'required|nullable',
        ]);

        $pembeli = Pembeli::findOrFail($id);

        $pembeli->update($request->all());

        return redirect()->route('detail.index')->with('success', 'Data pembeli berhasil di perbarui');
    }

    public function deletePembeli($id)
    {
        $pembeli = Pembeli::findOrFail($id);

        $pembeli->delete();

        return redirect()->route('detail.index')->with('success', 'Data pembeli berhasil di hapus');
    }


    public function cetak($id)
    {
        $kredit = Kredit::with('pembeli', 'paket.mobil')
            ->where('Kode_kredit', $id)
            ->firstOrFail();

        $cicilan = BayarCicilan::where('Kode_kredit', $id)->get();

        // Hitungan seperti di index()
        $total_cicilan = $kredit->paket->Paket_jumlah_cicilan;
        $cicilan_ke = $cicilan->count() + 1;

        $cicilan_sisa_ke = $total_cicilan - ($cicilan_ke - 1);
        $cicilan_sisa_harga = ($kredit->paket->mobil->Harga_mobil - $kredit->paket->Uang_muka)
            - ($kredit->paket->Nilai_cicilan * ($cicilan_ke - 1));

        $lunas = $cicilan->count() >= $total_cicilan;

        return view('pages.cetakDetail', compact(
            'cicilan',
            'kredit',
            'cicilan_ke',
            'cicilan_sisa_ke',
            'cicilan_sisa_harga',
            'lunas'
        ));
    }


}

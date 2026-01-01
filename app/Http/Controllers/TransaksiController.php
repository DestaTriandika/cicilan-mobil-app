<?php

namespace App\Http\Controllers;

use App\Models\BayarCicilan;
use App\Models\BeliCash;
use App\Models\Kredit;
use App\Models\Mobil;
use App\Models\PaketKredit;
use App\Models\Pembeli;
use App\Models\Petugas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{

    private function generateKodeCash()
    {
        $last = BeliCash::orderBy('Kode_cash', 'DESC')->first();

        if (!$last) {
            return 'Cash-0001';
        }

        $num = (int) str_replace('Cash-', '', $last->Kode_cash);
        $next = $num + 1;

        return 'Cash-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }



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

    private function generateKodeKredit()
    {
        $last = Kredit::orderBy('Kode_kredit', 'DESC')->first();

        if (!$last) {
            return 'KRD-0001';
        }

        $num = (int) str_replace('KRD-', '', $last->Kode_kredit);
        $next = $num + 1;

        return 'KRD-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }


    public function indexKredit(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $petugas = $request->petugas;

        $pembeli = Pembeli::all();
        $petugasList = Petugas::all();
        $paket = PaketKredit::with('mobil')->get();

        $kredit = Kredit::with(['pembeli', 'paket.mobil'])
            ->when($dari, function ($q) use ($dari) {
                $q->whereDate('Tgl_kredit', '>=', $dari);
            })
            ->when($sampai, function ($q) use ($sampai) {
                $q->whereDate('Tgl_kredit', '<=', $sampai);
            })->when(
                $petugas,
                fn($q) =>
                $q->whereHas(
                    'petugas',
                    fn($p) =>
                    $p->where('id', $petugas)
                )
            )
            ->orderBy('Tgl_kredit', 'asc')
            ->get();

        $nextKodeKredit = $this->generateKodeKredit();

        return view('pages.transaksiKredit', compact(
            'pembeli',
            'paket',
            'kredit',
            'nextKodeKredit',
            'dari',
            'sampai',
            'petugasList'
        ));
    }


    public function storeKredit(Request $request)
    {
        $kodeKredit = $this->generateKodeKredit();

        $request->validate([
            'KTP' => 'required',
            'Kode_paket' => 'required',
            'Tgl_kredit' => 'required|date',
            'Fotokopi_KTP' => 'required|file|mimes:jpg,png,jpeg',
            'Fotokopi_KK' => 'required|file|mimes:jpg,png,jpeg',
            'Fotokopi_slip_gaji' => 'required|file|mimes:jpg,png,jpeg',
        ]);

        $paket = PaketKredit::with('mobil')
            ->where('Kode_paket', $request->Kode_paket)
            ->firstOrFail();

        $mobil = Mobil::find($paket->mobil->Kode_mobil);

        if ($mobil->status == 'terjual') {
            return back()->with('error', 'Mobil ini sudah terjual!');
        }

        Mobil::where('Kode_mobil', $paket->mobil->Kode_mobil)
            ->update(['status' => 'terjual']);

        $data = $request->only(['KTP', 'Kode_paket', 'Tgl_kredit']);
        $data['ID_petugas'] = auth()->user()->id;
        $data['Kode_kredit'] = $kodeKredit;

        $data['Fotokopi_KTP'] = $request->file('Fotokopi_KTP')->store('kredit', 'public');
        $data['Fotokopi_KK'] = $request->file('Fotokopi_KK')->store('kredit', 'public');
        $data['Fotokopi_slip_gaji'] = $request->file('Fotokopi_slip_gaji')->store('kredit', 'public');

        Kredit::create($data);

        return back()
            ->with('success', 'Kredit berhasil ditambahkan')
            ->with('open_invoice', $kodeKredit);

    }

    public function updateKredit(Request $request, $id)
    {
        $kredit = Kredit::findOrFail($id);

        if ($kredit->bayarCicilans()->exists()) {
            return back()->with('error', 'Kredit sudah memiliki riwayat pembayaran. Paket atau pembeli tidak boleh diubah.');
        }

        $data = $request->only(['KTP', 'Kode_paket', 'Tgl_kredit']);

        if ($request->hasFile('Fotokopi_KTP')) {
            Storage::disk('public')->delete($kredit->Fotokopi_KTP);
            $data['Fotokopi_KTP'] = $request->file('Fotokopi_KTP')->store('kredit', 'public');
        }

        if ($request->hasFile('Fotokopi_KK')) {
            Storage::disk('public')->delete($kredit->Fotokopi_KK);
            $data['Fotokopi_KK'] = $request->file('Fotokopi_KK')->store('kredit', 'public');
        }

        if ($request->hasFile('Fotokopi_slip_gaji')) {
            Storage::disk('public')->delete($kredit->Fotokopi_slip_gaji);
            $data['Fotokopi_slip_gaji'] = $request->file('Fotokopi_slip_gaji')->store('kredit', 'public');
        }

        $paket_lama = $kredit->Kode_paket;
        $paket_baru = $request->Kode_paket;

        if ($paket_lama != $paket_baru) {

            $paketBaru = PaketKredit::with('mobil')->find($paket_baru);

            if (!$paketBaru || !$paketBaru->mobil) {
                return back()->with('error', 'Paket kredit atau mobil tidak ditemukan.');
            }

            if ($paketBaru->mobil->status == 'terjual') {
                return back()->with('error', 'Mobil pada paket yang dipilih sudah terjual dan tidak dapat digunakan.');
            }

            $mobilLama = $kredit->paket->mobil;
            if ($mobilLama) {
                $mobilLama->update(['status' => 'tersedia']);
            }

            $paketBaru->mobil->update(['status' => 'terjual']);
        }

        $kredit->update($data);

        return redirect()->route('kredit.index')->with('success', 'Data kredit berhasil diupdate.');
    }


    public function destroyKredit($id)
    {
        $kredit = Kredit::findOrFail($id);

        Mobil::where('Kode_mobil', $kredit->paket->mobil->Kode_mobil)
            ->update(['status' => 'tersedia']);

        // Hapus file jika ada
        if ($kredit->Fotokopi_KTP) {
            Storage::disk('public')->delete($kredit->Fotokopi_KTP);
        }

        if ($kredit->Fotokopi_KK) {
            Storage::disk('public')->delete($kredit->Fotokopi_KK);
        }

        if ($kredit->Fotokopi_slip_gaji) {
            Storage::disk('public')->delete($kredit->Fotokopi_slip_gaji);
        }

        // Hapus data kredit
        $kredit->delete();

        return back()->with('success', 'Kredit berhasil dihapus');
    }


    public function index($id, Request $request)
    {
        $kredit = Kredit::with('pembeli')->findOrFail($id);

        $dari = $request->dari;
        $sampai = $request->sampai;

        $bayarCicilan = BayarCicilan::with(['kredit.pembeli', 'kredit.paket.mobil'])
            ->where('Kode_kredit', $kredit->Kode_kredit)
            ->when($dari, function ($q) use ($dari) {
                $q->whereDate('Tgl_cicilan', '>=', $dari);
            })
            ->when($sampai, function ($q) use ($sampai) {
                $q->whereDate('Tgl_cicilan', '<=', $sampai);
            })
            ->orderBy('Tgl_cicilan', 'asc')
            ->get();

        $cicilan_ke = BayarCicilan::where('Kode_kredit', $kredit->Kode_kredit)->count() + 1;
        $cicilan_sisa_ke = $kredit->paket->Paket_jumlah_cicilan - $cicilan_ke;
        $cicilan_sisa_harga = ($kredit->paket->mobil->Harga_mobil - $kredit->paket->Uang_muka) - ($kredit->paket->Nilai_cicilan * $cicilan_ke);

        return view('pages.transaksiBayarKredit', compact('bayarCicilan', 'kredit', 'cicilan_ke', 'cicilan_sisa_ke', 'cicilan_sisa_harga'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'jumlah_bayar' => 'required|integer|min:1'
        ]);

        $kredit = Kredit::with('paket.mobil')
            ->where('Kode_kredit', $request->Kode_kredit)
            ->firstOrFail();

        $totalCicilan = $kredit->paket->Paket_jumlah_cicilan;
        $nilaiCicilan = $kredit->paket->Nilai_cicilan;

        $jumlahBayar = $request->jumlah_bayar;

        $today = Carbon::now()->startOfDay();

        $lastPayment = BayarCicilan::where('Kode_kredit', $request->Kode_kredit)
            ->orderBy('Tgl_cicilan', 'desc')
            ->first();

        $lastDate = $lastPayment
            ? Carbon::parse($lastPayment->Tgl_cicilan)->startOfDay()
            : Carbon::parse($kredit->Tgl_kredit)->startOfDay();

        $responses = [];

        for ($i = 1; $i <= $jumlahBayar; $i++) {

            $sudahBayar = BayarCicilan::where('Kode_kredit', $request->Kode_kredit)->count();
            $cicilanKe = $sudahBayar + 1;

            if ($cicilanKe > $totalCicilan) {
                break;
            }

            $kodeCicilan = $this->generateKodeCicilan();

            $selisihHari = $lastDate->diffInDays($today);

            $biayaDenda = 25000;
            $bulanTerlambat = floor($selisihHari / 30);
            $denda = $bulanTerlambat * $biayaDenda;

            if ($selisihHari == 0) {
                $denda = 0;
            }

            $jumlahBayarSekarang = $nilaiCicilan + $denda;

            $totalSudahBayar = BayarCicilan::where('Kode_kredit', $request->Kode_kredit)
                ->sum('Jumlah_cicilan');

            $totalHarga = $kredit->paket->mobil->Harga_mobil - $kredit->paket->Uang_muka;
            $sisaHarga = max(0, $totalHarga - ($totalSudahBayar + $jumlahBayarSekarang));

            BayarCicilan::create([
                'Kode_cicilan' => $kodeCicilan,
                'Kode_kredit' => $request->Kode_kredit,
                'Tgl_cicilan' => $today->toDateString(),
                'Jumlah_cicilan' => $jumlahBayarSekarang,
                'Cicilan_ke' => $cicilanKe,
                'Cicilan_sisa_ke' => max(0, $totalCicilan - $cicilanKe),
                'Cicilan_sisa_harga' => $sisaHarga,
                'ID_petugas' => auth()->user()->id,
            ]);

            $lastDate = $today->copy();

            $lastKodeCicilan = $kodeCicilan;

            $responses[] = "Cicilan ke-$cicilanKe dibayar. Denda: Rp " . number_format($denda, 0, ',', '.');
        }

        return back()
            ->with('success', implode("\n", $responses))
            ->with('open_invoice_cicilan', $lastKodeCicilan);
    }


    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }



    public function bayarCash(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $petugas = $request->petugas;

        $pembeli = Pembeli::all();
        $mobil = Mobil::all();
        $petugasList = Petugas::all(); // untuk dropdown

        $bayarCash = BeliCash::with(['pembeli', 'mobil', 'petugas'])
            ->when($dari, fn($q) => $q->whereDate('Cash_tgl', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('Cash_tgl', '<=', $sampai))
            ->when(
                $petugas,
                fn($q) =>
                $q->whereHas(
                    'petugas',
                    fn($p) =>
                    $p->where('id', $petugas)
                )
            )
            ->orderBy('Cash_tgl', 'asc')
            ->get();

        return view('pages.formCash', compact(
            'pembeli',
            'mobil',
            'bayarCash',
            'petugasList',
            'dari',
            'sampai',
            'petugas'
        ));
    }



    public function storeCash(Request $request)
    {
        $mobil = Mobil::findOrFail($request->Kode_mobil);
        $kode_cash = $this->generateKodeCash();

        $request->validate([
            'KTP' => 'required',
            'Kode_mobil' => 'required',
            'Cash_tgl' => 'required|date',
        ]);

        if ($mobil->status == 'terjual') {
            return back()->with('error', 'Mobil ini sudah terjual!');
        }

        BeliCash::create([
            'Kode_cash' => $kode_cash,
            'KTP' => $request->KTP,
            'Kode_mobil' => $request->Kode_mobil,
            'Cash_tgl' => $request->Cash_tgl,
            'Cash_bayar' => $mobil->Harga_mobil,
            'ID_petugas' => auth()->user()->id,
        ]);

        $mobil->update(['status' => 'terjual']);

        return redirect()
            ->back()
            ->with('success', 'Pembelian cash berhasil ditambahkan')
            ->with('print_invoice', $kode_cash);

    }

    public function updateCash(Request $request, $id)
    {
        $cash = BeliCash::findOrFail($id);

        $request->validate([
            'Kode_pembeli' => 'required',
            'Kode_mobil' => 'required',
            'Tgl_beli' => 'required|date',
            'Harga_beli' => 'required|numeric|min:0',
        ]);

        $mobil_lama = $cash->Kode_mobil;
        $mobil_baru = $request->Kode_mobil;

        if ($mobil_lama != $mobil_baru) {

            Mobil::where('Kode_mobil', $mobil_lama)
                ->update(['status' => 'tersedia']);

            Mobil::where('Kode_mobil', $mobil_baru)
                ->update(['status' => 'terjual']);
        }

        $cash->update($request->all());

        return redirect()->route('cash.index')->with('success', 'Pembelian cash berhasil diupdate');
    }

    public function destroyCash($id)
    {
        $cash = BeliCash::findOrFail($id);

        // Hapus data cash
        $cash->delete();

        Mobil::where('Kode_mobil', $cash->mobil->Kode_mobil)
            ->update(['status' => 'tersedia']);

        return back()->with('success', 'Pembelian cash berhasil dihapus');
    }


    public function cetakKredit(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $petugas = $request->petugas;

        $kredit = Kredit::with(['petugas', 'pembeli', 'paket.mobil'])
            ->when($dari, fn($q) => $q->whereDate('Tgl_kredit', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('Tgl_kredit', '<=', $sampai))
            ->when(
                $petugas,
                fn($q) =>
                $q->whereHas(
                    'petugas',
                    fn($p) =>
                    $p->where('id', $petugas)
                )
            )
            ->orderBy('Tgl_kredit', 'asc')
            ->get();

        foreach ($kredit as $k) {
            $cicilan = BayarCicilan::where('Kode_kredit', $k->Kode_kredit)->get();
            $total_cicilan = $k->paket->Paket_jumlah_cicilan;
            $cicilan_ke = $cicilan->count() + 1;
            $cicilan_sisa_ke = $total_cicilan - ($cicilan_ke - 1);
            $harga_mobil = $k->paket->mobil->Harga_mobil;
            $uang_muka = $k->paket->Uang_muka;
            $nilai_cicilan = $k->paket->Nilai_cicilan;
            $cicilan_sisa_harga = ($harga_mobil - $uang_muka) - ($nilai_cicilan * ($cicilan_ke - 1));
            $lunas = $cicilan->count() >= $total_cicilan;
            $total_sudah_bayar = $cicilan->sum('Jumlah_cicilan') + $uang_muka;
            $status = $lunas ? "Lunas" : "Belum Lunas";
            $k->info_laporan = (object) [
                'cicilan_ke' => $cicilan_ke - 1,
                'sisa_cicilan' => $cicilan_sisa_ke,
                'total_sudah_bayar' => $total_sudah_bayar,
                'sisa_harga' => max($cicilan_sisa_harga, 0),
                'status' => $status,
            ];
        }

        return view('pages.cetakKredit', compact('kredit', 'dari', 'sampai'));
    }



    public function cetakCash(Request $request)
    {
        $dari = $request->dari;
        $sampai = $request->sampai;
        $petugas = $request->petugas;

        $cash = BeliCash::with(['petugas', 'pembeli', 'mobil'])
            ->when($dari, fn($q) => $q->whereDate('Cash_tgl', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('Cash_tgl', '<=', $sampai))
            ->when(
                $petugas,
                fn($q) =>
                $q->whereHas(
                    'petugas',
                    fn($p) =>
                    $p->where('id', $petugas)
                )
            )
            ->orderBy('Cash_tgl', 'asc')
            ->get();

        return view('pages.cetakCash', compact('cash', 'dari', 'sampai', 'petugas'));
    }



}

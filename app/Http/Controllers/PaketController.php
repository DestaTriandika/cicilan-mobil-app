<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\PaketKredit;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    private function generateKodePaket()
    {
        $last = PaketKredit::orderBy('Kode_paket', 'DESC')->first();

        if (!$last) {
            return 'PKT-0001';
        }

        $num = (int) str_replace('PKT-', '', $last->Kode_paket);
        $next = $num + 1;

        return 'PKT-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kodePaket = $this->generateKodePaket();

        $mobil = Mobil::all();
        $paket = PaketKredit::with('mobil')->get();

        return view('pages.dataPaket', compact('paket', 'mobil', 'kodePaket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $kodePaket = $this->generateKodePaket();

        $request->validate([
            'Kode_paket' => 'required|unique:paket_kredit,Kode_paket',
            'Kode_mobil' => 'required',
            'Uang_muka' => 'required',
            'Jumlah_cicilan' => 'required',
            'Bunga' => 'required',
        ]);

        // Ambil data mobil
        $mobil = Mobil::findOrFail($request->Kode_mobil);

        // Hitung minimal uang muka (10% dari harga mobil)
        $minimalUangMuka = $mobil->Harga_mobil * 0.10;

        // Validasi khusus 10% dari harga mobil
        if ($request->Uang_muka < $minimalUangMuka) {
            return back()
                ->with('error', 'Uang muka minimal 10% dari harga mobil (Rp ' . number_format($minimalUangMuka, 0, ',', '.') . ')')
                ->withInput();
        }


        $mobil = Mobil::findOrFail($request->Kode_mobil)->first();

        $bungapersen = $request->Bunga / 100;

        $hargapokok = $mobil->Harga_mobil - $request->Uang_muka;
        $bunga = $hargapokok * $bungapersen;

        $nilai_cicilan = ($hargapokok + $bunga) / $request->Jumlah_cicilan;

        PaketKredit::create([
            'Kode_paket' => $kodePaket,
            'Kode_mobil' => $request->Kode_mobil,
            'Uang_muka' => $request->Uang_muka,
            'Paket_jumlah_cicilan' => $request->Jumlah_cicilan,
            'Bunga' => $request->Bunga,
            'Nilai_cicilan' => $nilai_cicilan
        ]);

        return redirect()->route('kelola-paket.index')->with('success', 'Berhasil menambahkan paket kredit baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $paket = PaketKredit::findOrFail($id);

        $request->validate([
            'Kode_mobil' => 'required',
            'Uang_muka' => 'required',
            'Jumlah_cicilan' => 'required',
            'Bunga' => 'required',
        ]);

        $mobil = Mobil::findOrFail($request->Kode_mobil)->first();

        $bungapersen = $request->Bunga / 100;

        $hargapokok = $mobil->Harga_mobil - $request->Uang_muka;
        $bunga = $hargapokok * $bungapersen;

        $nilai_cicilan = ($hargapokok + $bunga) / $request->Jumlah_cicilan;

        $paket->update([
            'Kode_mobil' => $request->Kode_mobil,
            'Uang_muka' => $request->Uang_muka,
            'Paket_jumlah_cicilan' => $request->Jumlah_cicilan,
            'Bunga' => $request->Bunga,
            'Nilai_cicilan' => $nilai_cicilan
        ]);

        return redirect()->route('kelola-paket.index')->with('success', 'Berhasil mengubah data paket kredit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $paket = PaketKredit::findOrFail($id);

        $paket->delete();

        return redirect()->route('kelola-paket.index')->with('success', 'Berhasil mengubah data paket kredit');
    }
}

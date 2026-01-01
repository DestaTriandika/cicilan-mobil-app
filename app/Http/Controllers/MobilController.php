<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{

        private function generateKodeMobil()
    {
        $last = Mobil::orderBy('Kode_mobil', 'DESC')->first();

        if (!$last) {
            return 'MBB-0001';
        }

        $num = (int) str_replace('MBB-', '', $last->Kode_mobil);
        $next = $num + 1;

        return 'MBB-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kode_mobil = $this->generateKodeMobil();
        $mobil = Mobil::all();
        return view('pages.dataMobil', compact('mobil', 'kode_mobil'));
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

        $kode_mobil = $this->generateKodeMobil();

        $request->validate([
            'Merk' => 'required',
            'Type' => 'required',
            'Warna' => 'required',
            'Harga_mobil' => 'required|numeric',
            'Gambar' => 'required|image|max:2048'
        ]);

        // Upload gambar
        $imgName = time() . '.' . $request->Gambar->extension();
        $request->Gambar->move(public_path('gambar_mobil'), $imgName);

        Mobil::create([
            'Kode_mobil' => $kode_mobil,
            'Merk' => $request->Merk,
            'Type' => $request->Type,
            'Warna' => $request->Warna,
            'Harga_mobil' => $request->Harga_mobil,
            'Gambar' => $imgName,
        ]);

        return redirect()->route('kelola-mobil.index')->with('success', 'Data mobil berhasil ditambahkan.');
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
        $mobil = Mobil::findOrFail($id);

        $request->validate([
            'Merk' => 'required',
            'Type' => 'required',
            'Warna' => 'required',
            'Harga_mobil' => 'required|numeric',
            'Gambar' => 'nullable|image|max:2048'
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('Gambar')) {

            // hapus file lama
            if ($mobil->Gambar && file_exists(public_path('gambar_mobil/'.$mobil->Gambar))) {
                unlink(public_path('gambar_mobil/'.$mobil->Gambar));
            }

            $imgName = time() . '.' . $request->Gambar->extension();
            $request->Gambar->move(public_path('gambar_mobil'), $imgName);

            $mobil->Gambar = $imgName;
        }

        $mobil->update([
            'Merk' => $request->Merk,
            'Type' => $request->Type,
            'Warna' => $request->Warna,
            'Harga_mobil' => $request->Harga_mobil,
            'Gambar' => $mobil->Gambar
        ]);

        return redirect()->route('kelola-mobil.index')->with('success', 'Data mobil berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mobil = Mobil::findOrFail($id);

        // Hapus gambar dari folder
        if ($mobil->Gambar && file_exists(public_path('gambar_mobil/'.$mobil->Gambar))) {
            unlink(public_path('gambar_mobil/'.$mobil->Gambar));
        }

        $mobil->delete();

        return redirect()->route('kelola-mobil.index')->with('success', 'Data mobil berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembeli = Pembeli::all();
        return view('pages.dataPembeli', compact('pembeli'));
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
        $request->validate([
            'KTP' => 'required|unique:pembeli,KTP',
            'Nama_pembeli' => 'required',
            'Alamat_pembeli' => 'required',
            'Telp_pembeli' => 'required',
        ]);

        Pembeli::create($request->all());

        return redirect()->route('kelola-pembeli.index')->with('success', 'Data pembeli berhasil di tambahkan');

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

        // $request->validate([
        //     'KTP' => 'required|unique:pembeli,KTP',
        //     'Nama_pembeli' => 'required',
        //     'Alamat_pembeli' => 'required|nullable',
        //     'Telp_pembeli' => 'required|nullable',
        // ]);

        $pembeli = Pembeli::findOrFail($id);

        $pembeli->update($request->all());

        return redirect()->route('kelola-pembeli.index')->with('success', 'Data pembeli berhasil di perbarui');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembeli = Pembeli::findOrFail($id);

        $pembeli->delete();

        return redirect()->route('kelola-pembeli.index')->with('success', 'Data pembeli berhasil di hapus');
    }
}

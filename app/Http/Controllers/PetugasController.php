<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $petugas = Petugas::all();
        return view('pages.dataPetugas', compact('petugas'));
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
            'Nama_petugas' => 'required|string|max:255',
            'Username' => 'required|string|max:255|unique:petugas,Username',
            'Password' => 'required|string|min:3',
            'Hak' => 'required|string|in:admin,petugas',
        ]);

        Petugas::create([
            'nama_petugas' => $request->Nama_petugas,
            'username' => $request->Username,
            'password' => Hash::make($request->Password),
            'hak' => $request->Hak,
        ]);

        return redirect()->back()->with('success', 'Petugas berhasil ditambahkan!');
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
        $petugas = Petugas::findOrFail($id);

        $request->validate([
            'Nama_petugas' => 'required|string|max:255',
            'Username' => 'required|string|max:255|unique:petugas,Username,' . $id,
            'Hak' => 'required|string|in:admin,petugas',
        ]);

        $petugas->update([
            'nama_petugas' => $request->Nama_petugas,
            'username' => $request->Username,
            'hak' => $request->Hak,
        ]);

        return redirect()->back()->with('success', 'Data petugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $petugas = Petugas::findOrFail($id);

        $petugas->delete();

        return redirect()->back()->with('success', 'Petugas berhasil dihapus!');
    }

    public function password(Request $request, $id)
    {
        $petugas = Petugas::findOrFail($id);

        $request->validate([
            'Password' => 'required|string|min:3',
        ]);

        $petugas->update([
            'password' => Hash::make($request->Password),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }
}

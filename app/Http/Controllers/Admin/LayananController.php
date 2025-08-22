<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\bidang;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\layanan::with('bidang');

        // Filter berdasarkan bidang
        if ($request->filled('bidang_id')) {
            $query->where('bidang_id', $request->bidang_id);
        }

        // Searching nama layanan atau nama bidang
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_layanan', 'like', "%{$search}%")
                    ->orWhereHas('bidang', function ($q2) use ($search) {
                        $q2->where('nama_bidang', 'like', "%{$search}%");
                    });
            });
        }

        $alllayanan = $query->get();
        $allbidang = \App\Models\bidang::all();

        return view('admin.layanan.index', compact('alllayanan', 'allbidang'));
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bidangs = bidang::all();
        return view('admin.layanan.create', compact('bidangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Buat validasi dan simpan data layanan baru
        $validatedData = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'bidang_id' => 'required|exists:bidangs,id'
        ]);
        //simpan data layanan baru
        Layanan::create($validatedData);
        //redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.layanan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        return view('admin.layanan.show', compact('layanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan)
    {
        $bidangs = bidang::all();
        return view('admin.layanan.edit', compact('layanan', 'bidangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        //Buat validasi dan simpan data layanan baru
        $validatedData = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'bidang_id' => 'required|exists:bidangs,id'
        ]);
        //update data layanan baru
        $layanan->update($validatedData);
        //redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.layanan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('admin.layanan.index');
    }
}

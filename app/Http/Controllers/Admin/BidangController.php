<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index()
    {
        $bidangs = Bidang::latest()->get();
        return view('admin.bidang.index', compact('bidangs'));
    }

    public function create()
    {
        return view('admin.bidang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto_ketua_bidang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('foto_ketua_bidang')) {
            $path = $request->file('foto_ketua_bidang')->store('bidang', 'public');
        }

        Bidang::create([
            'nama_bidang' => $request->nama_bidang,
            'deskripsi' => $request->deskripsi,
            'foto_ketua_bidang' => $path
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Data bidang berhasil disimpan.');
    }

    public function edit(Bidang $bidang)
    {
        return view('admin.bidang.edit', compact('bidang'));
    }

    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto_ketua_bidang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = $bidang->foto_ketua_bidang;

        if ($request->hasFile('foto_ketua_bidang')) {
            // hapus file lama
            if ($bidang->foto_ketua_bidang && Storage::disk('public')->exists($bidang->foto_ketua_bidang)) {
                Storage::disk('public')->delete($bidang->foto_ketua_bidang);
            }
            // simpan file baru
            $path = $request->file('foto_ketua_bidang')->store('bidang', 'public');
        }

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
            'deskripsi' => $request->deskripsi,
            'foto_ketua_bidang' => $path
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Data bidang berhasil diupdate.');
    }

    public function destroy($id)
    {
        try {
            $bidang = Bidang::findOrFail($id);

            // cek relasi ke layanan
            if ($bidang->layanans()->count() > 0) {
                return redirect()->route('admin.bidang.index')
                    ->with('error', 'Bidang tidak bisa dihapus karena masih memiliki data layanan.');
            }

            // hapus file foto jika ada
            if ($bidang->foto_ketua_bidang && Storage::disk('public')->exists($bidang->foto_ketua_bidang)) {
                Storage::disk('public')->delete($bidang->foto_ketua_bidang);
            }

            // hapus data bidang
            $bidang->delete();

            return redirect()->route('admin.bidang.index')
                ->with('success', 'Bidang dan file fotonya berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.bidang.index')
                ->with('error', 'Terjadi kesalahan saat menghapus bidang.');
        }
    }
}

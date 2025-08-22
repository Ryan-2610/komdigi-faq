<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq; // perbaiki huruf besar
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $allfaq = \App\Models\faq::with(['layanan', 'bidang'])
            ->when($search, function ($query, $search) {
                $query->where('question', 'like', "%{$search}%")
                    ->orWhereHas('layanan', function ($q) use ($search) {
                        $q->where('nama_layanan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('bidang', function ($q) use ($search) {
                        $q->where('nama_bidang', 'like', "%{$search}%");
                    });
            })
            ->get();

        return view('admin.faq.index', compact('allfaq'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bidang = \App\Models\Bidang::all();
        $layanan = \App\Models\Layanan::all();
        return view('admin.faq.create', compact('bidang', 'layanan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'bidang_id' => 'required|exists:bidangs,id',
            'layanan_id' => 'required|exists:layanans,id',
        ]);

        // Simpan data FAQ baru
        Faq::create($validatedData);

        return redirect()
            ->route('admin.faq.index')
            ->with('success', 'FAQ berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Faq $faq)
    {
        $faq->load('layanan.bidang');
        return view('admin.faq.show', compact('faq'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faq $faq)
    {
        $bidang = \App\Models\Bidang::all();
        $layanan = \App\Models\Layanan::all();
        return view('admin.faq.edit', compact('faq', 'bidang', 'layanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faq $faq)
    {
        // Validasi input
        $validatedData = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'bidang_id' => 'required|exists:bidangs,id',
            'layanan_id' => 'required|exists:layanans,id',
        ]);

        // Update data FAQ
        $faq->update($validatedData);

        return redirect()
            ->route('admin.faq.index')
            ->with('success', 'FAQ berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()
            ->route('admin.faq.index')
            ->with('success', 'FAQ berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Masukan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MasukanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'saran' => 'required|string',
        ]);

        // Simpan ke database   
        $masukan = Masukan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'saran' => $request->saran,
        ]);

        // Kirim email ke admin
        Mail::raw(
            "Masukan baru dari {$request->nama} ({$request->email}):\n\n{$request->saran}",
            function ($message) {
                $message->to('admin@domainanda.com') // ganti email admin
                    ->subject('Masukan Baru dari Form Website');
            }
        );

        return response()->json(['success' => true, 'message' => 'Masukan berhasil dikirim!']);
    }

    public function index()
    {
        $masukan = Masukan::latest()->get();
        return view('admin.masukan.index', compact('masukan'));
    }
}

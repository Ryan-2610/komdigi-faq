<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $faqs = Faq::with(['layanan', 'bidang'])->get();
        return view('tamplate', compact('faqs'));
    }
}

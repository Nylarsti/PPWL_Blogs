<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Cache::remember('educations', 3600, function () {
            return Education::orderBy('start_date', 'desc')->get();
        });

        return view('portofolio.education', compact('educations'));
    }

    public function clearCache()
    {
        Cache::forget('educations');

        return back()->with('success', 'Cache Education berhasil dibersihkan!');
    }
}
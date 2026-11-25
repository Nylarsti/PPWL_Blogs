<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Cache::remember('experiences', 3600, function () {
            return Experience::orderBy('start_date', 'desc')->get();
        });

        return view('portofolio.experience', compact('experiences'));
    }

    public function clearCache()
    {
        Cache::forget('experiences');

        return back()->with('success', 'Cache Experience berhasil dibersihkan!');
    }
}
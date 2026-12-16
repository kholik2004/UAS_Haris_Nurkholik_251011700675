<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;

class PublicPageController extends Controller
{
    public function projects()
    {
        $jadwals = JadwalKereta::orderBy('waktu_keberangkatan')->paginate(6)->withQueryString();

        return view('pages.projects', compact('jadwals'));
    }

    public function projectDetail(JadwalKereta $jadwal)
    {
        return view('pages.project-detail', compact('jadwal'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}

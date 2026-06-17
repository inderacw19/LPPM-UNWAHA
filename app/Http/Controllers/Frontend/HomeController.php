<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Research;
use App\Models\Pengabdian;
use App\Models\PublikasiJurnal;
use App\Models\PublikasiBuku;
use App\Models\SubmissionHki;
use App\Models\Dosen;
use App\Models\Berita;
use App\Models\Pengumuman;

class HomeController extends Controller
{
    public function index()
    {

        // total publikasi dari 3 tabel
        $totalPublikasi =
            // PublikasiJurnal::count() +
            // PublikasiBuku::count() +
            // SubmissionHki::count();

        // sementara kosong untuk grafik
        $years = [];
        $researchChart = [];
        $pengabdianChart = [];
        $publikasiChart = [];

        return view('frontend.pages.home', [

            // 'totalResearch' => Research::count(),
            // 'totalPengabdian' => Pengabdian::count(),
            'totalPublikasi' => $totalPublikasi,
            'totalDosen' => Dosen::count(),

            'berita' => [],
            'pengumuman' => [],

            'years' => $years,
            'researchChart' => $researchChart,
            'pengabdianChart' => $pengabdianChart,
            'publikasiChart' => $publikasiChart,
        ]);
    }

    public function dashboard()
    {
        return view('frontend.pages.home');
    }
}

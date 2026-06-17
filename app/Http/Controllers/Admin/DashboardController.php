<?php

namespace App\Http\Controllers\Admin;

use App\Models\Research;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

// use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPenelitian = Research::count();
        $totalProposal = Research::where('skema', 'proposal')->count();

        $dataTahun = Research::select(
            DB::raw('tahun'),
            DB::raw('count(*) as total')
        )
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        $labels = $dataTahun->pluck('tahun');
        $data = $dataTahun->pluck('total');

        return view('admin.dashboard', compact(
            'totalPenelitian',
            'totalProposal',
            'labels',
            'data'
        ));
    }
}

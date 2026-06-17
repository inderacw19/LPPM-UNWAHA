<?php

namespace App\Services;

use App\Models\Research;

class ResearchService
{

    public static function chartPenelitian()
    {

        return Research::selectRaw('tahun, count(*) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

    }

}
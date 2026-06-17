<?php

namespace App\Services;

use App\Models\Dosen;

class DosenService
{

    public function getDosen($request)
    {
        $query = Dosen::query();

        if ($request->fakultas) {
            $query->where('fakultas', $request->fakultas);
        }

        if ($request->prodi) {
            $query->where('prodi', $request->prodi);
        }

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        return $query->paginate(12);
    }


    public function getFakultas()
    {
        return Dosen::select('fakultas')->distinct()->pluck('fakultas');
    }


    public function getProdi()
    {
        return Dosen::select('prodi')->distinct()->pluck('prodi');
    }


    public function totalDosen()
    {
        return Dosen::count();
    }

}
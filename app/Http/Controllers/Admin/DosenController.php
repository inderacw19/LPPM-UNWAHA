<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dosen;
use Maatwebsite\Excel\Facades\Excel;

class DosenController extends Controller
{

    public function index(Request $request)
    {
        $query = Dosen::query();

        if ($request->fakultas) {
            $query->where('fakultas', $request->fakultas);
        }

        if ($request->prodi) {
            $query->where('prodi', $request->prodi);
        }

        $sort = $request->get('sort', 'nama');
        $direction = $request->get('direction', 'asc');

        $query->orderBy($sort, $direction);

        $dosen = $query->paginate(10)->withQueryString();

        $fakultas = Dosen::select('fakultas')->distinct()->pluck('fakultas');
        $prodi = Dosen::select('prodi')->distinct()->pluck('prodi');

        $grafikFakultas = Dosen::selectRaw('fakultas, COUNT(*) as total')
            ->groupBy('fakultas')
            ->pluck('total', 'fakultas');

        return view('admin.dosen.index', compact(
            'dosen',
            'fakultas',
            'prodi',
            'grafikFakultas'
        ));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        Dosen::create([

            'nama' => $request->nama,
            'nidn' => $request->nidn,
            'fakultas' => $request->fakultas,
            'prodi' => $request->prodi

        ]);


        return back()->with('success', 'Data dosen berhasil disimpan');
    }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        $data = Excel::toArray([], $request->file);

        $insert = 0;
        $update = 0;
        $skip   = 0;

        foreach (array_slice($data[0], 1) as $row) {

            // skip row kosong
            if (count(array_filter($row)) == 0) {
                continue;
            }

            $nama      = trim($row[0] ?? '');
            $nidn      = trim($row[1] ?? '');
            $fakultas  = trim($row[2] ?? '');
            $prodi     = trim($row[3] ?? '');

            // skip jika nidn kosong
            if (empty($nidn)) {
                $skip++;
                continue;
            }

            $exists = Dosen::where('nidn', $nidn)->exists();

            Dosen::updateOrCreate(
                ['nidn' => $nidn],
                [
                    'nama'      => $nama,
                    'fakultas'  => $fakultas,
                    'prodi'     => $prodi,
                ]
            );

            if ($exists) {
                $update++;
            } else {
                $insert++;
            }
        }

        return back()->with(
            'success',
            "Import selesai. Baru: $insert | Update: $update | Skip NIDN kosong: $skip"
        );
    }

    public function destroy($id)
    {
        Dosen::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}

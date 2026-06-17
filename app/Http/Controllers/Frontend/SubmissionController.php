<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Submission;
use App\Models\SubmissionMember;
use App\Models\SubmissionFile;
use App\Models\Dosen;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SubmissionController extends Controller
{
    /**
     * FORM HIBAH INTERNAL
     */
    public function create()
    {
        $dosens = Dosen::select(
            'id',
            'nama',
            'fakultas',
            'prodi'
        )
            ->orderBy('nama')
            ->get();

        return view('frontend.pages.hibah.input-hibah', compact('dosens'));
    }

    /**
     * STORE SUBMISSION (HIBAH)
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string',
            'year' => 'required|integer',
        ]);

        DB::beginTransaction();

        try {

            /**
             * 1. CREATE SUBMISSION
             */
            $submission = Submission::create([
                'type' => $request->type,
                'number' => $this->generateNumber($request->type),
                'title' => $request->title,
                'year' => $request->year,
                'summary' => $request->summary,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            /**
             * 2. KETUA (OPSIONAL FIELD TERPISAH ATAU DARI MEMBERS)
             * Kalau JS kamu tidak punya field khusus ketua,
             * kita ambil dari members pertama (role = ketua)
             */
            if ($request->members) {

                foreach ($request->members as $index => $member) {

                    $isDosen = ($member['type'] === 'dosen');

                    if ($isDosen) {

                        $dosen = \App\Models\Dosen::find($member['dosen_id']);

                        if (!$dosen) continue;

                        SubmissionMember::create([
                            'submission_id' => $submission->id,
                            'member_type' => 'dosen',
                            'dosen_id' => $dosen->id,
                            'name' => $dosen->nama,
                            'faculty' => $dosen->fakultas,
                            'study_program' => $dosen->prodi,
                            'role' => $index == 0 ? 'ketua' : 'anggota',
                            'order_no' => $index,
                        ]);
                    } else {

                        SubmissionMember::create([
                            'submission_id' => $submission->id,
                            'member_type' => 'mahasiswa',
                            'dosen_id' => null,
                            'name' => $member['name'] ?? null,
                            'faculty' => $member['faculty'] ?? null,
                            'study_program' => $member['study_program'] ?? null,
                            'role' => $index == 0 ? 'ketua' : 'anggota',
                            'order_no' => $index,
                        ]);
                    }
                }
            }

            /**
             * 3. FILE UPLOAD
             */
            $fileFields = [
                'proposal_file'  => 'proposal',
                'rab_file'       => 'rab',
                'statement_file' => 'surat',
            ];

            foreach ($fileFields as $field => $type) {

                if ($request->hasFile($field)) {

                    $file = $request->file($field);

                    $path = $file->store('submissions', 'public');

                    SubmissionFile::create([
                        'submission_id' => $submission->id,
                        'file_type'     => $type,
                        'file_name'     => $file->getClientOriginalName(),
                        'file_path'     => $path,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('hibah.index')
                ->with([
                    'success_number' => $submission->number,
                ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }


    /**
     * TRACKING STATUS
     */
    public function tracking(Request $request)
    {
        $submission = null;

        if ($request->number) {
            $submission = Submission::where('number', $request->number)->first();
        }

        return view('frontend.pages.hibah.index', compact('submission'));
    }

    /**
     * GENERATE NOMOR SUBMISSION
     */
    private function generateNumber($type)
    {
        $prefix = strtoupper($type);

        $count = Submission::where('type', $type)->count() + 1;

        return $prefix . '-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

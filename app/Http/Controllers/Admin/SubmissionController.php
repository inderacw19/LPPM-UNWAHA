<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Submission;
use Carbon\Carbon;

class SubmissionController extends Controller
{
    /**
     * LIST SUBMISSION
     */
    public function index(Request $request)
    {
        $query = Submission::with('members');

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $submissions = $query->latest()->paginate(10);

        return view('admin.submissions.index', compact('submissions'));
    }

    /**
     * DETAIL
     */
    public function show($id)
    {
        $submission = Submission::with(['members', 'files'])
            ->findOrFail($id);

        return view('admin.submissions.show', compact('submission'));
    }

    /**
     * APPROVE
     */
    public function approve($id)
    {
        $submission = Submission::findOrFail($id);

        $submission->update([
            'status' => 'approved'
        ]);

        return back()->with('success', 'Submission disetujui');
    }

    /**
     * REJECT
     */
    public function reject(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        $submission->update([
            'status' => 'rejected',
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Submission ditolak');
    }

    /**
     * REVISI
     */
    public function revision(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);

        $submission->update([
            'status' => 'revision',
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Diminta revisi');
    }

    /**
     * PUBLISH KE PUBLIK
     */
    public function publish($id)
    {
        $submission = Submission::findOrFail($id);

        $submission->update([
            'status' => 'published',
            'published_at' => Carbon::now()
        ]);

        return back()->with('success', 'Submission dipublikasikan');
    }
}
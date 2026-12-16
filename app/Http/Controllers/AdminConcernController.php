<?php

namespace App\Http\Controllers;

use App\Models\FacilityConcern;
use App\Notifications\ReportActivityNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminConcernController extends Controller
{
    public function index(Request $request): \Illuminate\Contracts\View\View
    {
        abort_unless($request->user()->canSubmitConcerns(), 403);

        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));
        $canReview = $request->user()->canReviewConcerns();

        $query = FacilityConcern::with('user')->latest();

        if (in_array($status, array_keys(FacilityConcern::STATUSES), true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search, $canReview): void {
                $like = '%'.$search.'%';
                $builder->where('reference_code', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('building', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('description', 'like', $like);

                if ($canReview) {
                    $builder->orWhereHas('user', function ($userQuery) use ($like): void {
                        $userQuery->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    });
                }
            });
        }

        $concerns = $query->paginate(8)->withQueryString();

        return view('admin.concerns.index', [
            'concerns' => $concerns,
            'status' => $status,
            'search' => $search,
            'statuses' => FacilityConcern::STATUSES,
            'counts' => [
                'total' => FacilityConcern::count(),
                'pending' => FacilityConcern::where('status', 'pending')->count(),
                'in_progress' => FacilityConcern::where('status', 'in_progress')->count(),
                'resolved' => FacilityConcern::where('status', 'resolved')->count(),
            ],
            'canReview' => $canReview,
        ]);
    }

    public function update(Request $request, FacilityConcern $concern): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(FacilityConcern::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $adminNote = trim((string) ($data['admin_note'] ?? '')) ?: null;
        $statusChanged = $concern->status !== $data['status'];
        $noteChanged = $concern->admin_note !== $adminNote;

        $concern->update([
            'status' => $data['status'],
            'admin_note' => $adminNote,
            'reviewed_by' => $request->user()->id,
        ]);

        if ($statusChanged || $noteChanged) {
            $message = $statusChanged
                ? 'Your report status changed to '.(FacilityConcern::STATUSES[$concern->status] ?? $concern->status).'.'
                : 'A staff member added an update to your report.';

            if ($adminNote) {
                $message .= ' '.$adminNote;
            }

            $concern->user->notify(new ReportActivityNotification($concern, 'updated', $message));
        }

        return redirect()->route('concerns.show', $concern)
            ->with('success', 'The report status has been updated.');
    }
}

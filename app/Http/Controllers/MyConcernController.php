<?php

namespace App\Http\Controllers;

use App\Models\FacilityConcern;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyConcernController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->canSubmitConcerns(), 403);

        $userId = $request->user()->id;
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));
        $baseQuery = FacilityConcern::where('user_id', $userId);
        $query = (clone $baseQuery)->latest();

        if (in_array($status, array_keys(FacilityConcern::STATUSES), true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $like = '%'.$search.'%';
                $builder->where('reference_code', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('building', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        $concerns = $query->paginate(8)->withQueryString();
        $selectedConcern = $concerns->getCollection()->firstWhere('id', $request->integer('selected'))
            ?? $concerns->first();

        return view('my-reports.index', [
            'concerns' => $concerns,
            'selectedConcern' => $selectedConcern,
            'search' => $search,
            'status' => $status,
            'statuses' => FacilityConcern::STATUSES,
            'counts' => [
                'total' => (clone $baseQuery)->count(),
                'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
                'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
                'resolved' => (clone $baseQuery)->where('status', 'resolved')->count(),
            ],
        ]);
    }
}

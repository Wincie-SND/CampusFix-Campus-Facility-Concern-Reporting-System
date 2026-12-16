<?php

namespace App\Http\Controllers;

use App\Models\FacilityConcern;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return view('notifications.index', [
            'notifications' => $request->user()->notifications()->latest()->paginate(15),
        ]);
    }

    public function open(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        abort_unless(
            (string) $notification->notifiable_id === (string) $request->user()->getKey()
            && $notification->notifiable_type === $request->user()->getMorphClass(),
            404,
        );

        $notification->markAsRead();
        $concernId = $notification->data['concern_id'] ?? null;

        if ($concernId && FacilityConcern::query()->whereKey($concernId)->exists()) {
            return redirect()->route('concerns.show', $concernId);
        }

        return redirect()->route('notifications.index');
    }
}

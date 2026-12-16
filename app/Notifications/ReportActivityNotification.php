<?php

namespace App\Notifications;

use App\Models\FacilityConcern;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly FacilityConcern $concern,
        private readonly string $event,
        private readonly string $message,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'heading' => $this->event === 'submitted' ? 'New campus report' : 'Report update',
            'message' => $this->message,
            'concern_id' => $this->concern->getKey(),
            'reference_code' => $this->concern->reference_code,
            'concern_title' => $this->concern->title ?: $this->concern->category,
            'building' => $this->concern->building ?: 'Campus',
            'location' => $this->concern->location,
            'status' => $this->concern->status,
            'status_label' => FacilityConcern::STATUSES[$this->concern->status] ?? 'Pending',
        ];
    }
}

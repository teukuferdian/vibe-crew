<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EventApplicationStatusNotification extends Notification
{
    use Queueable;

    protected $event;
    protected $status;

    public function __construct($event, $status)
    {
        $this->event = $event;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $message = $this->status === 'accepted'
            ? 'Selamat! Lamaran Anda telah diterima.'
            : 'Mohon maaf, lamaran Anda belum dapat diterima.';

        return [
            'title' => 'Pembaruan Status Lamaran',
            'message' => $message,
            'event_id' => $this->event->id,
            'event_title' => $this->event->title,
            'status' => $this->status,
        ];
    }
}
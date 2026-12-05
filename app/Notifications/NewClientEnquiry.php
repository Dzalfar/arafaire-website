<?php

namespace App\Notifications;

use App\Models\ClientEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewClientEnquiry extends Notification
{
    use Queueable;

    protected ClientEnquiry $enquiry;

    public function __construct(ClientEnquiry $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'enquiry_id' => $this->enquiry->id,
            'name' => $this->enquiry->name,
            'phone' => $this->enquiry->phone,
            'need_type' => $this->enquiry->need_type,
            'message' => 'Enquiry baru dari ' . $this->enquiry->name . ' (' . $this->enquiry->need_type . ')',
        ];
    }
}

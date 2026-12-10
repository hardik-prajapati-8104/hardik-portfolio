<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Notifications\Notification;

class NewContactEnquiry extends Notification
{
    public function __construct(public Contact $contact) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New enquiry from '.$this->contact->name,
            'message' => str($this->contact->subject)->limit(90)->toString(),
            'icon' => 'bi-envelope-paper',
            'color' => 'danger',
            'url' => route('admin.contacts.show', $this->contact),
            'contact_id' => $this->contact->id,
        ];
    }
}

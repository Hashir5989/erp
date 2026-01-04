<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveStatusNotification extends Notification
{
    use Queueable;

    protected $leave;
    protected $status;

    public function __construct($leave, $status)
    {
        $this->leave = $leave;
        $this->status = $status;
    }

    public function via($notifiable): array
    {
        return ['database']; // and 'mail' if configured
    }

    public function toArray($notifiable): array
    {
        return [
            'leave_id' => $this->leave->id,
            'status' => $this->status,
            'message' => "Your leave request for {$this->leave->start_date} has been " . strtoupper($this->status),
            'remark' => $this->leave->admin_remark,
        ];
    }
}

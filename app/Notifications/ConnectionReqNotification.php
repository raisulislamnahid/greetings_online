<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConnectionReqNotification extends Notification
{
    use Queueable;
    protected $connectionreqs;

    /**
     * Create a new notification instance.
     */
    public function __construct($connectionreqs)
    {
        $this->connectionreqs = $connectionreqs;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return [
    //         'message' => 'New connection #'.$this->connectionreqs->id.' created',
    //         'order_id' => $this->connectionreqs->id,
    //         'customer' => $this->connectionreqs->customer_name,
    //         'amount' => $this->connectionreqs->total_amount,
    //     ];
    // }
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'New connection #'.$this->connectionreqs->id.' created',
            'order_id' => $this->connectionreqs->id,
            'customer' => $this->connectionreqs->name,
            'amount' => $this->connectionreqs->package_price,
            'url' => 'admin/connection-request-details/'.$this->connectionreqs->id,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

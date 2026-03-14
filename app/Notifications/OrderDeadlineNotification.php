<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderDeadlineNotification extends Notification
{
    use Queueable;

    public $order;
    public $status;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order, string $status = 'approaching')
    {
        $this->order = $order;
        $this->status = $status; // 'approaching' or 'passed'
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
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $layananName = $this->order->layanan->nama_layanan ?? 'Custom Service';
        $message = $this->status === 'passed' 
            ? "Pesanan {$layananName} telah melewati deadline."
            : "Pesanan {$layananName} akan mencapai deadline hari ini.";

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'status' => $this->status,
            'title' => $this->status === 'passed'
                ? "Deadline Terlewati #{$this->order->order_number}"
                : "Deadline Hari Ini #{$this->order->order_number}",
            'message' => $message,
            'icon' => 'clock',
            'url' => route('mitra.pesanan.show', $this->order->id)
        ];
    }
}

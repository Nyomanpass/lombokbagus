<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCreatedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Booking $booking, public ?string $guestToken = null) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return $notifiable instanceof User ? ['database'] : ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = $this->guestToken
            ? route('guest.bookings.show', ['token' => $this->guestToken])
            : route('home');

        return (new MailMessage)
            ->subject("Booking {$this->booking->booking_code} diterima")
            ->greeting("Halo {$this->booking->name}!")
            ->line('Permintaan booking Anda sudah kami terima dan sedang diperiksa oleh tim Lombok Bagus.')
            ->line("Tanggal perjalanan: {$this->booking->travel_date->translatedFormat('d F Y')}")
            ->action('Lihat booking', $url)
            ->line('Simpan tautan ini untuk memantau status booking Anda.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'booking_code' => $this->booking->booking_code,
            'message' => "Booking baru dari {$this->booking->name}",
            'url' => route('admin.bookings.show', $this->booking),
        ];
    }
}

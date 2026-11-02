<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPostPublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Post $post) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Artikel Baru: '.$this->post->title)
            ->greeting('Halo!')
            ->line('Kami baru saja menerbitkan artikel baru yang mungkin kamu suka.')
            ->line('Judul: **'.$this->post->title.'**')
            ->action('Baca Artikel Sekarang', url('/blog/'.$this->post->slug))
            ->line('Terima kasih telah berlangganan blog kami!')
            ->line('Jika kamu tidak ingin menerima email ini lagi, kamu bisa [berhenti berlangganan di sini]('.route('unsubscribe', $notifiable->token).').');
    }
}

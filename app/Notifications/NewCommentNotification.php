<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Comment $comment) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Komentar Baru di Artikel Anda')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Seseorang baru saja mengomentari artikel Anda yang berjudul: "'.$this->comment->post->title.'"')
            ->line('Komentar dari: '.$this->comment->user->name)
            ->line('"'.$this->comment->content.'"')
            ->action('Lihat Komentar', url('/blog/'.$this->comment->post->slug))
            ->line('Terima kasih telah menggunakan aplikasi kami!');
    }
}

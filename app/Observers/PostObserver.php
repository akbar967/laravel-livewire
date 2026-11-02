<?php

namespace App\Observers;

use App\Models\Post;
use App\Models\Subscriber;
use App\Notifications\NewPostPublished;
use Illuminate\Support\Facades\Notification;

class PostObserver
{
    public function created(Post $post): void
    {
        if ($post->status === 'published') {
            $this->notifySubscribers($post);
        }
    }

    public function updated(Post $post): void
    {
        if ($post->wasChanged('status') && $post->status === 'published') {
            $this->notifySubscribers($post);
        }
    }

    protected function notifySubscribers(Post $post): void
    {
        $subscribers = Subscriber::where('is_verified', true)->get();

        if ($subscribers->isNotEmpty()) {
            Notification::send($subscribers, new NewPostPublished($post));
        }
    }
}

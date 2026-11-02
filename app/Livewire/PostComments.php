<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewCommentNotification;
use Livewire\Attributes\Validate;
use Livewire\Component;

class PostComments extends Component
{
    public Post $post;

    #[Validate('required|string|min:3|max:1000', message: 'Komentar minimal 3 karakter.')]
    public string $newComment = '';

    public ?int $replyingTo = null;

    #[Validate('required|string|min:3|max:1000', message: 'Balasan minimal 3 karakter.')]
    public string $replyContent = '';

    public function mount(Post $post): void
    {
        $this->post = $post;
    }

    public function postComment(): void
    {
        if (! auth()->check()) {
            return;
        }

        $this->validateOnly('newComment');

        $comment = Comment::create([
            'post_id' => $this->post->id,
            'user_id' => auth()->id(),
            'content' => $this->newComment,
            'status' => 'approved',
        ]);

        if ($this->post->user && $this->post->user_id !== auth()->id()) {
            $this->post->user->notify(new NewCommentNotification($comment));
        }

        $this->reset('newComment');
    }

    public function startReply(int $commentId): void
    {
        $this->replyingTo = $commentId;
        $this->replyContent = '';
    }

    public function cancelReply(): void
    {
        $this->reset(['replyingTo', 'replyContent']);
    }

    public function postReply(): void
    {
        if (! auth()->check() || ! $this->replyingTo) {
            return;
        }

        $this->validateOnly('replyContent');

        $reply = Comment::create([
            'post_id' => $this->post->id,
            'user_id' => auth()->id(),
            'parent_id' => $this->replyingTo,
            'content' => $this->replyContent,
            'status' => 'approved',
        ]);

        $parentComment = Comment::find($this->replyingTo);
        if ($parentComment && $parentComment->user && $parentComment->user_id !== auth()->id()) {
            $parentComment->user->notify(new NewCommentNotification($reply));
        }

        $this->reset(['replyingTo', 'replyContent']);
    }

    public function deleteComment(int $commentId): void
    {
        if (! auth()->check()) {
            return;
        }

        $comment = Comment::find($commentId);
        if (! $comment) {
            return;
        }

        if ($comment->user_id === auth()->id() || auth()->user()->hasRole('admin')) {
            $comment->delete();
        }
    }

    public function render()
    {
        $comments = $this->post->comments()
            ->topLevel()
            ->approved()
            ->with(['user', 'replies.user'])
            ->latest()
            ->get();

        return view('livewire.post-comments', compact('comments'));
    }
}

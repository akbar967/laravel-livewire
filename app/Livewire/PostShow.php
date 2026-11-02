<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Post;
use App\Models\PostView;
use Illuminate\Support\Facades\Request;

#[Layout('layouts.public')]
class PostShow extends Component
{
    public Post $post;

    public function mount(Post $post): void
    {
        // Memuat data artikel beserta relasinya
        $this->post = $post->load(['categories', 'tags', 'user']);

        // --- INI LOGIKA BARU UNTUK MENAMBAH VIEW ---
        
        // 1. Tambah jumlah angka views_count sebesar 1
        $this->post->increment('views_count');
        
        // 2. Catat riwayat pengunjung ke tabel post_views
        PostView::create([
            'post_id' => $this->post->id,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'viewed_at' => now(),
        ]);
    }

    public function render()
    {
        return view('livewire.post-show')->title($this->post->title);
    }
}
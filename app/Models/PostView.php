<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostView extends Model
{
    protected $fillable = ['post_id', 'ip_address', 'user_agent', 'viewed_at'];
    
    // Memastikan format waktu dibaca dengan benar
    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    // Relasi kembali ke Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
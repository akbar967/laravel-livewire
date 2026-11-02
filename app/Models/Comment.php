<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['content', 'user_id', 'post_id', 'parent_id', 'status'];

    // Relasi ke User yang menulis komentar
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Post tempat komentar berada
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Relasi untuk mengambil balasan dari komentar ini
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->with('user');
    }

    // Scope untuk mengambil komentar utama saja (bukan balasan)[cite: 1]
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    // Scope untuk mengambil komentar yang di-approve
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
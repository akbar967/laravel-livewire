<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable; // Sangat penting agar bisa dikirimi email

class Subscriber extends Model
{
    use Notifiable;

    protected $fillable = ['email', 'token', 'is_verified'];

    // Memberitahu Laravel kolom mana yang berisi alamat email
    public function routeNotificationForMail()
    {
        return $this->email;
    }
}
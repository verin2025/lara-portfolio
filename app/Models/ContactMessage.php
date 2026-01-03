<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'read',
        'ip_address',
    ];

    protected $casts = [
        'read' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($message) {
            $message->ip_address = request()->ip();
        });
    }

    public function markAsRead()
    {
        $this->update(['read' => true]);
    }
}

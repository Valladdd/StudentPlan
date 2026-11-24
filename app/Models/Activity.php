<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['user_id', 'title', 'category', 'description', 'starts_at', 'due_at', 'priority', 'is_done'];
    protected $casts = ['starts_at' => 'datetime', 'due_at' => 'datetime', 'is_done' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }

    public function getUrgencyAttribute(): string
    {
        if ($this->is_done) return 'Selesai';
        if ($this->due_at && $this->due_at->isPast()) return 'Terlambat';
        if ($this->due_at && $this->due_at->diffInHours(now()) <= 48) return 'Segera';
        return 'Terjadwal';
    }
}

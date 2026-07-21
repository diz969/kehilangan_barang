<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemReport extends Model
{
    protected $fillable = [
        'user_id', 'report_type', 'category', 'item_name', 'description',
        'color', 'brand', 'location', 'event_date', 'storage_place',
        'contact', 'photo_path', 'status',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photoUrl(): string
    {
        return $this->photo_path
            ? asset('storage/' . $this->photo_path)
            : asset('images/no-photo.png');
    }
}

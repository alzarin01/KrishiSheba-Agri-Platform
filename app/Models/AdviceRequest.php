<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdviceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id',
        'expert_id',
        'crop_name',
        'title',
        'description',
        'photo',
        'status',
        'expert_reply',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function expert()
    {
        return $this->belongsTo(User::class, 'expert_id');
    }

    public function isAnswered(): bool
    {
        return $this->status === 'answered';
    }
}

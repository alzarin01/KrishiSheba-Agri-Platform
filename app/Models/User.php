<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'nid',
        'district',
        'address',
        'profile_photo',
        'session_expires_at',
        'expert_title',
        'expert_organization',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'session_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    public function isFarmer(): bool
    {
        return $this->role === 'farmer';
    }

    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    public function isExpert(): bool
    {
        return $this->role === 'expert';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if farmer has an active 7-day consultation pass
     */
    public function hasActiveConsultation(): bool
    {
        if ($this->isAdmin() || $this->isExpert()) {
            return true;
        }
        return $this->session_expires_at && $this->session_expires_at->isFuture();
    }

    public function consultationDaysLeft(): int
    {
        if (!$this->hasActiveConsultation()) {
            return 0;
        }
        return (int) ceil(now()->diffInHours($this->session_expires_at) / 24);
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (empty($this->profile_photo)) {
            return null;
        }
        $path = ltrim(preg_replace('#^(public/|storage/)#', '', $this->profile_photo), '/');
        return Storage::disk('public')->exists($path) ? asset('storage/' . $path) : null;
    }

    /**
     * Rating of a farmer (from crop reviews) or an expert (from farmers they advised).
     *
     * @return array{avg: float, count: int}
     */
    public function rating(): array
    {
        $reviews = $this->isExpert()
            ? Review::where('expert_id', $this->id)
            : Review::whereHas('product', fn ($q) => $q->where('farmer_id', $this->id));

        return ['avg' => round((float) $reviews->avg('rating'), 1), 'count' => $reviews->count()];
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'farmer_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function adviceRequests()
    {
        return $this->hasMany(AdviceRequest::class, 'farmer_id');
    }

    public function expertAdvices()
    {
        return $this->hasMany(AdviceRequest::class, 'expert_id');
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

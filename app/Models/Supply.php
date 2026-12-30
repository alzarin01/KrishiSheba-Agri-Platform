<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\StockPhoto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Supply extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
        'name_bn',
        'category',
        'description',
        'price',
        'stock',
        'unit',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }
        $path = ltrim(preg_replace('#^(public/|storage/)#', '', $this->image), '/');
        return Storage::disk('public')->exists($path) ? asset('storage/' . $path) : null;
    }

    /** The uploaded photo, or a representative one of the same kind of product. */
    public function getPhotoUrlAttribute(): string
    {
        return $this->image_url ?? StockPhoto::supply("{$this->name_en} {$this->name_bn}", $this->category);
    }
}

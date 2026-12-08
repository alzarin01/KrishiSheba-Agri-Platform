<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'title_en',
        'title_bn',
        'category',
        'summary',
        'content',
        'image',
        'guide_file',
        'views_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'views_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}

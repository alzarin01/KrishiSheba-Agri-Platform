<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiDiagnosis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'crop_type',
        'disease_name_en',
        'disease_name_bn',
        'confidence',
        'engine',
        'certainty',
        'image_path',
        'symptoms',
        'treatment_organic',
        'treatment_chemical',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

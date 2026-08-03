<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CloudinaryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'public_id',
        'image_url',
        'modelo',
        'model_id',
    ];

    protected $appends = ['publicId', 'imageUrl'];

    public function getPublicIdAttribute()
    {
        return $this->public_id;
    }

    public function getImageUrlAttribute()
    {
        return $this->image_url;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

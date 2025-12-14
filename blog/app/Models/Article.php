<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'content', 'slug','user_id', 'excerpt', 'views', 'published',
    ];

    protected $casts = [
        'views'     => 'integer',
        'published' => 'boolean',
    ];
     public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

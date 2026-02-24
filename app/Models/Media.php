<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'type',
        'status',
        'cover',
        'released_at',
    ];

    protected $casts = [
        'released_at' => 'date',
    ];

    /**
     * Boot: gerar slug automaticamente
     */
    protected static function booted(): void
    {
        static::creating(function (Media $media) {
            if (empty($media->slug)) {
                $media->slug = Str::slug($media->title);
            }
        });
    }

    /**
     * Scopes úteis (já pensando em performance)
     */
    public function scopeBooks($query)
    {
        return $query->where('type', 'book');
    }

    public function scopeMangas($query)
    {
        return $query->where('type', 'manga');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
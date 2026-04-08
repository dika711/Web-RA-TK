<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'gambar',
        'is_published',
        'published_at',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Model boot
     * Generate unique slug automatically
     */
    protected static function booted(): void
    {
        static::creating(function (self $berita) {
            $berita->slug = self::generateUniqueSlug($berita->judul);
        });
    }

    /**
     * Generate unique slug
     */
    protected static function generateUniqueSlug(string $judul): string
    {
        $slug = Str::slug($judul);
        $originalSlug = $slug;
        $counter = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Scope: hanya berita yang dipublikasikan
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}

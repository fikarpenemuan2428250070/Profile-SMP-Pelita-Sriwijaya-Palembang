<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'tagline',
        'description',
        'schedule',
        'advisor',
        'image',
        'gallery',
        'image_position',
        'image_fit',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    /**
     * Gabungkan foto sampul utama + semua foto galeri tambahan menjadi array URL publik.
     */
    public function getAllPhotoUrls(): array
    {
        $paths = [];

        if ($this->image) {
            $paths[] = $this->image;
        }

        if (is_array($this->gallery)) {
            foreach ($this->gallery as $item) {
                if ($item && !in_array($item, $paths, true)) {
                    $paths[] = $item;
                }
            }
        }

        return array_map(fn ($path) => asset('storage/' . $path), $paths);
    }

    public function getObjectPositionStyle(): string
    {
        return match ($this->image_position) {
            'top' => 'object-position: center top;',
            'bottom' => 'object-position: center bottom;',
            default => 'object-position: center center;',
        };
    }
}
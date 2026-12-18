<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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
     * Gabungkan foto sampul utama + semua foto galeri tambahan
     * menjadi array URL publik dari Supabase Storage.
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

        return array_map(
    fn ($path) => Storage::disk('s3')->url($path),
    $paths
);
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

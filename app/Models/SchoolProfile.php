<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'school_logo',
        'school_subname',
        'welcome_text',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'accreditation',
        'curriculum',
        'principal_name',
        'principal_quote',
        'principal_photo',
        'principal_photo_size',
        'history',
        'vision_mission',
        'facilities',
        'address',
        'google_maps_url',
        'ekskul_bg_image',
        'ekskul_title',
        'ekskul_subtitle',
        'ekskul_header_align',
        'phone',
        'whatsapp',
        'email',
        'operating_hours',
        'font_family',
        'font_scale',
        'hero_title_size',
        'primary_color',
        'accent_color',
    ];

    public function getMapsData(): array
    {
        $fallbackQuery = urlencode(($this->school_name ?? 'SMP Pelita Sriwijaya Palembang') . ', ' . ($this->address ?? 'Palembang'));
        $defaultDirect = "https://www.google.com/maps/search/?api=1&query={$fallbackQuery}";
        $defaultEmbed  = "https://maps.google.com/maps?q={$fallbackQuery}&t=&z=16&ie=UTF8&iwloc=&output=embed";

        $raw = trim((string) $this->google_maps_url);

        if ($raw === '') {
            return [
                'direct_url' => $defaultDirect,
                'embed_url'  => $defaultEmbed,
            ];
        }

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $iframeMatch)) {
            $raw = trim($iframeMatch[1]);
        }

        if (str_contains($raw, '/maps/embed')) {
            $directUrl = $defaultDirect;
            if (preg_match('/!2d(-?\d+\.\d+)!3d(-?\d+\.\d+)/', $raw, $coordMatch)) {
                $lng = $coordMatch[1];
                $lat = $coordMatch[2];
                $directUrl = "https://www.google.com/maps?q={$lat},{$lng}";
            } elseif (preg_match('/!2s([^!]+)/', $raw, $placeMatch)) {
                $place = urlencode(urldecode($placeMatch[1]));
                $directUrl = "https://www.google.com/maps/search/?api=1&query={$place}";
            }

            return [
                'direct_url' => $directUrl,
                'embed_url'  => $raw,
            ];
        }

        if (preg_match('/^\s*(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)\s*$/', $raw, $coordOnly)) {
            $lat = $coordOnly[1];
            $lng = $coordOnly[2];
            return [
                'direct_url' => "https://www.google.com/maps?q={$lat},{$lng}",
                'embed_url'  => "https://maps.google.com/maps?q={$lat},{$lng}&t=&z=16&ie=UTF8&iwloc=&output=embed",
            ];
        }

        $embedUrl = $defaultEmbed;
        if (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $raw, $pinMatch)) {
            $embedUrl = "https://maps.google.com/maps?q={$pinMatch[1]},{$pinMatch[2]}&t=&z=16&ie=UTF8&iwloc=&output=embed";
        } elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $raw, $atMatch)) {
            $embedUrl = "https://maps.google.com/maps?q={$atMatch[1]},{$atMatch[2]}&t=&z=16&ie=UTF8&iwloc=&output=embed";
        } elseif (preg_match('/[?&](?:q|query)=([^&]+)/', $raw, $qMatch)) {
            $embedUrl = "https://maps.google.com/maps?q={$qMatch[1]}&t=&z=16&ie=UTF8&iwloc=&output=embed";
        } elseif (preg_match('/\/maps\/place\/([^\/\@\?]+)/', $raw, $placeSlug)) {
            $embedUrl = "https://maps.google.com/maps?q={$placeSlug[1]}&t=&z=16&ie=UTF8&iwloc=&output=embed";
        }

        return [
            'direct_url' => $raw,
            'embed_url'  => $embedUrl,
        ];
    }
}
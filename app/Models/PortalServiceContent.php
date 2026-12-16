<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalServiceContent extends Model
{
    protected $fillable = ['offers'];

    /**
     * Merge stored editorial changes onto the configured portal offers.
     *
     * @return array<string, mixed>
     */
    public static function content(): array
    {
        $content = config('oic-content.portal');
        $overrides = self::query()->find(1)?->offers ?? [];

        foreach (['digital', 'field'] as $type) {
            $content[$type] = array_map(
                fn (array $offer): array => array_replace($offer, $overrides[$type][$offer['id']] ?? []),
                $content[$type],
            );
        }

        return $content;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['offers' => 'array'];
    }
}

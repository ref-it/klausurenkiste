<?php

namespace App\Models;

use App\Casts\SanitizedHtml;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read float|string|null $ratings_avg_rating
 * @property-read int|null $ratings_count
 * @property-read string|null $filename Only available when joined with the files table
 */
#[Fillable([
    'title',
    'description',
    'module',
    'semester',
    'document_type',
    'user',
    'credits',
    'downloads',
    'approved',
    'rejected',
])]
#[Table(name: 'documents')]
class Document extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'description' => SanitizedHtml::class,
        ];
    }

    /**
     * Whether the document may be viewed and unlocked by all students. A
     * document can be rejected after its approval.
     */
    public function isAvailable(): bool
    {
        // $this->hidden would be Eloquent's list of hidden attributes
        return $this->approved && ! $this->rejected && ! $this->getAttribute('hidden');
    }

    /**
     * Slashes are not allowed in the name of a download, e.g. "WS 23/24".
     */
    public static function downloadName(string $name): string
    {
        return str_replace([' ', '/', '\\'], '-', mb_strtolower($name));
    }

    /**
     * @return HasMany<Rating, $this>
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'document');
    }

    /**
     * @return HasMany<File, $this>
     */
    public function files(): HasMany
    {
        return $this->hasMany(File::class, 'document');
    }
}

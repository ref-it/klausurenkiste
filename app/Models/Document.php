<?php

namespace App\Models;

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

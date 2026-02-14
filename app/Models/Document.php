<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $table = 'documents';

    protected $fillable = [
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
    ];

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'document');
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class, 'document');
    }
}

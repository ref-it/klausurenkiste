<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $table = 'modules';

    protected $fillable = [
        'title',
        'faculty',
    ];

    /**
     * @return HasMany<Document, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'module');
    }

    /**
     * @return HasMany<Document, $this>
     */
    public function documents_available(): HasMany
    {
        return $this->hasMany(Document::class, 'module')
            ->where('approved', true)
            ->where('rejected', false);
    }
}

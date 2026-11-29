<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'faculty',
])]
#[Table(name: 'modules')]
class Module extends Model
{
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

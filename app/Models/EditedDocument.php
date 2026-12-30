<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\SanitizedHtml;
use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'document',
    'title',
    'description',
    'module',
    'semester',
    'document_type',
    'user',
    'status',
])]
#[Table(name: 'edited_documents')]
class EditedDocument extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'description' => SanitizedHtml::class,
            'status' => ReviewStatus::class,
        ];
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where('edited_documents.status', ReviewStatus::Pending);
    }
}

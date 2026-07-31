<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditedDocument extends Model
{
    protected $table = 'edited_documents';

    protected $fillable = [
        'document',
        'title',
        'description',
        'module',
        'semester',
        'document_type',
        'user',
    ];
}

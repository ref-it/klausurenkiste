<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'document',
    'title',
    'description',
    'module',
    'semester',
    'document_type',
    'user',
])]
#[Table(name: 'edited_documents')]
class EditedDocument extends Model {}

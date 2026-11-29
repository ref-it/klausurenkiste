<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title_de',
    'title_en',
    'default_credits',
])]
#[Table(name: 'document_types')]
class DocumentType extends Model {}

<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnlockedDocument extends Model
{
    protected $table = 'unlocked_documents';

    protected $fillable = [
        'document',
        'user',
    ];
}

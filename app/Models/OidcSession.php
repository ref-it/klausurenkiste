<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Maps an OIDC session (sub/sid, as issued by the OP in the ID token) to
 * the local Laravel session it authenticated, so a back-channel logout_token
 * can invalidate exactly the browser session it targets.
 */
#[Fillable([
    'user_id',
    'sub',
    'sid',
    'session_id',
])]
class OidcSession extends Model
{
    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

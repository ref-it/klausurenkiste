<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Maps an OIDC session (sub/sid, as issued by the OP in the ID token) to
 * the local Laravel session it authenticated, so a back-channel logout_token
 * can invalidate exactly the browser session it targets.
 */
class OidcSession extends Model
{
    protected $fillable = [
        'user_id',
        'sub',
        'sid',
        'session_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

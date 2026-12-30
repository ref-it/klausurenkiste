<?php

declare(strict_types=1);

namespace App\Support;

class PreviousUrl
{
    /**
     * The previous URL if it belongs to this application, the home page
     * otherwise. The Referer header is controlled by the linking site.
     */
    public static function get(): string
    {
        $url = url()->previous();
        $parts = parse_url($url);

        $isLocal = is_array($parts)
            && in_array($parts['scheme'] ?? null, ['http', 'https'], true)
            && ($parts['host'] ?? null) === request()->getHost()
            && ! str_contains($url, '\\');

        return $isLocal ? $url : url('/');
    }
}

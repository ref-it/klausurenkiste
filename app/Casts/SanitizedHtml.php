<?php

declare(strict_types=1);

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerAction;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Reduces user-supplied HTML to the formatting the editor offers. Applied on
 * read as well as on write, so rows stored before this cast are safe to render.
 *
 * @implements CastsAttributes<string, string>
 */
class SanitizedHtml implements CastsAttributes
{
    private static ?HtmlSanitizer $sanitizer = null;

    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return is_string($value) ? self::sanitize($value) : null;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return is_string($value) ? self::sanitize($value) : null;
    }

    public static function sanitize(string $html): string
    {
        return (self::$sanitizer ??= new HtmlSanitizer(self::config()))->sanitize($html);
    }

    private static function config(): HtmlSanitizerConfig
    {
        $config = (new HtmlSanitizerConfig)
            // Unknown tags are removed but their text is kept
            ->defaultAction(HtmlSanitizerAction::Block)
            ->dropElement('script')
            ->dropElement('style')
            ->allowElement('a', ['href'])
            ->allowLinkSchemes(['http', 'https', 'mailto'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer nofollow')
            // The default would silently truncate; forms limit the length instead
            ->withMaxInputLength(-1);

        foreach (['p', 'br', 'ul', 'ol', 'li', 'strong', 'em', 'u', 's', 'sup', 'sub'] as $element) {
            $config = $config->allowElement($element);
        }

        return $config;
    }
}

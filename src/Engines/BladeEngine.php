<?php

declare(strict_types=1);

namespace Moe\Template\Engines;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\Factory;
use Moe\Template\Contracts\TemplateEngineInterface;

/**
 * Renders Blade template strings using Laravel's native Blade::render().
 *
 * WARNING: Only pass trusted, developer-managed templates to this engine.
 * Blade directives and PHP expressions are executed; do not pass untrusted
 * user-supplied input directly.
 */
class BladeEngine implements TemplateEngineInterface
{
    public function __construct(
        protected Factory $view,
    ) {}

    public function render(string $content, array $data = []): string
    {
        return Blade::render($content, $data);
    }

    public function name(): string
    {
        return 'blade';
    }

    public function validate(string $content): array
    {
        preg_match_all('/\{\{\s*\$?(\w+)\s*\}\}/', $content, $matches);

        return $matches[1] ?? [];
    }
}

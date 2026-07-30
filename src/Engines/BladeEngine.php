<?php

declare(strict_types=1);

namespace MOE\Template\Engines;

use Illuminate\View\Factory;
use MOE\Template\Contracts\TemplateEngineInterface;

class BladeEngine implements TemplateEngineInterface
{
    public function __construct(
        protected Factory $view,
    ) {}

    public function render(string $content, array $data = []): string
    {
        $compiled = $this->compileBladeString($content, $data);

        return $compiled;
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

    protected function compileBladeString(string $content, array $data = []): string
    {
        $compiled = \Illuminate\Support\Facades\Blade::compileString($content);

        ob_start();
        extract($data, EXTR_SKIP);
        eval('?>' . $compiled);
        $result = ob_get_clean();

        return $result ?: '';
    }
}

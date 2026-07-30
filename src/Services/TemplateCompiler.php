<?php

declare(strict_types=1);

namespace MOE\Template\Services;

use MOE\Template\Contracts\TemplateEngineInterface;
use MOE\Template\Models\Template;

class TemplateCompiler
{
    protected array $engines = [];

    public function registerEngine(string $name, TemplateEngineInterface $engine): void
    {
        $this->engines[$name] = $engine;
    }

    public function compile(Template $template, array $data = []): string
    {
        $engine = $this->resolve($template->engine ?? config('moe-template.default_engine', 'placeholder'));

        return $engine->render($template->content, $data);
    }

    public function resolve(string $name): TemplateEngineInterface
    {
        if (isset($this->engines[$name])) {
            return $this->engines[$name];
        }

        return $this->engines[$name] = app("template.engine.{$name}");
    }

    public function extractVariables(string $content, ?string $engineName = null): array
    {
        $engine = $this->resolve($engineName ?? config('moe-template.default_engine', 'placeholder'));

        return $engine->validate($content);
    }
}

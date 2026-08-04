<?php

declare(strict_types=1);

namespace Moe\Template\Contracts;

interface TemplateEngineInterface
{
    public function render(string $content, array $data = []): string;

    public function name(): string;

    public function validate(string $content): array;
}

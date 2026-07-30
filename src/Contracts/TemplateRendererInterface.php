<?php

declare(strict_types=1);

namespace MOE\Template\Contracts;

interface TemplateRendererInterface
{
    public function toPdf(string $html, array $options = []): string;

    public function toHtml(string $content, array $data = []): string;
}

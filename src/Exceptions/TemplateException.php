<?php

declare(strict_types=1);

namespace Moe\Template\Exceptions;

use RuntimeException;

class TemplateException extends RuntimeException
{
    public static function missingVariables(array $variables): self
    {
        $list = implode(', ', $variables);

        return new self("Missing required template variables: {$list}.");
    }

    public static function engineNotFound(string $engine): self
    {
        return new self("Template engine [{$engine}] is not registered.");
    }

    public static function renderFailed(string $message = ''): self
    {
        return new self("Failed to render template: {$message}");
    }
}

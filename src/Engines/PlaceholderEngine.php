<?php

declare(strict_types=1);

namespace MOE\Template\Engines;

use MOE\Template\Contracts\TemplateEngineInterface;

class PlaceholderEngine implements TemplateEngineInterface
{
    protected string $openToken;
    protected string $closeToken;

    public function __construct()
    {
        $config = config('moe-template.engines.placeholder', []);
        $this->openToken = $config['open_token'] ?? '{{';
        $this->closeToken = $config['close_token'] ?? '}}';
    }

    public function render(string $content, array $data = []): string
    {
        $result = $content;

        foreach ($data as $key => $value) {
            $placeholder = $this->openToken . $key . $this->closeToken;

            if (is_scalar($value) || is_null($value)) {
                $result = str_replace($placeholder, (string) ($value ?? ''), $result);
            }
        }

        return $result;
    }

    public function name(): string
    {
        return 'placeholder';
    }

    public function validate(string $content): array
    {
        preg_match_all('/' . preg_quote($this->openToken, '/') . '\s*(\w+)\s*' . preg_quote($this->closeToken, '/') . '/', $content, $matches);

        return $matches[1] ?? [];
    }
}

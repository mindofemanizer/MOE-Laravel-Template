<?php

declare(strict_types=1);

namespace MOE\Template\Services;

use Dompdf\Dompdf;
use MOE\Template\Exceptions\TemplateException;
use MOE\Template\Models\Template;

class TemplateService
{
    public function __construct(
        protected TemplateCompiler $compiler,
    ) {}

    public function create(array $data): Template
    {
        $data['version'] ??= 1;
        $data['engine'] ??= config('moe-template.default_engine', 'placeholder');

        return Template::create($data);
    }

    public function update(Template $template, array $data): Template
    {
        if (isset($data['content']) && $data['content'] !== $template->content) {
            $data['version'] = $template->version + 1;
        }

        $template->update($data);

        return $template->fresh();
    }

    public function render(Template $template, array $data = []): string
    {
        $missing = $this->validateRequired($template, $data);

        if (! empty($missing)) {
            throw TemplateException::missingVariables($missing);
        }

        return $this->compiler->compile($template, $data);
    }

    public function renderToHtml(Template $template, array $data = []): string
    {
        $content = $this->render($template, $data);

        return "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><title>{$template->name}</title></head><body>{$content}</body></html>";
    }

    public function renderToPdf(Template $template, array $data = [], array $options = []): string
    {
        $html = $this->renderToHtml($template, $data);

        $dompdf = new Dompdf;
        $dompdf->loadHtml($html);
        $dompdf->setPaper($options['paper'] ?? 'A4', $options['orientation'] ?? 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    public function extractVariables(Template $template): array
    {
        $declared = $template->variables ?? [];
        $extracted = $this->compiler->extractVariables($template->content, $template->engine);

        return array_unique(array_merge($declared, $extracted));
    }

    public function validateRequired(Template $template, array $data): array
    {
        $variables = $this->extractVariables($template);
        $missing = [];

        foreach ($variables as $var) {
            if (! array_key_exists($var, $data) || is_null($data[$var])) {
                $missing[] = $var;
            }
        }

        return $missing;
    }

    public function duplicate(Template $template, string $newName, ?string $newSlug = null): Template
    {
        return Template::create([
            'tenant_id' => $template->tenant_id,
            'category' => $template->category,
            'name' => $newName,
            'slug' => $newSlug ?: $template->slug . '-copy',
            'description' => $template->description,
            'content' => $template->content,
            'engine' => $template->engine,
            'variables' => $template->variables,
            'is_active' => false,
            'version' => 1,
        ]);
    }

    public function compiler(): TemplateCompiler
    {
        return $this->compiler;
    }
}

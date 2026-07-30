<?php

declare(strict_types=1);

use MOE\Template\Facades\Template as TemplateFacade;
use MOE\Template\Models\Template;
use MOE\Template\Services\TemplateService;
use MOE\Template\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->service = app(TemplateService::class);
});

it('resolves template service', function () {
    expect($this->service)->toBeInstanceOf(TemplateService::class);
});

it('creates template', function () {
    $template = $this->service->create([
        'name' => 'Akta Jual Beli',
        'slug' => 'akta-jual-beli',
        'content' => 'Dengan ini menyatakan bahwa {{nama_pembeli}} telah membeli...',
        'category' => 'akta',
    ]);

    expect($template->name)->toBe('Akta Jual Beli');
    expect($template->version)->toBe(1);
    expect($template->engine)->toBe('placeholder');
});

it('updates template and bumps version on content change', function () {
    $template = $this->service->create([
        'name' => 'Template A',
        'content' => 'Versi 1',
    ]);

    $updated = $this->service->update($template, ['content' => 'Versi 2']);

    expect($updated->version)->toBe(2);
});

it('renders template with data', function () {
    $template = $this->service->create([
        'name' => 'Surat Kuasa',
        'content' => 'Saya {{nama}}, memberikan kuasa kepada {{diberikan_kepada}}',
    ]);

    $result = $this->service->render($template, [
        'nama' => 'Budi',
        'diberikan_kepada' => 'Andi',
    ]);

    expect($result)->toBe('Saya Budi, memberikan kuasa kepada Andi');
});

it('validates missing required variables', function () {
    $template = $this->service->create([
        'name' => 'Test',
        'content' => '{{wajib_ada}} dan {{juga_wajib}}',
    ]);

    $this->service->render($template, ['wajib_ada' => 'ok']);
})->throws(\MOE\Template\Exceptions\TemplateException::class);

it('extracts variables from template', function () {
    $template = $this->service->create([
        'name' => 'Test',
        'content' => '{{a}} {{b}} {{c}} {{a}}',
    ]);

    $vars = $this->service->extractVariables($template);

    expect($vars)->toContain('a', 'b', 'c');
});

it('generates PDF output', function () {
    $template = $this->service->create([
        'name' => 'PDF Test',
        'content' => '<h1>{{judul}}</h1><p>Halo {{nama}}</p>',
    ]);

    $pdf = $this->service->renderToPdf($template, [
        'judul' => 'Test PDF',
        'nama' => 'User',
    ]);

    expect($pdf)->toBeString();
    expect(strlen($pdf))->toBeGreaterThan(100);
});

it('duplicates template', function () {
    $original = $this->service->create([
        'name' => 'Original',
        'slug' => 'original',
        'content' => 'Konten {{asli}}',
    ]);

    $copy = $this->service->duplicate($original, 'Duplikat', 'original-copy');

    expect($copy->name)->toBe('Duplikat');
    expect($copy->version)->toBe(1);
    expect($copy->is_active)->toBeFalse();
});

it('facade delegates to service', function () {
    $template = TemplateFacade::create([
        'name' => 'Facade Test',
        'content' => 'Halo {{nama}}',
    ]);

    expect($template)->toBeInstanceOf(Template::class);

    $result = TemplateFacade::render($template, ['nama' => 'Facade']);
    expect($result)->toBe('Halo Facade');
});

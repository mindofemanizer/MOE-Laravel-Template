<?php

declare(strict_types=1);

use Moe\Template\Contracts\TemplateEngineInterface;
use Moe\Template\Engines\PlaceholderEngine;
use Moe\Template\Services\TemplateCompiler;
use Moe\Template\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->compiler = app(TemplateCompiler::class);
});

it('resolves template compiler', function () {
    expect($this->compiler)->toBeInstanceOf(TemplateCompiler::class);
});

it('registers custom engine', function () {
    $engine = new PlaceholderEngine;
    $this->compiler->registerEngine('custom', $engine);

    expect($this->compiler->resolve('custom'))->toBe($engine);
});

it('resolves placeholder engine by default', function () {
    $engine = $this->compiler->resolve('placeholder');

    expect($engine)->toBeInstanceOf(TemplateEngineInterface::class);
    expect($engine->name())->toBe('placeholder');
});

it('placeholder engine replaces variables', function () {
    $engine = $this->compiler->resolve('placeholder');
    $result = $engine->render('Halo {{nama}}, selamat datang di {{aplikasi}}!', [
        'nama' => 'Budi',
        'aplikasi' => 'AktaraHub',
    ]);

    expect($result)->toBe('Halo Budi, selamat datang di AktaraHub!');
});

it('placeholder engine ignores missing variables', function () {
    $engine = $this->compiler->resolve('placeholder');
    $result = $engine->render('Test {{ada}} dan {{tidak_ada}}', ['ada' => 'OK']);

    expect($result)->toBe('Test OK dan {{tidak_ada}}');
});

it('extracts variables from content', function () {
    $vars = $this->compiler->extractVariables('{{nama}} dan {{alamat}} adalah {{nama}}');

    expect($vars)->toContain('nama', 'alamat');
});

it('compiles template content with data', function () {
    $template = new \Moe\Template\Models\Template([
        'content' => 'Invoice {{nomor}} untuk {{klien}}',
        'engine' => 'placeholder',
    ]);

    $result = $this->compiler->compile($template, [
        'nomor' => 'INV-001',
        'klien' => 'Budi Santoso',
    ]);

    expect($result)->toBe('Invoice INV-001 untuk Budi Santoso');
});

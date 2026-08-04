<?php

declare(strict_types=1);

namespace Moe\Template\Facades;

use Illuminate\Support\Facades\Facade;
use Moe\Template\Services\TemplateService;

/**
 * @method static \Moe\Template\Models\Template create(array $data)
 * @method static \Moe\Template\Models\Template update(\Moe\Template\Models\Template $template, array $data)
 * @method static string render(\Moe\Template\Models\Template $template, array $data = [])
 * @method static string renderToHtml(\Moe\Template\Models\Template $template, array $data = [])
 * @method static string renderToPdf(\Moe\Template\Models\Template $template, array $data = [], array $options = [])
 * @method static array extractVariables(\Moe\Template\Models\Template $template)
 * @method static array validateRequired(\Moe\Template\Models\Template $template, array $data)
 * @method static \Moe\Template\Models\Template duplicate(\Moe\Template\Models\Template $template, string $newName, ?string $newSlug = null)
 * @method static \Moe\Template\Services\TemplateCompiler compiler()
 */
class Template extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TemplateService::class;
    }
}

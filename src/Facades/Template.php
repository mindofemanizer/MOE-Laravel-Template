<?php

declare(strict_types=1);

namespace MOE\Template\Facades;

use Illuminate\Support\Facades\Facade;
use MOE\Template\Services\TemplateService;

/**
 * @method static \MOE\Template\Models\Template create(array $data)
 * @method static \MOE\Template\Models\Template update(\MOE\Template\Models\Template $template, array $data)
 * @method static string render(\MOE\Template\Models\Template $template, array $data = [])
 * @method static string renderToHtml(\MOE\Template\Models\Template $template, array $data = [])
 * @method static string renderToPdf(\MOE\Template\Models\Template $template, array $data = [], array $options = [])
 * @method static array extractVariables(\MOE\Template\Models\Template $template)
 * @method static array validateRequired(\MOE\Template\Models\Template $template, array $data)
 * @method static \MOE\Template\Models\Template duplicate(\MOE\Template\Models\Template $template, string $newName, ?string $newSlug = null)
 * @method static \MOE\Template\Services\TemplateCompiler compiler()
 */
class Template extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TemplateService::class;
    }
}

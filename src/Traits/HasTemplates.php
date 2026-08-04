<?php

declare(strict_types=1);

namespace Moe\Template\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Moe\Template\Models\Template;

trait HasTemplates
{
    public function templates(): MorphMany
    {
        return $this->morphMany(Template::class, 'templatable');
    }
}

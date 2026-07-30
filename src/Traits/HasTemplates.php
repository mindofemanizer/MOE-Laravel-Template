<?php

declare(strict_types=1);

namespace MOE\Template\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use MOE\Template\Models\Template;

trait HasTemplates
{
    public function templates(): MorphMany
    {
        return $this->morphMany(Template::class, 'templatable');
    }
}

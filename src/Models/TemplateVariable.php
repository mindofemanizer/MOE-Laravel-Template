<?php

declare(strict_types=1);

namespace Moe\Template\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateVariable extends Model
{
    protected $fillable = [
        'key',
        'name',
        'description',
        'type',
        'default_value',
        'is_required',
        'validation_rules',
        'category',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'validation_rules' => 'array',
        'sort_order' => 'integer',
    ];

    protected $table = 'template_variables';

    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}

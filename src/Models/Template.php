<?php

declare(strict_types=1);

namespace MOE\Template\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    protected $fillable = [
        'tenant_id',
        'category',
        'name',
        'slug',
        'description',
        'content',
        'engine',
        'variables',
        'is_active',
        'version',
        'metadata',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
        'version' => 'integer',
        'metadata' => 'array',
    ];

    protected $table = 'templates';

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    public function scopeLatestVersion($query)
    {
        return $query->orderByDesc('version')->limit(1);
    }
}

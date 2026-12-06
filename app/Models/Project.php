<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'summary', 'description', 'tools', 'category', 'client_name', 'project_url', 'completed_at', 'is_featured', 'is_published', 'sort_order'])]
class Project extends Model
{
    public function assets(): HasMany
    {
        return $this->hasMany(ProjectAsset::class)->orderBy('sort_order');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed_at' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}

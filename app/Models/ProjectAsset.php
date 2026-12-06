<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'asset_type', 'storage_path', 'alt_text', 'caption', 'sort_order'])]
class ProjectAsset extends Model
{
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getPublicUrlAttribute(): ?string
    {
        if ($this->getDriveEmbedUrlAttribute() !== null) {
            return $this->storage_path;
        }

        $supabaseUrl = config('services.supabase.url');
        $bucket = $this->asset_type === 'video'
            ? config('services.supabase.video_storage_bucket')
            : config('services.supabase.storage_bucket');

        if (! filled($supabaseUrl) || ! filled($bucket) || ! filled($this->storage_path)) {
            return null;
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $this->storage_path)));

        return rtrim($supabaseUrl, '/').'/storage/v1/object/public/'.rawurlencode($bucket).'/'.$encodedPath;
    }

    public function getDriveEmbedUrlAttribute(): ?string
    {
        if ($this->asset_type !== 'video') {
            return null;
        }

        $drivePath = parse_url($this->storage_path, PHP_URL_PATH);

        if (! is_string($drivePath) || preg_match('~^/file/d/([A-Za-z0-9_-]+)/(?:view|preview)?$~', $drivePath, $matches) !== 1) {
            return null;
        }

        return 'https://drive.google.com/file/d/'.$matches[1].'/preview';
    }
}

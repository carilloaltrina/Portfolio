<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['storage_path', 'alt_text', 'caption', 'sort_order', 'is_visible'])]
class CertificateAsset extends Model
{
    public function getPublicUrlAttribute(): ?string
    {
        $supabaseUrl = config('services.supabase.url');
        $bucket = config('services.supabase.storage_bucket');

        if (! filled($supabaseUrl) || ! filled($bucket) || ! filled($this->storage_path)) {
            return null;
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $this->storage_path)));

        return rtrim($supabaseUrl, '/').'/storage/v1/object/public/'.rawurlencode($bucket).'/'.$encodedPath;
    }
}

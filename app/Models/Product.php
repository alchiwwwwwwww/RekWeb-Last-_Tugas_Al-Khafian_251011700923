<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'brand', 'category', 'price', 'stock', 'resolution', 'sensor', 'lens', 'video', 'connectivity', 'description', 'image', 'featured'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'stock' => 'integer', 'featured' => 'boolean'];
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return Storage::disk('public')->url($this->image);
        }

        $category = strtolower($this->category ?? '');
        $illustration = match (true) {
            str_contains($category, 'instant') => 'camera-instant.svg',
            str_contains($category, 'action') => 'camera-action.svg',
            str_contains($category, 'compact') || str_contains($category, 'vlog') => 'camera-compact.svg',
            str_contains($category, 'dslr') => 'camera-dslr.svg',
            str_contains($category, 'bridge') => 'camera-bridge.svg',
            str_contains($category, 'cinema') => 'camera-cinema.svg',
            str_contains($category, 'medium') => 'camera-mediumformat.svg',
            default => 'camera-mirrorless.svg',
        };

        return asset('images/'.$illustration);
    }
}

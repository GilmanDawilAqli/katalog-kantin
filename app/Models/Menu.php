<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $guarded = [];

    public function stand()
    {
        return $this->belongsTo(Stand::class);
    }

    public function getFotoUrlAttribute()
    {
        if (!$this->foto_menu) {
            return 'https://placehold.co/400x400/e7f0eb/005d42?text=Menu';
        }
        return str_starts_with($this->foto_menu, 'http')
            ? $this->foto_menu
            : asset('storage/' . $this->foto_menu);
    }

    public function getTagsAttribute(): array
    {
        if (empty($this->label_tag)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->label_tag))));
    }
    
}
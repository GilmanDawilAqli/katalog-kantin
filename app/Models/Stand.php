<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stand extends Model
{
    protected $guarded = [];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function getFotoUrlAttribute()
    {
        if (!$this->foto_stan) {
            return 'https://placehold.co/400x400/e7f0eb/005d42?text=Stan';
        }
        return str_starts_with($this->foto_stan, 'http')
            ? $this->foto_stan
            : asset('storage/' . $this->foto_stan);
    }

    public function getTagsAttribute(): array
    {
        if (empty($this->label_tag)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->label_tag))));
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (empty($this->no_wa)) {
            return null;
        }

        $nomor = preg_replace('/[^0-9]/', '', $this->no_wa);

        // Ubah awalan 0 menjadi 62 (format internasional WhatsApp)
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $pesan = urlencode("Halo {$this->nama_stan}, saya melihat daftar menu di Katalog Kantin dan ingin menanyakan ketersediaan menu.");

        return "https://wa.me/{$nomor}?text={$pesan}";
    }
}
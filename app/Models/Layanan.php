<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $guarded = [];

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        return str_contains($this->gambar, '/') ? asset($this->gambar) : asset('image/'.$this->gambar);
    }
}

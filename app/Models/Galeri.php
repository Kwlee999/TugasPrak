<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function getGambarUrlAttribute(): string
    {
        return str_contains($this->gambar, '/') ? asset($this->gambar) : asset('image/'.$this->gambar);
    }
}

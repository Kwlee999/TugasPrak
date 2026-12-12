<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $guarded = [];

    public function getGambarUrlAttribute(): string
    {
        return str_contains($this->gambar, '/') ? asset($this->gambar) : asset('image/'.$this->gambar);
    }
}

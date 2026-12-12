<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $guarded = [];

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        return str_contains($this->logo, '/') ? asset($this->logo) : asset('image/'.$this->logo);
    }
}

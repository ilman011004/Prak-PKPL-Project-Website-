<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $fillable = ['judul', 'isi', 'gambar', 'sumber', 'judul_sumber'];

    /**
     * Get the full URL for the image
     */
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return Storage::url($this->gambar);
        }
        
        // Return default image if no image is set
        return asset('images/no-image.svg');
    }

    /**
     * Get the image path for storage operations
     */
    public function getGambarPathAttribute()
    {
        return $this->gambar ? storage_path('app/public/' . $this->gambar) : null;
    }

    /**
     * Check if image exists in storage
     */
    public function hasGambar()
    {
        return $this->gambar && Storage::disk('public')->exists($this->gambar);
    }
}
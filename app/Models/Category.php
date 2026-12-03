<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model kategori layanan joki yang dikelola dari panel admin.
 */
class Category extends Model
{
    protected $fillable = [
        'nama',
        'slug',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'kategori', 'nama');
    }
}

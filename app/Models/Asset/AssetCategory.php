<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;

class AssetCategory extends Model
{
    protected $fillable = ['name', 'description'];

    public function attributes() { return $this->hasMany(AssetAttribute::class); }
    public function assets()     { return $this->hasMany(Asset::class); }
    protected static function booted()
    {
        static::deleting(function ($category) {
            $category->attributes()->delete();
        });
    }
}

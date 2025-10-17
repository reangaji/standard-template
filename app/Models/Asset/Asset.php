<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = ['asset_category_id','name','created_by'];

    public function category() { return $this->belongsTo(AssetCategory::class); }
    public function values()   { return $this->hasMany(AssetValue::class); }
    protected static function booted()
    {
        static::deleting(function ($asset) {
            $asset->values()->delete();
        });
    }
}

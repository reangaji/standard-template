<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;

class AssetAttribute extends Model
{
    protected $fillable = [
        'asset_category_id','name','code','type','options',
        'is_encrypted','is_masked','classification',
    ];

    protected $casts = [
        'options' => 'array',
        'is_encrypted' => 'boolean',
        'is_masked' => 'boolean',
    ];

    public function category()     { return $this->belongsTo(AssetCategory::class); }
    public function permissions()  { return $this->hasMany(AssetAttributeRolePermission::class); }
    protected static function booted()
    {
        static::deleting(function ($attribute) {
            $attribute->values()->delete();
        });
    }
}

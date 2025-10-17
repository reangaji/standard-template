<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;


class AssetAttributeRolePermission extends Model
{
    protected $fillable = ['asset_attribute_id','role_name','can_view_encrypted','can_view_classified'];

    public function attribute() { return $this->belongsTo(AssetAttribute::class); }
}

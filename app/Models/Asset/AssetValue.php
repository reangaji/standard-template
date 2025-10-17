<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;
use App\Services\EncryptionService;
use Illuminate\Support\Facades\Storage;

class AssetValue extends Model
{
    protected $fillable = ['asset_id','asset_attribute_id','value'];

    public function attribute() { return $this->belongsTo(AssetAttribute::class); }
    public function asset()     { return $this->belongsTo(Asset::class); }

    // Helper tampilkan nilai untuk UI (masked/unencrypted/file link)
    public function getDisplayValueAttribute()
    {
        $attr = $this->attribute;

        if ($attr->type === 'file' && $this->value) {
            // tampilkan link (atur protection/temporary URLs kalau perlu)
            return Storage::url($this->value);
        }

        if ($attr->is_encrypted) {
            // check role (sesuaikan dengan RBACmu)
            $user = auth()->user();
            if (!$user || !$user->hasRole(['superadmin','admin_data'])) {
                return '••••••••';
            }
            $dec = EncryptionService::decrypt($this->value);
            return $attr->is_masked ? EncryptionService::mask($dec) : $dec;
        }

        return $this->value;
    }

    // Setter generik (ketika di-set langsung dienkripsi bila perlu)
    public function setValueAttribute($val)
    {
        $attr = $this->attribute; // pastikan attribute sudah ter-load ketika dipakai

        if ($attr?->type === 'file' && request()->hasFile($attr->code)) {
            $file = request()->file($attr->code);
            $path = $file->store("assets/{$this->asset_id}");
            $this->attributes['value'] = $path;
            return;
        }

        if ($attr?->is_encrypted) {
            $this->attributes['value'] = EncryptionService::encrypt($val);
            return;
        }

        $this->attributes['value'] = $val;
    }
}

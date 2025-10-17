<?php

declare(strict_types=1);

namespace App\Policies\Asset;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Asset\AssetCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class AssetCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('view_any_asset_category');
    }

    public function view(AuthUser $authUser, AssetCategory $assetCategory): bool
    {
        return $authUser->can('view_asset_category');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('create_asset_category');
    }

    public function update(AuthUser $authUser, AssetCategory $assetCategory): bool
    {
        return $authUser->can('update_asset_category');
    }

    public function delete(AuthUser $authUser, AssetCategory $assetCategory): bool
    {
        return $authUser->can('delete_asset_category');
    }

    public function restore(AuthUser $authUser, AssetCategory $assetCategory): bool
    {
        return $authUser->can('restore_asset_category');
    }

    public function forceDelete(AuthUser $authUser, AssetCategory $assetCategory): bool
    {
        return $authUser->can('force_delete_asset_category');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('force_delete_any_asset_category');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('restore_any_asset_category');
    }

    public function replicate(AuthUser $authUser, AssetCategory $assetCategory): bool
    {
        return $authUser->can('replicate_asset_category');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('reorder_asset_category');
    }

}
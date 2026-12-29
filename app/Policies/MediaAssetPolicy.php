<?php

namespace App\Policies;

use App\Models\MediaAsset;
use App\Models\Message;
use App\Models\User;

class MediaAssetPolicy
{
    public function upload(User $user, MediaAsset $asset): bool
    {
        return $asset->owner_id === $user->id;
    }

    public function view(User $user, MediaAsset $asset): bool
    {
        if (! $asset->is_private) {
            return true;
        }

        if ($asset->owner_id === $user->id) {
            return true;
        }

        if (str_starts_with($asset->purpose->value, 'kyc_')) {
            return $user->hasAdminPermission('kyc');
        }

        if ($asset->purpose->value === 'chat_attachment') {
            if ($user->hasAdminPermission('reports')) {
                return true;
            }

            return Message::query()
                ->where('attachment_id', $asset->id)
                ->whereHas('conversation', fn ($q) => $q->where('client_id', $user->id)->orWhere('freelancer_id', $user->id))
                ->exists();
        }

        return false;
    }
}

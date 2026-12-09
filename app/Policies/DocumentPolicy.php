<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function view(User $user, Document $document): bool
    {
        return (bool) $user->is_active;
    }

    public function create(User $user): bool
    {
        return (bool) $user->is_active && $user->canManageContent();
    }

    public function update(User $user, Document $document): bool
    {
        return $user->is_active && ($user->isAdministrator() || $document->uploader_id === $user->id);
    }

    public function delete(User $user, Document $document): bool
    {
        return $this->update($user, $document);
    }

    public function restore(User $user, Document $document): bool
    {
        return $user->isAdministrator();
    }

    public function forceDelete(User $user, Document $document): bool
    {
        return $user->isAdministrator();
    }
}

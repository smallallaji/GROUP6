<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return (bool) $user->is_active;
    }

    public function create(User $user): bool
    {
        return (bool) $user->is_active && $user->canManageContent();
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->is_active && ($user->isAdministrator() || $announcement->author_id === $user->id);
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $this->update($user, $announcement);
    }

    public function restore(User $user, Announcement $announcement): bool
    {
        return $user->isAdministrator();
    }

    public function forceDelete(User $user, Announcement $announcement): bool
    {
        return $user->isAdministrator();
    }
}

<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Lead $lead)
    {
        $roles = $user->roles->pluck('name');

        if ($roles->contains('Admin')) return true;
        if ($roles->contains('Manager')) return true;
        if ($roles->contains('Sales')) {
            return $lead->assignments()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    public function create(User $user)
    {
        $roles = $user->roles->pluck('name');
        return $roles->intersect(['Admin', 'Manager'])->isNotEmpty();
    }

    public function assign(User $user)
    {
        $roles = $user->roles->pluck('name');
        return $roles->intersect(['Admin', 'Manager'])->isNotEmpty();
    }

    public function update(User $user, Lead $lead)
    {
        $roles = $user->roles->pluck('name');
        if ($roles->contains('Admin')) return true;
        if ($roles->contains('Manager')) return true;
        if ($roles->contains('Sales')) return true;
        return false;
    }

    public function delete(User $user)
    {
        $roles = $user->roles->pluck('name');
        return $roles->intersect(['Admin', 'Manager'])->isNotEmpty();
    }

    public function restore(User $user, Lead $lead): bool
    {
        return false;
    }

    public function forceDelete(User $user, Lead $lead): bool
    {
        return false;
    }
}

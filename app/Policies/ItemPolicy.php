<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Item;

class ItemPolicy
{
    /**
     * Only admins can create new items.
     */
    public function create(User $user)
    {
        return $user->role === 'admin';
    }

    /**
     * Only admins can update an item.
     */
    public function update(User $user, Item $item)
    {
        return $user->role === 'admin';
    }

    /**
     * Only admins can delete an item.
     */
    public function delete(User $user, Item $item)
    {
        return $user->role === 'admin';
    }

    /**
     * Everyone who is logged in can view items.
     */
    public function view(User $user, Item $item)
    {
        return true;
    }

    public function viewAny(User $user)
    {
        return true;
    }
}

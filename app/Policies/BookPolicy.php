<?php

namespace App\Policies;

use App\Models\User;

class BookPolicy
{
    /**
     * Create a new policy instance.
     */
    public function create(User $user) {
        return $user->hasAnyRole(['admin', 'staff']);
    }

    public function update(User $user) {
        return $user->hasAnyRole(['admin', 'staff']);
    }
}

<?php

namespace App\Policies;

use App\Models\Catatan;
use App\Models\User;

class CatatanPolicy
{
    public function view(User $user, Catatan $catatan): bool
    {
        return $user->id === $catatan->user_id;
    }

    public function update(User $user, Catatan $catatan): bool
    {
        return $user->id === $catatan->user_id;
    }

    public function delete(User $user, Catatan $catatan): bool
    {
        return $user->id === $catatan->user_id;
    }
}

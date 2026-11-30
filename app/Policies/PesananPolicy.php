<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function delete(User $user, Pesanan $pesanan): bool
    {
        return $user->role === 'admin';
    }
}

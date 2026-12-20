<?php

namespace App\Policies;

use App\Models\Reservasi;
use App\Models\User;

class ReservasiPolicy
{
    public function view(User $user, Reservasi $reservasi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->pasien && $user->pasien->id === $reservasi->pasien_id;
    }

    public function update(User $user, Reservasi $reservasi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->pasien
            && $user->pasien->id === $reservasi->pasien_id
            && $reservasi->status === 'menunggu';
    }

    public function delete(User $user, Reservasi $reservasi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->pasien
            && $user->pasien->id === $reservasi->pasien_id
            && $reservasi->status === 'menunggu';
    }

    public function downloadRujukan(User $user, Reservasi $reservasi): bool
    {
        return $this->view($user, $reservasi);
    }
}

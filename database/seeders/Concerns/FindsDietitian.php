<?php

namespace Database\Seeders\Concerns;

use App\Models\User;

trait FindsDietitian
{
    /**
     * Takvim kayıtlarının bağlanacağı mevcut yöneticiyi bulur. Kullanıcı oluşturmaz, değiştirmez.
     */
    protected function dietitian(): ?User
    {
        $dietitian = User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', 'super_admin'))
            ->first();

        if (! $dietitian) {
            $this->command?->warn('super_admin rolünde kullanıcı bulunamadı, takvim kayıtları atlandı.');
        }

        return $dietitian;
    }
}

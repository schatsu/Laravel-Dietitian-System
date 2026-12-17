<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Zap\Facades\Zap;

class NewYearBlockSeeder extends Seeder
{
    /**
     * Yılbaşı gününü müsaitlik takviminde blokla.
     */
    public function run(): void
    {
        $dietitian = User::role('super_admin')->first();

        if (!$dietitian) {
            $this->command->info('Super admin kullanıcı bulunamadı. Seeder atlandı.');
            return;
        }

        // 2026 Yılbaşı günü (1 Ocak 2026) - Sadece tek gün
        $this->command->info('Yılbaşı günü bloklama yapılıyor...');

        Zap::for($dietitian)
            ->named('Yılbaşı Tatili')
            ->blocked()
            ->from('2026-01-01')
            ->addPeriod('00:00', '23:59')
            ->save();

        $this->command->info('✅ 1 Ocak 2026 (Yılbaşı) başarıyla bloklandı.');
        $this->command->info('');
        $this->command->info('🎉 Yılbaşı günü müsaitlik takviminde bloklandı!');
    }
}

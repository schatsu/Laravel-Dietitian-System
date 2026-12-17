<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\FindsDietitian;
use Illuminate\Database\Seeder;
use Zap\Facades\Zap;

class NewYearBlockSeeder extends Seeder
{
    use FindsDietitian;

    /**
     * Gelecek yılbaşı gününü müsaitlik takviminde blokla.
     */
    public function run(): void
    {
        $dietitian = $this->dietitian();

        if (! $dietitian) {
            return;
        }

        $newYear = today()->addYear()->startOfYear()->format('Y-m-d');

        if ($dietitian->blockedSchedules()->whereDate('start_date', $newYear)->exists()) {
            return;
        }

        Zap::for($dietitian)
            ->named('Yılbaşı Tatili')
            ->blocked()
            ->from($newYear) // bitişi olmayan tek seferlik blok yalnızca o günü kapatır
            ->addPeriod('00:00', '23:59')
            ->save();
    }
}

<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\FindsDietitian;
use Illuminate\Database\Seeder;
use Zap\Facades\Zap;

class DietitianScheduleSeeder extends Seeder
{
    use FindsDietitian;

    /**
     * Bugünden gelecek yılın sonuna kadar çalışma saatlerini tanımlar.
     *
     * Öğle arası ayrı bir blok olarak eklenmez: haftalık bloklar o günün tamamını kapatıyor.
     * Bunun yerine sabah ve öğleden sonra iki ayrı saat aralığı verilir.
     */
    public function run(): void
    {
        $dietitian = $this->dietitian();

        if (! $dietitian) {
            return;
        }

        $hasCurrentSchedule = $dietitian->availabilitySchedules()
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('end_date')->orWhereDate('end_date', '>=', today()))
            ->exists();

        if ($hasCurrentSchedule) {
            $this->command?->info('Geçerli bir çalışma takvimi zaten var, atlandı.');

            return;
        }

        $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

        // Zap bir takvimi en fazla 365 gün ve bugünden ileri kabul ettiği için yıllara bölünür.
        $ranges = [
            [today(), today()->endOfYear()],
            [today()->addYear()->startOfYear(), today()->addYear()->endOfYear()],
        ];

        foreach ($ranges as [$start, $end]) {
            $range = [$start->format('Y-m-d'), $end->format('Y-m-d')];

            Zap::for($dietitian)
                ->named("Hafta İçi Çalışma Saatleri ({$start->year})")
                ->availability()
                ->between(...$range)
                ->addPeriod('09:00', '12:00')
                ->addPeriod('14:00', '18:00')
                ->weekly($weekdays)
                ->withMetadata(['session_duration' => 45, 'buffer_time' => 15])
                ->save();

            Zap::for($dietitian)
                ->named("Cumartesi Çalışma Saatleri ({$start->year})")
                ->availability()
                ->between(...$range)
                ->addPeriod('10:00', '13:00')
                ->weekly(['saturday'])
                ->withMetadata(['session_duration' => 45, 'buffer_time' => 15])
                ->save();
        }
    }
}

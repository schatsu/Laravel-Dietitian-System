<?php

namespace Database\Seeders;

use App\Services\BookAppointmentService;
use Carbon\CarbonInterface;
use Database\Seeders\Concerns\FindsDietitian;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    use FindsDietitian;

    /**
     * Örnek randevular. Takvimde tek bir randevu bile varsa hiçbir şey eklemez.
     */
    public function run(): void
    {
        $dietitian = $this->dietitian();

        if (! $dietitian) {
            return;
        }

        if ($dietitian->appointmentSchedules()->exists()) {
            $this->command?->info('Randevu kayıtları mevcut, örnek randevular atlandı.');

            return;
        }

        // [iş günü farkı, başlangıç, bitiş, ad, durum, not]
        $appointments = [
            [-60, '10:00', '10:45', 'Elif Kaya', 'approved', 'İlk görüşme'],
            [-52, '14:00', '14:45', 'Mehmet Öztürk', 'approved', 'İlk görüşme'],
            [-45, '11:00', '11:45', 'Kerem Yıldırım', 'approved', 'Sporcu beslenmesi'],
            [-38, '15:00', '15:45', 'Selin Aksoy', 'rejected', 'Danışan tarih değişikliği istedi'],
            [-30, '09:00', '09:45', 'Elif Kaya', 'approved', 'Kontrol randevusu'],
            [-22, '16:00', '16:45', 'Emre Can', 'approved', 'İlk görüşme'],
            [-15, '10:00', '10:45', 'Murat Şahin', 'approved', 'Kontrol randevusu'],
            [-8, '14:00', '14:45', 'Funda Tekin', 'approved', 'Kan tahlili değerlendirmesi'],
            [-3, '11:00', '11:45', 'Mehmet Öztürk', 'approved', 'Kontrol randevusu'],
            [1, '10:00', '10:45', 'Elif Kaya', 'approved', 'Kontrol randevusu'],
            [2, '14:00', '14:45', 'Zeynep Çelik', 'pending', 'Glutensiz beslenme planı'],
            [3, '09:00', '09:45', 'Kerem Yıldırım', 'approved', 'Ölçüm ve plan güncelleme'],
            [5, '16:00', '16:45', 'Emre Can', 'pending', 'Online görüşme talebi'],
        ];

        $service = new BookAppointmentService($dietitian);

        // Geçmiş aylardaki örnekler için "ileri tarih" şartı yalnızca burada kaldırılır.
        $requireFutureDates = config('zap.validation.require_future_dates', true);
        config(['zap.validation.require_future_dates' => false]);

        try {
            foreach ($appointments as $index => [$offset, $start, $end, $name, $status, $note]) {
                $service->bookAppointment(
                    date: $this->workday($offset)->format('Y-m-d'),
                    startTime: $start,
                    endTime: $end,
                    clientData: [
                        'name' => $name,
                        'email' => str($name)->slug('.').'@example.com',
                        'phone' => sprintf('(500) 000 01 %02d', $index + 1),
                        'note' => $note,
                        'status' => $status,
                    ],
                );
            }
        } finally {
            config(['zap.validation.require_future_dates' => $requireFutureDates]);
        }
    }

    /**
     * Hafta sonunu ve tatil olarak bloklanan yılbaşını atlayarak iş günü hesaplar.
     */
    private function workday(int $offset): CarbonInterface
    {
        $date = today()->addWeekdays($offset);

        return $date->isSameDay($date->copy()->startOfYear()) ? $date->addWeekday() : $date;
    }
}

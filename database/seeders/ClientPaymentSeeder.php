<?php

namespace Database\Seeders;

use App\Enums\ClientPaymentMethodEnum as Method;
use App\Enums\ClientPaymentStatusEnum as Status;
use App\Models\Client;
use App\Models\ClientPayment;
use Illuminate\Database\Seeder;

class ClientPaymentSeeder extends Seeder
{
    /**
     * Örnek ödemeler. Tarihler bugüne göre hesaplanır ki paneldeki kazanç grafikleri dolu görünsün.
     * Gerçek ödeme kaydı varsa hiçbir şey eklemez.
     */
    public function run(): void
    {
        if (ClientPayment::query()->exists()) {
            $this->command?->info('Ödeme kayıtları mevcut, örnek ödemeler atlandı.');

            return;
        }

        // Yalnızca ClientSeeder'ın eklediği örnek danışanlara ödeme bağlanır.
        $clients = Client::query()->where('email', 'like', '%@example.com')->pluck('id', 'first_name');

        // [danışan, kaç gün önce, tutar, yöntem, durum, not]
        $payments = [
            ['Elif', 150, 1500, Method::CREDIT_CARD, Status::COMPLETED, 'İlk görüşme ücreti'],
            ['Mehmet', 138, 1500, Method::CASH, Status::COMPLETED, 'İlk görüşme ücreti'],
            ['Ayşe', 121, 1250, Method::CASH, Status::COMPLETED, 'Kontrol seansı'],
            ['Kerem', 112, 4500, Method::BANK_TRANSFER, Status::COMPLETED, '4 seanslık sporcu paketi'],
            ['Selin', 96, 1500, Method::CREDIT_CARD, Status::REFUNDED, 'Danışan şehir değiştirdi, ücret iade edildi'],
            ['Elif', 90, 1250, Method::CREDIT_CARD, Status::COMPLETED, 'Kontrol seansı'],
            ['Zeynep', 74, 1500, Method::CREDIT_CARD, Status::COMPLETED, 'İlk görüşme ücreti'],
            ['Emre', 63, 1500, Method::BANK_TRANSFER, Status::COMPLETED, 'İlk görüşme ücreti'],
            ['Mustafa', 55, 1500, Method::OTHER, Status::CANCELLED, 'Randevu iptal edildi'],
            ['Funda', 47, 4500, Method::CREDIT_CARD, Status::COMPLETED, '4 seanslık paket'],
            ['Mehmet', 33, 1250, Method::CASH, Status::COMPLETED, 'Kontrol seansı'],
            ['Murat', 26, 1500, Method::CREDIT_CARD, Status::COMPLETED, 'İlk görüşme ücreti'],
            ['Elif', 14, 1250, Method::CREDIT_CARD, Status::COMPLETED, 'Kontrol seansı'],
            ['Emre', 8, 1250, Method::BANK_TRANSFER, Status::COMPLETED, 'Kontrol seansı'],
            ['Zeynep', 3, 1250, Method::CREDIT_CARD, Status::COMPLETED, 'Kontrol seansı'],
            ['Murat', 1, 1250, Method::CASH, Status::COMPLETED, 'Kontrol seansı'],
            ['Elif', 0, 1250, Method::CREDIT_CARD, Status::COMPLETED, 'Kontrol seansı'],
            ['Mustafa', 0, 1500, Method::BANK_TRANSFER, Status::PENDING, 'Havale bekleniyor'],
        ];

        foreach ($payments as [$name, $daysAgo, $amount, $method, $status, $notes]) {
            if (! $clients->has($name)) {
                continue;
            }

            $date = today()->subDays($daysAgo);

            ClientPayment::query()->create([
                'client_id' => $clients[$name],
                'amount' => $amount,
                'payment_method' => $method,
                'payment_status' => $status,
                'session_date' => $date,
                'payment_date' => in_array($status, [Status::PENDING, Status::CANCELLED], true) ? null : $date,
                'notes' => $notes,
            ]);
        }
    }
}

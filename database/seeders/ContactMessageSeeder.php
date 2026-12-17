<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Örnek iletişim mesajları. Gerçek mesaj varsa hiçbir şey eklemez.
     */
    public function run(): void
    {
        if (ContactMessage::query()->exists()) {
            $this->command?->info('İletişim mesajları mevcut, örnek mesajlar atlandı.');

            return;
        }

        $messages = [
            ['Deniz Arslan', 'Online danışmanlık', 'Merhaba, şehir dışında yaşıyorum. Online danışmanlık süreci nasıl ilerliyor, bilgi alabilir miyim?'],
            ['Burcu Koç', 'Gebelikte beslenme', 'Gebeliğimin 14. haftasındayım. Beslenme planı için hangi tahlilleri getirmem gerekiyor?'],
            ['Onur Polat', 'Sporcu beslenmesi', 'Haftada 5 gün ağırlık çalışıyorum, kas kazanımı için program almak istiyorum. En yakın uygun tarih nedir?'],
            ['Gizem Aydın', 'Çocuk beslenmesi', '9 yaşındaki oğlum çok seçici besleniyor. Çocuklar için de danışmanlık veriyor musunuz?'],
            ['Serkan Uçar', 'Randevu saati', 'Mesai saatlerim nedeniyle hafta içi gelemiyorum. Cumartesi günleri randevu alabilir miyim?'],
        ];

        foreach ($messages as $index => [$name, $subject, $message]) {
            ContactMessage::query()->create([
                'name' => $name,
                'email' => str($name)->slug('.').'@example.com',
                'phone' => sprintf('(500) 000 02 %02d', $index + 1),
                'subject' => $subject,
                'message' => $message,
            ]);
        }
    }
}

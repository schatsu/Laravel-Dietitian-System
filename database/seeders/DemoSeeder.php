<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Paneli göstermek için örnek danışan, ödeme, diyet programı, mesaj ve randevu ekler.
     * Her seeder, kendi tablosunda kayıt varsa hiçbir şey eklemez; gerçek verilerle karışmaz.
     */
    public function run(): void
    {
        $this->call([
            ClientSeeder::class,
            ClientPaymentSeeder::class,
            DietProgramSeeder::class,
            ContactMessageSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}

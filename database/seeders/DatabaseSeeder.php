<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Sitenin tamamını doldurur. Kullanıcılara ve rollere dokunmaz, tekrar çalıştırılabilir.
     *
     * Yalnızca site içeriği için: php artisan db:seed --class=SiteSeeder
     */
    public function run(): void
    {
        $this->call([
            SiteSeeder::class,
            DemoSeeder::class,
        ]);
    }
}

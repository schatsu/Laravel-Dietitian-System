<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class SiteSeeder extends Seeder
{
    /**
     * Ziyaretçilerin gördüğü içeriği ve çalışma takvimini doldurur.
     * Var olan kayıtların üzerine yazmaz, yalnızca eksikleri tamamlar.
     */
    public function run(): void
    {
        $this->call([
            SiteSettingsSeeder::class,
            SliderSeeder::class,
            AboutSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            PageSeeder::class,
            CategorySeeder::class,
            BlogSeeder::class,
            MealCategorySeeder::class,
            MealSeeder::class,
            DietitianScheduleSeeder::class,
            NewYearBlockSeeder::class,
        ]);

        // Ön yüz bu anahtarları önbellekte tutuyor; bazıları süresiz.
        foreach ([
            'about', 'active_services', 'active_sliders', 'featured_blogs',
            'header_services', 'pages', 'services', 'testimonial',
        ] as $key) {
            Cache::forget($key);
        }

        if (! file_exists(public_path('storage'))) {
            $this->command?->warn('public/storage bağlantısı yok; görsellerin görünmesi için "php artisan storage:link" çalıştırın.');
        }
    }
}

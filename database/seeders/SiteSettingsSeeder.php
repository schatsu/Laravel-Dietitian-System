<?php

namespace Database\Seeders;

use App\Settings\SiteSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Ad, iletişim ve sosyal medya ayarları ayar migration'larından gelir; burada yalnızca boş logolar doldurulur.
     */
    public function run(): void
    {
        $settings = app(SiteSettings::class);

        // "dark" koyu renkli logodur (açık zemin), "light" beyaz logodur (koyu zemin).
        foreach (['site_logo_dark' => 'logo-koyu.png', 'site_logo_light' => 'logo-acik.png'] as $setting => $image) {
            if (filled($settings->{$setting})) {
                continue;
            }

            Storage::disk('public')->put("logo/{$image}", file_get_contents(database_path("seeders/images/{$image}")));
            $settings->{$setting} = "logo/{$image}";
        }

        $settings->save();
    }
}

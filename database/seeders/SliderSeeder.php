<?php

namespace Database\Seeders;

use App\Models\Slider;
use Database\Seeders\Concerns\AttachesSeedImages;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    use AttachesSeedImages;

    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Dengeli Beslenme ile Sağlıklı Yaşam',
                'slug' => 'dengeli-beslenme-ile-saglikli-yasam',
                'description' => 'Yasaklar yerine denge: sevdiğiniz yemeklerden vazgeçmeden sağlıklı beslenin.',
                'link' => '/hizmetlerim',
                'image' => 'slider-dengeli-beslenme.jpg',
            ],
            [
                'title' => 'Size Özel Beslenme Planı',
                'slug' => 'size-ozel-beslenme-plani',
                'description' => 'Yaşam tarzınıza, sağlık durumunuza ve hedefinize göre hazırlanan sürdürülebilir program.',
                'link' => '/randevu-al',
                'image' => 'slider-kisiye-ozel-plan.jpg',
            ],
            [
                'title' => 'Online Diyet Danışmanlığı',
                'slug' => 'online-diyet-danismanligi',
                'description' => 'Nerede olursanız olun, görüntülü görüşme ile beslenme danışmanlığı alın.',
                'link' => '/hizmetlerim/online-diyet-danismanligi',
                'image' => 'slider-online-danismanlik.jpg',
            ],
        ];

        foreach ($sliders as $index => $data) {
            $image = $data['image'];
            unset($data['image']);

            $slider = Slider::query()->firstOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'order' => $index + 1, 'is_active' => true],
            );

            $this->attachImage($slider, $image, 'slider');
        }
    }
}

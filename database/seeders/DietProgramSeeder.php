<?php

namespace Database\Seeders;

use App\Enums\DietProgramStatusEnum;
use App\Enums\MealTimeEnum;
use App\Enums\ProgramDayEnum;
use App\Models\Client;
use App\Models\DietProgram;
use App\Models\Meal;
use Illuminate\Database\Seeder;

class DietProgramSeeder extends Seeder
{
    /**
     * Örnek haftalık diyet programları. Gerçek program varsa hiçbir şey eklemez.
     */
    public function run(): void
    {
        if (DietProgram::query()->exists()) {
            $this->command?->info('Diyet programları mevcut, örnek programlar atlandı.');

            return;
        }

        $clients = Client::query()->where('email', 'like', '%@example.com')->get()->keyBy('first_name');
        $meals = Meal::query()->get()->keyBy('name');

        // Menülerde bu danışanların alerjen kaydı olan besinler (çilek, yer fıstığı, mantar, kivi, ceviz) yoktur.
        $programs = [
            ['Elif', '4 Haftalık Kilo Verme Programı', 'balanced', -14, 14, 'Günde en az 2 litre su. Haftada 3 gün 45 dakika tempolu yürüyüş.'],
            ['Mehmet', 'Kilo Koruma Programı', 'balanced', -7, 21, 'Akşam yemeği en geç 20.00. Ara öğünler atlanmayacak.'],
            ['Kerem', 'Kas Kazanımı Programı', 'protein', -10, 32, 'Antrenman günlerinde ara öğün antrenmandan 1 saat önce tüketilecek.'],
            ['Murat', 'Yağ Oranı Azaltma Programı', 'protein', -3, 25, 'Maç günlerinde karbonhidrat porsiyonu bir birim artırılacak.'],
            ['Emre', 'Demir Destekli Beslenme Programı', 'balanced', -50, -20, 'Çay ve kahve yemeklerden en az 1 saat sonra içilecek.'],
        ];

        foreach ($programs as [$name, $title, $menu, $start, $target, $notes]) {
            $client = $clients->get($name);

            if (! $client) {
                continue;
            }

            $program = $client->dietPrograms()->create([
                'name' => $title,
                'start_date' => today()->addDays($start),
                'target_date' => today()->addDays($target),
                'program_notes' => $notes,
                'status' => $target >= 0 ? DietProgramStatusEnum::ACTIVE : DietProgramStatusEnum::PASSIVE,
            ]);

            foreach (ProgramDayEnum::cases() as $dayIndex => $day) {
                foreach ($this->menus()[$menu] as $mealTime => $options) {
                    foreach ($options[$dayIndex % count($options)] as $mealName) {
                        if (! $meal = $meals->get($mealName)) {
                            continue;
                        }

                        $program->items()->create([
                            'meal_id' => $meal->id,
                            'day' => $day,
                            'meal_time' => MealTimeEnum::from($mealTime),
                            'quantity' => $meal->default_quantity,
                            'unit' => $meal->unit->value,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Öğün başına dönüşümlü seçenekler; günler sırayla bu listelerden beslenir.
     *
     * @return array<string, array<string, list<list<string>>>>
     */
    private function menus(): array
    {
        return [
            'balanced' => [
                'breakfast' => [
                    ['Yumurta', 'Beyaz Peynir', 'Domates', 'Salatalık', 'Tam Buğday Ekmeği'],
                    ['Beyaz Peynir', 'Zeytin', 'Domates', 'Çavdar Ekmeği'],
                    ['Yumurta', 'Zeytin', 'Salatalık', 'Kepekli Ekmek'],
                ],
                'lunch' => [
                    ['Mercimek Çorbası', 'Fırında Tavuk', 'Çoban Salata'],
                    ['Kuru Fasulye', 'Bulgur Pilavı', 'Ayran'],
                    ['Ton Balıklı Salata', 'Tam Buğday Ekmeği'],
                    ['Türlü', 'Bulgur Pilavı', 'Mevsim Salata'],
                ],
                'snack' => [
                    ['Elma', 'Badem'],
                    ['Mandalina', 'Fındık'],
                    ['Armut', 'Kuru Kayısı'],
                ],
                'dinner' => [
                    ['Yayla Çorbası', 'Izgara Köfte', 'Mevsim Salata'],
                    ['Domates Çorbası', 'Fırında Tavuk', 'Akdeniz Salatası'],
                    ['Tarhana Çorbası', 'İmam Bayıldı', 'Çoban Salata'],
                ],
            ],
            'protein' => [
                'breakfast' => [
                    ['Yumurta', 'Beyaz Peynir', 'Tam Buğday Ekmeği', 'Domates'],
                    ['Menemen', 'Beyaz Peynir', 'Çavdar Ekmeği'],
                ],
                'lunch' => [
                    ['Fırında Tavuk', 'Bulgur Pilavı', 'Mevsim Salata'],
                    ['Izgara Köfte', 'Nohutlu Pilav', 'Çoban Salata'],
                    ['Ton Balıklı Salata', 'Tam Buğday Ekmeği', 'Ayran'],
                ],
                'snack' => [
                    ['Muz', 'Badem'],
                    ['Elma', 'Fındık'],
                ],
                'dinner' => [
                    ['Mercimek Çorbası', 'Izgara Köfte', 'Akdeniz Salatası'],
                    ['Tavuk Çorbası', 'Etli Kuru Fasulye', 'Mevsim Salata'],
                    ['Ezogelin Çorbası', 'Fırında Tavuk', 'Çoban Salata'],
                ],
            ],
        ];
    }
}

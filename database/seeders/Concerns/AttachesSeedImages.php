<?php

namespace Database\Seeders\Concerns;

use Spatie\MediaLibrary\HasMedia;
use Throwable;

trait AttachesSeedImages
{
    /**
     * database/seeders/images altındaki görseli modele ekler.
     * Koleksiyonda zaten görsel varsa (panelden yüklenmiş olabilir) dokunmaz.
     */
    protected function attachImage(HasMedia $model, string $image, string $collection): void
    {
        if ($model->hasMedia($collection)) {
            return;
        }

        // Kuyruk çalışanı kapalı olsa bile görsel boyutları hemen üretilsin.
        config(['media-library.queue_connection_name' => 'sync']);

        try {
            $model->addMedia(database_path("seeders/images/{$image}"))
                ->preservingOriginal()
                ->toMediaCollection($collection);
        } catch (Throwable $e) {
            $this->command?->warn("Görsel eklenemedi ({$image}): {$e->getMessage()}");
        }
    }
}

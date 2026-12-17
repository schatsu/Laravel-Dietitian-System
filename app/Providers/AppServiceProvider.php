<?php

namespace App\Providers;

use Filament\Forms\Components\DateTimePicker;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        // Panelde biçimi ayrıca verilmemiş tüm tarihler Türkçe düzende gösterilir.
        Table::$defaultDateDisplayFormat = Infolist::$defaultDateDisplayFormat = DateTimePicker::$defaultDateDisplayFormat = 'd.m.Y';
        Table::$defaultDateTimeDisplayFormat = Infolist::$defaultDateTimeDisplayFormat = DateTimePicker::$defaultDateTimeDisplayFormat = 'd.m.Y H:i';
        Table::$defaultTimeDisplayFormat = Infolist::$defaultTimeDisplayFormat = 'H:i';
        Blade::directive('safeBlank', function () {
            return 'target="_blank" rel="noopener noreferrer"';
        });
    }
}

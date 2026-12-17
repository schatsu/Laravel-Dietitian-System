<?php

namespace Tests\Feature;

use App\Filament\Resources\AppointmentResource\Pages\CreateAppointment;
use App\Filament\Resources\AppointmentResource\Pages\EditAppointment;
use App\Filament\Resources\AppointmentResource\Widgets\CalendarWidget;
use App\Models\User;
use App\Services\BookAppointmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use Zap\Facades\Zap;
use Zap\Models\Schedule;

class AppointmentBookingTest extends TestCase
{
    use RefreshDatabase;

    private const MONDAY = '2026-12-21';

    private const TUESDAY = '2026-12-22';

    private User $dietitian;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-17 08:00:00');

        Role::findOrCreate('super_admin');
        $this->dietitian = User::factory()->create();
        $this->dietitian->assignRole('super_admin');

        Gate::before(fn () => true);
        $this->actingAs($this->dietitian);

        Zap::for($this->dietitian)
            ->named('Çalışma Saatleri')
            ->availability()
            ->between('2026-12-17', '2026-12-31')
            ->addPeriod('09:00', '17:00')
            ->weekly(['monday', 'tuesday', 'wednesday', 'thursday', 'friday'])
            ->withMetadata(['session_duration' => 45, 'buffer_time' => 15])
            ->save();
    }

    public function test_weekly_block_closes_only_its_own_hours(): void
    {
        $this->service()->blockTime('Öğle Arası', '12:00', '14:00', year: 2027);
        Schedule::query()->where('name', 'Öğle Arası')->update(['start_date' => '2026-12-17']);

        $this->assertSame(
            ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'],
            $this->openSlots(self::MONDAY),
        );
    }

    public function test_one_off_block_closes_only_its_own_hours_on_that_day(): void
    {
        Zap::for($this->dietitian)->named('Toplantı')->blocked()->from(self::MONDAY)->addPeriod('15:00', '17:00')->save();

        $this->assertSame(['09:00', '10:00', '11:00', '12:00', '13:00', '14:00'], $this->openSlots(self::MONDAY));
        $this->assertCount(8, $this->openSlots(self::TUESDAY));
    }

    public function test_leave_spanning_several_days_closes_every_day_in_range(): void
    {
        Zap::for($this->dietitian)->named('İzin')->blocked()->between(self::MONDAY, '2026-12-23')->addPeriod('00:00', '23:59')->save();

        $this->assertSame([], $this->openSlots(self::MONDAY));
        $this->assertSame([], $this->openSlots(self::TUESDAY));
        $this->assertSame([], $this->openSlots('2026-12-23'));
        $this->assertCount(8, $this->openSlots('2026-12-24'));
    }

    public function test_passive_block_is_ignored(): void
    {
        Zap::for($this->dietitian)->named('İzin')->blocked()->from(self::MONDAY)->addPeriod('00:00', '23:59')->inactive()->save();

        $this->assertCount(8, $this->openSlots(self::MONDAY));
    }

    public function test_appointment_can_be_created_from_the_panel_form(): void
    {
        $this->book(self::MONDAY, '10:00', '10:45');

        Livewire::test(CreateAppointment::class)
            ->fillForm(['appointment_date' => self::MONDAY])
            ->assertFormFieldExists('time_slot', fn ($field) => array_keys($field->getOptions()) === [
                '09:00-09:45', '11:00-11:45', '12:00-12:45', '13:00-13:45', '14:00-14:45', '15:00-15:45', '16:00-16:45',
            ])
            ->fillForm(['time_slot' => '11:00-11:45', 'metadata' => ['client_name' => 'Deniz Arslan', 'status' => 'approved']])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertAppointment('Deniz Arslan', self::MONDAY, '11:00', '11:45');
    }

    public function test_appointment_keeps_its_own_slot_when_edited(): void
    {
        $appointment = $this->book(self::MONDAY, '10:00', '10:45');

        Livewire::test(EditAppointment::class, ['record' => $appointment->getKey()])
            ->assertFormFieldExists('time_slot', fn ($field) => array_key_exists('10:00-10:45', $field->getOptions()))
            ->fillForm(['metadata' => ['client_name' => 'Elif Kaya', 'status' => 'approved']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertAppointment('Elif Kaya', self::MONDAY, '10:00', '10:45');
        $this->assertSame('approved', $appointment->refresh()->metadata['status']);
    }

    public function test_appointment_can_be_moved_from_the_edit_page(): void
    {
        $appointment = $this->book(self::MONDAY, '10:00', '10:45');

        Livewire::test(EditAppointment::class, ['record' => $appointment->getKey()])
            ->fillForm(['appointment_date' => self::TUESDAY])
            ->fillForm(['time_slot' => '14:00-14:45'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertAppointment('Elif Kaya', self::TUESDAY, '14:00', '14:45');
        $this->assertContains('10:00', $this->openSlots(self::MONDAY));
    }

    public function test_appointment_can_be_created_from_the_calendar(): void
    {
        Livewire::test(CalendarWidget::class)
            ->mountAction('create')
            ->setActionData(['appointment_date' => '2026-12-17'])
            ->setActionData(['time_slot' => '09:00-09:45', 'metadata' => ['client_name' => 'Onur Polat', 'status' => 'pending']])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertAppointment('Onur Polat', '2026-12-17', '09:00', '09:45');
    }

    public function test_appointment_can_be_moved_from_the_calendar(): void
    {
        $appointment = $this->book(self::MONDAY, '10:00', '10:45');

        Livewire::test(CalendarWidget::class)
            ->call('onEventDrop', ['id' => $appointment->getKey()], [], [], [], null, null)
            ->assertActionDataSet(['time_slot' => '10:00-10:45'])
            ->setActionData(['appointment_date' => self::TUESDAY])
            ->setActionData(['time_slot' => '15:00-15:45'])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertAppointment('Elif Kaya', self::TUESDAY, '15:00', '15:45');
    }

    private function service(): BookAppointmentService
    {
        return new BookAppointmentService($this->dietitian);
    }

    private function book(string $date, string $start, string $end): Schedule
    {
        return $this->service()->bookAppointment($date, $start, $end, ['name' => 'Elif Kaya']);
    }

    /**
     * @return list<string>
     */
    private function openSlots(string $date): array
    {
        return collect($this->service()->getAvailableSlots($date))
            ->where('available', true)
            ->pluck('start_time')
            ->values()
            ->all();
    }

    private function assertAppointment(string $client, string $date, string $start, string $end): void
    {
        $appointments = $this->dietitian->appointmentSchedules()->with('periods')->get();

        $this->assertCount(1, $appointments->where('metadata.client_name', $client));

        $appointment = $appointments->firstWhere('metadata.client_name', $client);

        $this->assertSame($date, Carbon::parse($appointment->start_date)->format('Y-m-d'));
        $this->assertCount(1, $appointment->periods);

        $period = $appointment->periods->first();

        $this->assertSame($date, Carbon::parse($period->date)->format('Y-m-d'));
        $this->assertSame($start, Carbon::parse($period->start_time)->format('H:i'));
        $this->assertSame($end, Carbon::parse($period->end_time)->format('H:i'));
    }
}

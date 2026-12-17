<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Zap\Facades\Zap;
use Zap\Models\Schedule;

class BookAppointmentService
{
    protected User $dietitian;

    public function __construct(?User $dietitian = null)
    {
        $this->dietitian = $dietitian ?? User::role('super_admin')->first();
    }


    public function setupAvailability(
        array  $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
        string $startTime = '09:00',
        string $endTime = '17:00',
        ?int   $year = null
    ): Schedule
    {
        $year = $year ?? Carbon::now()->year;

        return Zap::for($this->dietitian)
            ->named('Çalışma Saatleri')
            ->availability()
            ->forYear($year)
            ->addPeriod($startTime, $endTime)
            ->weekly($days)
            ->save();
    }

    public function blockTime(
        string $name,
        string $startTime,
        string $endTime,
        array  $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
        ?int   $year = null
    ): Schedule
    {
        $year = $year ?? Carbon::now()->year;

        return Zap::for($this->dietitian)
            ->named($name)
            ->blocked()
            ->forYear($year)
            ->addPeriod($startTime, $endTime)
            ->weekly($days)
            ->save();
    }

    public function blockDateRange(
        string $name,
        string $startDate,
        string $endDate,
        string $startTime = '00:00',
        string $endTime = '23:59'
    ): Schedule
    {
        return Zap::for($this->dietitian)
            ->named($name)
            ->blocked()
            ->between($startDate, $endDate)
            ->addPeriod($startTime, $endTime)
            ->save();
    }

    public function getAvailableSlots(string $date, ?int $duration = null, ?int $buffer = null): array
    {
        $settings = $this->getSessionSettings();
        $duration = $duration ?? $settings['session_duration'];
        $buffer = $buffer ?? $settings['buffer_time'];

        $slots = $this->dietitian->getBookableSlots($date, $duration, $buffer);

        $istanbulNow = now('Europe/Istanbul');
        $isToday = $date === $istanbulNow->format('Y-m-d');
        $blockedHours = $this->getBlockedHours($date);

        $existingAppointments = $this->dietitian->appointmentSchedules()
            ->with('periods')
            ->get()
            ->flatMap(function ($schedule) use ($date) {
                return $schedule->periods->filter(function ($period) use ($date) {
                    $periodDate = $period->date instanceof Carbon
                        ? $period->date->format('Y-m-d')
                        : (string) $period->date;
                    return $periodDate === $date;
                })->map(function ($period) {
                    return substr($period->start_time, 0, 5) . '-' . substr($period->end_time, 0, 5);
                });
            })
            ->toArray();

        $processedSlots = array_map(function ($slot) use ($existingAppointments, $blockedHours, $isToday, $istanbulNow) {
            $startTime = substr($slot['start_time'], 0, 5);
            $endTime = substr($slot['end_time'], 0, 5);
            $slotKey = $startTime . '-' . $endTime;

            $isBooked = in_array($slotKey, $existingAppointments);

            $isPast = $isToday && ($startTime < $istanbulNow->format('H:i'));

            $isBlocked = $blockedHours->contains(
                fn (array $hours) => $startTime < $hours['end'] && $endTime > $hours['start']
            );

            return [
                'start_time' => $startTime,
                'end_time'   => $endTime,
                'is_booked'  => $isBooked,
                'is_past'    => $isPast,
                'is_blocked' => $isBlocked,
                'available'  => !$isBlocked && !$isBooked && !$isPast,
            ];
        }, $slots);

        usort($processedSlots, function ($a, $b) {
            return $a['start_time'] <=> $b['start_time'];
        });

        return $processedSlots;
    }

    /**
     * Verilen günde geçerli blokların kapattığı saat aralıkları.
     */
    protected function getBlockedHours(string $date): SupportCollection
    {
        return $this->dietitian->blockedSchedules()
            ->active()
            ->forDate($date)
            ->with('periods')
            ->get()
            // Bitiş tarihi girilmemiş tek seferlik blok yalnızca başladığı günü kapatır.
            ->filter(fn (Schedule $schedule) => $schedule->is_recurring
                || $schedule->end_date
                || $schedule->start_date->format('Y-m-d') === $date)
            ->flatMap(fn (Schedule $schedule) => $schedule->periods->isEmpty()
                // Saat aralığı girilmemiş blok günün tamamını kapatır.
                ? [['start' => '00:00', 'end' => '24:00']]
                : $schedule->periods->map(fn ($period) => [
                    'start' => substr($period->start_time, 0, 5),
                    'end' => substr($period->end_time, 0, 5),
                ]));
    }

    /**
     * Paneldeki saat seçimi için müsait saatler. Düzenlenen randevunun kendi saati de listede kalır.
     *
     * @return array<string, string>
     */
    public function getSlotOptions(string $date, ?Schedule $appointment = null): array
    {
        $slots = collect($this->getAvailableSlots($date))
            ->where('available', true)
            ->map(fn (array $slot) => $slot['start_time'] . '-' . $slot['end_time']);

        $period = $appointment?->periods->first();

        if ($period && Carbon::parse($period->date)->format('Y-m-d') === $date) {
            $slots->push(substr($period->start_time, 0, 5) . '-' . substr($period->end_time, 0, 5));
        }

        return $slots->unique()
            ->sort()
            ->mapWithKeys(fn (string $slot) => [$slot => str_replace('-', ' - ', $slot)])
            ->all();
    }

    public function getSessionSettings(): array
    {
        $availability = $this->dietitian->availabilitySchedules()
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($availability && is_array($availability->metadata)) {
            return [
                'session_duration' => (int)($availability->metadata['session_duration'] ?? 45),
                'buffer_time' => (int)($availability->metadata['buffer_time'] ?? 15),
            ];
        }

        return [
            'session_duration' => 45,
            'buffer_time' => 15,
        ];
    }

    public function isBookableAt(string $date, ?int $duration = null): bool
    {
        $settings = $this->getSessionSettings();
        $duration = $duration ?? $settings['session_duration'];

        return $this->dietitian->isBookableAt($date, $duration);
    }

    public function bookAppointment(
        string $date,
        string $startTime,
        string $endTime,
        array  $clientData
    ): Schedule
    {
        return Zap::for($this->dietitian)
            ->named($clientData['name'] . ' - Randevu')
            ->appointment()
            ->from($date)
            ->addPeriod($startTime, $endTime)
            ->withMetadata([
                'client_name' => $clientData['name'],
                'client_email' => $clientData['email'] ?? null,
                'client_phone' => $clientData['phone'] ?? null,
                'note' => $clientData['note'] ?? null,
                'status' => $clientData['status'] ?? 'pending',
            ])
            ->save();
    }

    /**
     * Panel formundan (randevu sayfası veya takvim) gelen veriyle randevu oluşturur.
     */
    public function createFromForm(array $data): Schedule
    {
        [$startTime, $endTime] = explode('-', $data['time_slot']);

        return $this->bookAppointment(
            Carbon::parse($data['appointment_date'])->format('Y-m-d'),
            trim($startTime),
            trim($endTime),
            [
                'name' => $data['metadata']['client_name'],
                'email' => $data['metadata']['client_email'] ?? null,
                'phone' => $data['metadata']['client_phone'] ?? null,
                'note' => $data['metadata']['note'] ?? null,
                'status' => $data['metadata']['status'] ?? 'pending',
            ]
        );
    }

    /**
     * Panel formundan (randevu sayfası veya takvim) gelen veriyle randevuyu ve saatini günceller.
     */
    public function updateFromForm(Schedule $appointment, array $data): Schedule
    {
        [$startTime, $endTime] = explode('-', $data['time_slot']);
        $date = Carbon::parse($data['appointment_date'])->format('Y-m-d');
        $metadata = $data['metadata'] ?? [];

        return DB::transaction(function () use ($appointment, $date, $startTime, $endTime, $metadata) {
            $appointment->periods()->delete();
            $appointment->periods()->create([
                'date' => $date,
                'start_time' => trim($startTime),
                'end_time' => trim($endTime),
                'is_available' => false,
            ]);

            $appointment->update([
                'name' => ($metadata['client_name'] ?? 'Randevu') . ' - Randevu',
                'start_date' => $date,
                'metadata' => [
                    'client_name' => $metadata['client_name'] ?? null,
                    'client_email' => $metadata['client_email'] ?? null,
                    'client_phone' => $metadata['client_phone'] ?? null,
                    'note' => $metadata['note'] ?? null,
                    'status' => $metadata['status'] ?? 'pending',
                ],
            ]);

            return $appointment;
        });
    }

    public function cancelAppointment(int $scheduleId): bool
    {
        $schedule = Schedule::query()->find($scheduleId);

        if ($schedule && $schedule->isAppointment()) {
            $schedule->delete();
            return true;
        }

        return false;
    }


    public function getNextAvailableSlot(string $fromDate, int $duration = 60, int $buffer = 15): ?array
    {
        return $this->dietitian->getNextBookableSlot($fromDate, $duration, $buffer);
    }

    public function getSchedulesForDateRange(string $startDate, string $endDate): Collection
    {
        return $this->dietitian->schedulesForDateRange($startDate, $endDate)->get();
    }

    public function getAppointments(): Collection
    {
        return $this->dietitian->appointmentSchedules()->with('periods')->get();
    }

    public function getAvailabilities(): Collection
    {
        return $this->dietitian->availabilitySchedules()->with('periods')->get();
    }

    public function getBlockedSchedules(): Collection
    {
        return $this->dietitian->blockedSchedules()->with('periods')->get();
    }

    public function setDietitian(User $dietitian): self
    {
        $this->dietitian = $dietitian;
        return $this;
    }

    public function getDietitian(): User
    {
        return $this->dietitian;
    }
}

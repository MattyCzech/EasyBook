<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;

class BookingService
{
    /**
     * Working hours for different days of the week
     */
    const WORKING_HOURS = [
        'monday' => [9, 10, 11, 13, 14, 15, 16],
        'tuesday' => [9, 10, 11, 13, 14, 15, 16],
        'wednesday' => [9, 10, 11, 13, 14, 15, 16],
        'thursday' => [9, 10, 11, 13, 14, 15, 16],
        'friday' => [9, 10, 11, 13, 14, 15],
        'saturday' => [10, 11, 12, 13, 14],
        'sunday' => [] // closed
    ];

    /**
     * Get working hours for specific date
     */
    public function getWorkingHoursForDate(string $date): array
    {
        $dayName = Carbon::parse($date)->format('l'); // Monday, Tuesday...
        return self::WORKING_HOURS[strtolower($dayName)] ?? [];
    }

    /**
     * Get available hours for date and service
     */
    public function getAvailableHours(string $date, int $serviceId): Collection
    {
        // Working hours for the given day
        $workingHours = $this->getWorkingHoursForDate($date);
        
        if (empty($workingHours)) {
            return collect();
        }

        // Already booked hours for the given day and service
        $bookedHours = Booking::where('service_id', $serviceId)
            ->whereDate('date', $date)
            ->whereIn('status', ['confirmed', 'pending'])
            ->pluck('hour')
            ->toArray();

        // Return only available hours
        $availableHours = array_diff($workingHours, $bookedHours);

        return collect($availableHours)->map(function(int $hour) {
            return [
                'hour' => $hour,
                'display' => $hour . ':00 - ' . ($hour + 1) . ':00',
                'label' => $hour . ':00'
            ];
        })->values();
    }

    /**
     * Check if hour is available for booking
     */
    public function isHourAvailable(string $date, int $hour, int $serviceId): bool
    {
        // Check working hours
        $workingHours = $this->getWorkingHoursForDate($date);
        if (!in_array($hour, $workingHours)) {
            return false;
        }

        // Check existing bookings
        return !Booking::where('service_id', $serviceId)
            ->whereDate('date', $date)
            ->where('hour', $hour)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();
    }

    /**
     * Create new booking
     */
    public function createBooking(array $data): Booking
    {
        // Verify availability
        if (!$this->isHourAvailable($data['date'], $data['hour'], $data['service_id'])) {
            throw new Exception('This time slot is no longer available');
        }

        // Get service price
        $service = Service::findOrFail($data['service_id']);
        $data['total_price'] = $service->price;

        return Booking::create($data);
    }

    /**
     * Get all bookings for specific date (day overview)
     */
    public function getBookingsForDate(string $date): Collection
    {
        return Booking::with(['service', 'user'])
            ->whereDate('date', $date)
            ->orderBy('hour')
            ->get();
    }

    /**
     * Check if date is in the future
     */
    public function isFutureDate(string $date): bool
    {
        return Carbon::parse($date)->isFuture() || Carbon::parse($date)->isToday();
    }
}
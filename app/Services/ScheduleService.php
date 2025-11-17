<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;

class ScheduleService
{
    /**
     * Check if a specific date/time slot is available
     */
    public function isSlotAvailable(Carbon $datetime, ?Order $excludeOrder = null): bool
    {
        // Allow 2 hours booking window
        $windowStart = $datetime->copy()->subHours(2);
        $windowEnd = $datetime->copy()->addHours(2);

        $query = Order::whereBetween('scheduled_at', [$windowStart, $windowEnd])
            ->whereNotIn('status', ['cancelled']);

        if ($excludeOrder) {
            $query->where('id', '!=', $excludeOrder->id);
        }

        return $query->count() < 3; // Max 3 orders per 4-hour window
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableSlots(Carbon $date): array
    {
        $slots = [];
        $startHour = 8; // 8 AM
        $endHour = 18;  // 6 PM

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $slotTime = $date->copy()->setHour($hour)->setMinute(0);
            if ($this->isSlotAvailable($slotTime)) {
                $slots[] = $slotTime->format('H:i');
            }
        }

        return $slots;
    }

    /**
     * Get next 30 days with slot information
     */
    public function getAvailableDates(int $days = 30): array
    {
        $dates = [];
        $startDate = Carbon::tomorrow();

        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            // Skip Sundays and public holidays if needed
            if ($date->dayOfWeek !== Carbon::SUNDAY) {
                $slots = $this->getAvailableSlots($date);
                if (!empty($slots)) {
                    $dates[] = [
                        'date' => $date->format('Y-m-d'),
                        'day_name' => $date->getTranslatedDayName(),
                        'slots_count' => count($slots),
                        'available' => true,
                    ];
                }
            }
        }

        return $dates;
    }

    /**
     * Schedule an order
     */
    public function scheduleOrder(Order $order, Carbon $datetime, string $location): bool
    {
        if (!$this->isSlotAvailable($datetime, $order)) {
            return false;
        }

        $order->update([
            'scheduled_at' => $datetime,
            'location_address' => $location,
            'status' => 'scheduled',
        ]);

        return true;
    }
}

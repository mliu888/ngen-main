<?php

namespace App\Library;

class CustomerManager
{
    /**
     * Calculate customer lifetime value
     */
    public static function calculateCustomerLifetimeValue($totalSpent, $visitCount, $avgMonthsBetweenVisits)
    {
        if ($visitCount == 0) {
            return [
                'estimated_lifetime_value' => 0,
                'average_order_value' => 0,
                'estimated_lifespan_months' => 0
            ];
        }

        // Simple CLV calculation: (Average Order Value) x (Purchase Frequency) x (Customer Lifespan in months)
        $averageOrderValue = $totalSpent / $visitCount;
        $purchaseFrequency = $visitCount;

        // Estimate customer lifespan based on visit frequency (in months)
        $estimatedLifespanMonths = 36; // 3 years default
        if ($avgMonthsBetweenVisits > 0) {
            $visitsPerYear = 12 / $avgMonthsBetweenVisits;
            $estimatedLifespanMonths = min(60, max(12, $visitsPerYear * 5)); // Between 1-5 years
        }

        $lifetimeValue = $averageOrderValue * ($estimatedLifespanMonths / ($avgMonthsBetweenVisits ?: 3));

        return [
            'estimated_lifetime_value' => round($lifetimeValue, 2),
            'average_order_value' => round($averageOrderValue, 2),
            'estimated_lifespan_months' => round($estimatedLifespanMonths)
        ];
    }

    /**
     * Generate customer reminders based on vehicle maintenance schedule
     */
    public static function generateCustomerReminders($customerId, $vehicleData = [])
    {
        $reminders = [];

        // Basic reminder logic
        foreach ($vehicleData as $vehicle) {
            $mileage = $vehicle['mileage'] ?? 0;

            // Oil change reminder (every 5,000 miles)
            if ($mileage % 5000 > 4500 || $mileage % 5000 < 500) {
                $reminders[] = [
                    'type' => 'oil_change',
                    'vehicle_id' => $vehicle['id'] ?? null,
                    'message' => 'Oil change due soon',
                    'due_at' => now()->addWeeks(2)
                ];
            }

            // Tire rotation (every 7,500 miles)
            if ($mileage % 7500 > 7000 || $mileage % 7500 < 500) {
                $reminders[] = [
                    'type' => 'tire_rotation',
                    'vehicle_id' => $vehicle['id'] ?? null,
                    'message' => 'Tire rotation recommended',
                    'due_at' => now()->addWeeks(4)
                ];
            }
        }

        return $reminders;
    }
}

<?php

namespace App\Library;

/**
 * AutoMechanicsLibrary - Common Library for Auto Mechanics and Tire Shops
 * 
 * This library provides shared functionality for automotive service businesses
 * including tire shops, auto repair shops, and general automotive services.
 */

class AutoMechanicsLibrary
{
    /**
     * Tire size calculator and validator
     */
    public static function parseTireSize($tireSize)
    {
        // Parse tire size format: 225/45R17
        $pattern = '/^(\d{2,3})\/(\d{2})R?(\d{2})$/';
        
        if (preg_match($pattern, $tireSize, $matches)) {
            return [
                'width' => $matches[1],
                'aspect_ratio' => $matches[2],
                'rim_diameter' => $matches[3],
                'formatted' => "{$matches[1]}/{$matches[2]}R{$matches[3]}"
            ];
        }
        
        return null;
    }

    /**
     * Calculate tire price based on size and type
     */
    public static function calculateTirePrice($width, $aspectRatio, $rimDiameter, $brand = 'standard')
    {
        $basePrice = 50;
        
        // Price adjustments based on size
        $widthFactor = ($width / 100);
        $rimFactor = ($rimDiameter / 10);
        
        $brandMultipliers = [
            'economy' => 1.0,
            'standard' => 1.2,
            'premium' => 1.5,
            'performance' => 2.0
        ];
        
        $multiplier = $brandMultipliers[$brand] ?? 1.2;
        
        return round($basePrice * $widthFactor * $rimFactor * $multiplier, 2);
    }

    /**
     * Service labor time calculator (in hours)
     */
    public static function getServiceLaborTime($serviceType)
    {
        $laborTimes = [
            'oil_change' => 0.5,
            'tire_rotation' => 0.5,
            'tire_mount_balance' => 1.0,
            'brake_pads_front' => 1.5,
            'brake_pads_rear' => 1.5,
            'brake_rotors_front' => 2.0,
            'brake_rotors_rear' => 2.0,
            'alignment' => 1.0,
            'suspension_inspection' => 1.0,
            'shocks_struts_front' => 2.5,
            'shocks_struts_rear' => 2.5,
            'control_arm' => 2.0,
            'tie_rod' => 1.5,
            'diagnostic' => 1.0,
            'battery_replacement' => 0.5,
            'air_filter' => 0.25,
            'cabin_filter' => 0.5,
            'spark_plugs' => 1.5,
            'transmission_fluid' => 1.0,
            'coolant_flush' => 1.0,
            'power_steering_fluid' => 0.5
        ];
        
        return $laborTimes[$serviceType] ?? 1.0;
    }

    /**
     * Calculate service cost
     */
    public static function calculateServiceCost($serviceType, $laborRate = 95.00, $partsCost = 0)
    {
        $laborHours = self::getServiceLaborTime($serviceType);
        $laborCost = $laborHours * $laborRate;
        
        return [
            'labor_hours' => $laborHours,
            'labor_cost' => round($laborCost, 2),
            'parts_cost' => round($partsCost, 2),
            'subtotal' => round($laborCost + $partsCost, 2),
            'tax' => round(($laborCost + $partsCost) * 0.0925, 2), // 9.25% tax
            'total' => round(($laborCost + $partsCost) * 1.0925, 2)
        ];
    }

    /**
     * Vehicle identification decoder
     */
    public static function decodeVIN($vin)
    {
        if (strlen($vin) !== 17) {
            return null;
        }
        
        return [
            'vin' => $vin,
            'country' => substr($vin, 0, 1),
            'manufacturer' => substr($vin, 0, 3),
            'vehicle_descriptor' => substr($vin, 3, 5),
            'check_digit' => substr($vin, 8, 1),
            'model_year' => self::getModelYearFromVIN(substr($vin, 9, 1)),
            'plant' => substr($vin, 10, 1),
            'serial' => substr($vin, 11, 6)
        ];
    }

    /**
     * Get model year from VIN position 10
     */
    private static function getModelYearFromVIN($char)
    {
        $yearCodes = [
            'A' => 2010, 'B' => 2011, 'C' => 2012, 'D' => 2013, 'E' => 2014,
            'F' => 2015, 'G' => 2016, 'H' => 2017, 'J' => 2018, 'K' => 2019,
            'L' => 2020, 'M' => 2021, 'N' => 2022, 'P' => 2023, 'R' => 2024,
            'S' => 2025, 'T' => 2026, 'V' => 2027, 'W' => 2028, 'X' => 2029,
            'Y' => 2030
        ];
        
        // Handle numeric codes for earlier years
        if (is_numeric($char)) {
            return 2000 + (int)$char;
        }
        
        return $yearCodes[$char] ?? null;
    }

    /**
     * Maintenance schedule calculator
     */
    public static function getMaintenanceSchedule($mileage)
    {
        $schedule = [];
        
        // Oil change every 5000 miles
        if ($mileage % 5000 < 1000) {
            $schedule[] = [
                'service' => 'Oil Change',
                'priority' => 'high',
                'next_due' => ceil($mileage / 5000) * 5000
            ];
        }
        
        // Tire rotation every 7500 miles
        if ($mileage % 7500 < 1000) {
            $schedule[] = [
                'service' => 'Tire Rotation',
                'priority' => 'medium',
                'next_due' => ceil($mileage / 7500) * 7500
            ];
        }
        
        // Brake inspection every 15000 miles
        if ($mileage % 15000 < 1000) {
            $schedule[] = [
                'service' => 'Brake Inspection',
                'priority' => 'high',
                'next_due' => ceil($mileage / 15000) * 15000
            ];
        }
        
        // Alignment check every 20000 miles
        if ($mileage % 20000 < 1000) {
            $schedule[] = [
                'service' => 'Wheel Alignment',
                'priority' => 'medium',
                'next_due' => ceil($mileage / 20000) * 20000
            ];
        }
        
        // Major service every 30000 miles
        if ($mileage % 30000 < 1000) {
            $schedule[] = [
                'service' => 'Major Service',
                'priority' => 'high',
                'next_due' => ceil($mileage / 30000) * 30000
            ];
        }
        
        return $schedule;
    }

    /**
     * Tire tread depth checker
     */
    public static function checkTreadDepth($depth32nds)
    {
        if ($depth32nds >= 8) {
            return [
                'status' => 'good',
                'recommendation' => 'Tires are in good condition',
                'color' => 'green'
            ];
        } elseif ($depth32nds >= 4) {
            return [
                'status' => 'fair',
                'recommendation' => 'Monitor tire wear, consider replacement soon',
                'color' => 'yellow'
            ];
        } else {
            return [
                'status' => 'replace',
                'recommendation' => 'Tires need immediate replacement - unsafe',
                'color' => 'red'
            ];
        }
    }

    /**
     * Invoice number generator
     */
    public static function generateInvoiceNumber($prefix = 'INV')
    {
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));
        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Customer discount calculator
     */
    public static function calculateDiscount($subtotal, $discountType, $discountValue, $customerLevel = 'regular')
    {
        $levelDiscounts = [
            'regular' => 0,
            'preferred' => 5,
            'vip' => 10,
            'commercial' => 15
        ];
        
        $levelDiscount = ($subtotal * ($levelDiscounts[$customerLevel] ?? 0) / 100);
        
        if ($discountType === 'percentage') {
            $discount = ($subtotal * $discountValue / 100);
        } elseif ($discountType === 'fixed') {
            $discount = $discountValue;
        } else {
            $discount = 0;
        }
        
        $totalDiscount = $discount + $levelDiscount;
        
        return [
            'level_discount' => round($levelDiscount, 2),
            'additional_discount' => round($discount, 2),
            'total_discount' => round($totalDiscount, 2),
            'discounted_price' => round($subtotal - $totalDiscount, 2)
        ];
    }

    /**
     * Warranty calculator
     */
    public static function calculateWarranty($productType, $brand, $purchaseDate)
    {
        $warranties = [
            'tire' => [
                'economy' => ['months' => 36, 'miles' => 40000],
                'standard' => ['months' => 48, 'miles' => 50000],
                'premium' => ['months' => 60, 'miles' => 60000],
                'performance' => ['months' => 36, 'miles' => 40000]
            ],
            'battery' => [
                'default' => ['months' => 36, 'miles' => null]
            ],
            'brake_pads' => [
                'default' => ['months' => 12, 'miles' => 12000]
            ],
            'shocks_struts' => [
                'default' => ['months' => 24, 'miles' => 24000]
            ]
        ];
        
        $warranty = $warranties[$productType][$brand] ?? $warranties[$productType]['default'] ?? ['months' => 12, 'miles' => 12000];
        
        $expirationDate = date('Y-m-d', strtotime($purchaseDate . ' + ' . $warranty['months'] . ' months'));
        
        return [
            'warranty_months' => $warranty['months'],
            'warranty_miles' => $warranty['miles'],
            'purchase_date' => $purchaseDate,
            'expiration_date' => $expirationDate,
            'is_active' => strtotime($expirationDate) > time()
        ];
    }

    /**
     * Appointment scheduling helper
     */
    public static function getAvailableTimeSlots($date, $existingAppointments = [])
    {
        $dayOfWeek = date('N', strtotime($date));
        
        // Saturday and Sunday by appointment only
        if ($dayOfWeek >= 6) {
            return ['appointment_only' => true];
        }
        
        // Regular weekday hours: 8:00 AM - 5:00 PM
        $slots = [];
        for ($hour = 8; $hour < 17; $hour++) {
            $timeSlot = sprintf('%02d:00', $hour);
            
            // Check if slot is already booked
            $isBooked = in_array($timeSlot, $existingAppointments);
            
            $slots[] = [
                'time' => $timeSlot,
                'available' => !$isBooked
            ];
        }
        
        return $slots;
    }

    /**
     * Parts compatibility checker
     */
    public static function checkPartCompatibility($partNumber, $vehicleYear, $vehicleMake, $vehicleModel)
    {
        // This would typically query a database
        // For demonstration, we'll return a simple compatibility check
        
        return [
            'compatible' => true,
            'part_number' => $partNumber,
            'vehicle' => "{$vehicleYear} {$vehicleMake} {$vehicleModel}",
            'fitment_notes' => 'Direct fit, no modifications required',
            'alternative_parts' => []
        ];
    }

    /**
     * Tax calculator for different jurisdictions
     */
    public static function calculateTax($amount, $state = 'TN', $county = 'Shelby')
    {
        // Tennessee state tax: 7%
        // Shelby County tax: 2.25%
        // Total: 9.25%
        
        $taxRates = [
            'TN' => [
                'Shelby' => 0.0925,
                'default' => 0.07
            ]
        ];
        
        $taxRate = $taxRates[$state][$county] ?? $taxRates[$state]['default'] ?? 0.07;
        
        return [
            'tax_rate' => $taxRate,
            'tax_amount' => round($amount * $taxRate, 2),
            'total_with_tax' => round($amount * (1 + $taxRate), 2)
        ];
    }
}

/**
 * Inventory Management Helper
 */
class InventoryManager
{
    public static function checkStockLevel($itemId, $currentStock, $reorderPoint = 5)
    {
        return [
            'item_id' => $itemId,
            'current_stock' => $currentStock,
            'reorder_point' => $reorderPoint,
            'needs_reorder' => $currentStock <= $reorderPoint,
            'status' => $currentStock <= 0 ? 'out_of_stock' : 
                       ($currentStock <= $reorderPoint ? 'low_stock' : 'in_stock')
        ];
    }

    public static function calculateReorderQuantity($avgDailySales, $leadTimeDays, $safetyStock = 10)
    {
        $reorderQuantity = ($avgDailySales * $leadTimeDays) + $safetyStock;
        return round($reorderQuantity);
    }

    public static function trackPartMovement($partId, $quantity, $type = 'sale')
    {
        return [
            'part_id' => $partId,
            'quantity' => $quantity,
            'type' => $type, // sale, purchase, return, adjustment
            'timestamp' => date('Y-m-d H:i:s'),
            'value' => $quantity * ($type === 'sale' ? -1 : 1)
        ];
    }
}

/**
 * Customer Management Helper
 */
class CustomerManager
{
    public static function calculateCustomerLifetimeValue($totalSpent, $visitCount, $avgMonthsBetweenVisits)
    {
        $avgSpendPerVisit = $totalSpent / max($visitCount, 1);
        $estimatedYearlyVisits = 12 / max($avgMonthsBetweenVisits, 1);
        $estimatedLifetimeYears = 5; // Average customer lifetime
        
        $ltv = $avgSpendPerVisit * $estimatedYearlyVisits * $estimatedLifetimeYears;
        
        return [
            'avg_spend_per_visit' => round($avgSpendPerVisit, 2),
            'estimated_yearly_visits' => round($estimatedYearlyVisits, 2),
            'estimated_lifetime_value' => round($ltv, 2),
            'customer_tier' => $ltv > 5000 ? 'vip' : ($ltv > 2500 ? 'preferred' : 'regular')
        ];
    }

    public static function generateCustomerReminders($lastServiceDate, $lastServiceType, $vehicleMileage)
    {
        $reminders = [];
        $daysSinceService = (time() - strtotime($lastServiceDate)) / (60 * 60 * 24);
        
        // Oil change reminder (every 90 days or 5000 miles)
        if ($lastServiceType === 'oil_change' && $daysSinceService > 90) {
            $reminders[] = [
                'type' => 'oil_change',
                'priority' => 'high',
                'message' => 'Oil change recommended',
                'days_overdue' => round($daysSinceService - 90)
            ];
        }
        
        // General service reminder (every 180 days)
        if ($daysSinceService > 180) {
            $reminders[] = [
                'type' => 'general_service',
                'priority' => 'medium',
                'message' => 'Schedule a service appointment',
                'days_overdue' => round($daysSinceService - 180)
            ];
        }
        
        return $reminders;
    }
}

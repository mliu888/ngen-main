<?php

namespace App\Library;

class InventoryManager
{
    /**
     * Track part movement (purchases, sales, adjustments)
     */
    public static function trackPartMovement($itemId, $quantity, $movementType)
    {
        // Log to database or external system
        // For now, this is a placeholder that could be expanded to:
        // 1. Create movement records in a part_movements table
        // 2. Update inventory audit logs
        // 3. Trigger reorder alerts

        \Log::info("Part Movement Tracked", [
            'item_id' => $itemId,
            'quantity' => $quantity,
            'type' => $movementType,
            'timestamp' => now()
        ]);

        return true;
    }

    /**
     * Check stock level and return status
     */
    public static function checkStockLevel($itemId, $quantity, $reorderPoint)
    {
        if ($quantity <= 0) {
            return [
                'status' => 'out_of_stock',
                'message' => 'Out of stock - Reorder immediately',
                'class' => 'danger'
            ];
        } elseif ($quantity <= $reorderPoint) {
            return [
                'status' => 'low_stock',
                'message' => 'Low stock - Consider reordering',
                'class' => 'warning'
            ];
        } else {
            return [
                'status' => 'in_stock',
                'message' => 'In stock',
                'class' => 'success'
            ];
        }
    }

    /**
     * Calculate optimal reorder quantity
     */
    public static function calculateReorderQuantity($itemId, $averageDailySales, $leadTimeDays)
    {
        // Economic Order Quantity (EOQ) simplified
        $safetyStock = $averageDailySales * 7; // 1 week safety stock
        $reorderPoint = ($averageDailySales * $leadTimeDays) + $safetyStock;

        return round($reorderPoint);
    }
}

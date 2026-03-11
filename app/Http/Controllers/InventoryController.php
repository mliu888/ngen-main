<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Library\InventoryManager;
use App\Services\MechanicToolsService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::query();

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by stock status
        if ($request->has('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->lowStock();
            } elseif ($request->stock_status === 'out') {
                $query->outOfStock();
            }
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('item_number', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(30);

        // Get categories for filter
        $categories = InventoryItem::distinct('category')->pluck('category');

        // Calculate stats
        $stats = [
            'low_stock_count' => InventoryItem::lowStock()->count(),
            'out_of_stock_count' => InventoryItem::outOfStock()->count(),
            'total_value' => InventoryItem::sum(\DB::raw('quantity * cost_price'))
        ];

        return view('inventory.index', compact('items', 'categories', 'stats'));
    }

    public function create()
    {
        // Get existing categories
        $categories = InventoryItem::distinct('category')
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_number' => 'required|string|unique:inventory_items,item_number',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'brand' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:0',
            'reorder_point' => 'required|integer|min:0',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'location' => 'nullable|string|max:100',
            'supplier' => 'nullable|string|max:255',
            'supplier_part_number' => 'nullable|string|max:100'
        ]);

        $item = InventoryItem::create($validated);

        return redirect()->route('inventory.show', $item)
            ->with('success', 'Inventory item created successfully.');
    }

    public function show(InventoryItem $item)
    {
        $stockStatus = $item->checkStockLevel();

        return view('inventory.show', compact('item', 'stockStatus'));
    }

    public function edit(InventoryItem $item)
    {
        return view('inventory.edit', compact('item'));
    }

    public function update(Request $request, InventoryItem $item)
    {
        $validated = $request->validate([
            'item_number' => 'required|string|unique:inventory_items,item_number,' . $item->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'brand' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:0',
            'reorder_point' => 'required|integer|min:0',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'location' => 'nullable|string|max:100',
            'supplier' => 'nullable|string|max:255',
            'supplier_part_number' => 'nullable|string|max:100'
        ]);

        $item->update($validated);

        return redirect()->route('inventory.show', $item)
            ->with('success', 'Inventory item updated successfully.');
    }

    public function adjustStock(Request $request, InventoryItem $item)
    {
        $validated = $request->validate([
            'adjustment' => 'required|integer',
            'reason' => 'required|string|max:255'
        ]);

        $item->quantity += $validated['adjustment'];
        $item->save();

        // Log the adjustment
        InventoryManager::trackPartMovement(
            $item->id,
            abs($validated['adjustment']),
            $validated['adjustment'] > 0 ? 'purchase' : 'adjustment'
        );

        return redirect()->route('inventory.show', $item)
            ->with('success', 'Stock adjusted successfully.');
    }

    public function reorderReport()
    {
        $items = InventoryItem::lowStock()->get();

        return view('inventory.reorder-report', compact('items'));
    }

    public function findSuppliers(Request $request, MechanicToolsService $tools)
    {
        $lat = $request->get('lat', 35.1495); // Default Memphis, TN
        $lng = $request->get('lng', -90.0490);
        $query = $request->get('query');

        $result = $tools->findNearbyShops($lat, $lng, $query);

        return response()->json($result);
    }
}

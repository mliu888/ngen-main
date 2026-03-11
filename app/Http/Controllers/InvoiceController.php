<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, Customer, Vehicle, InventoryItem};
use App\Services\MechanicToolsService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['customer', 'vehicle']);

        // Filter by payment status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('payment_status', $request->status);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->where('invoice_date', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->where('invoice_date', '<=', $request->to_date);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        $invoices = $query->latest('invoice_date')->paginate(20);

        // Calculate totals
        $stats = [
            'total_unpaid' => Invoice::unpaid()->sum('total'),
            'total_overdue' => Invoice::overdue()->sum('total'),
            'total_paid_this_month' => Invoice::paid()
                ->whereMonth('paid_date', now()->month)
                ->sum('total')
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function create(Request $request)
    {
        $customerId = $request->get('customer_id');
        $vehicleId = $request->get('vehicle_id');

        $customer = $customerId ? Customer::find($customerId) : null;
        $vehicle = $vehicleId ? Vehicle::find($vehicleId) : null;
        $customers = Customer::orderBy('last_name')->orderBy('first_name')->get();
        $vehicles = Vehicle::with('customer')->orderBy('year', 'desc')->get();

        return view('invoices.create', compact('customer', 'vehicle', 'customers', 'vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'notes' => 'nullable|string'
        ]);

        // Validate that the vehicle belongs to the selected customer (if vehicle is provided)
        if (!empty($validated['vehicle_id'])) {
            $vehicle = Vehicle::find($validated['vehicle_id']);
            if ($vehicle->customer_id !== (int)$validated['customer_id']) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['vehicle_id' => 'The selected vehicle does not belong to the selected customer.']);
            }
        }

        $validated['invoice_number'] = Invoice::generateInvoiceNumber();
        $validated['subtotal'] = 0;
        $validated['tax'] = 0;
        $validated['total'] = 0;

        $invoice = Invoice::create($validated);

        return redirect()->route('invoices.edit', $invoice)
            ->with('success', 'Invoice created. Add items to complete.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'vehicle', 'items', 'services']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load(['customer', 'vehicle', 'items']);
        $inventoryItems = InventoryItem::where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('invoices.edit', compact('invoice', 'inventoryItems'));
    }

    public function addItem(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:part,tire,service,labor,other',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'inventory_item_id' => 'nullable|exists:inventory_items,id'
        ]);

        $validated['total'] = $validated['quantity'] * $validated['unit_price'];

        $invoice->items()->create($validated);
        $invoice->calculateTotals();

        return redirect()->route('invoices.edit', $invoice)
            ->with('success', 'Item added to invoice.');
    }

    public function markAsPaid(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0|max:' . $invoice->balance,
            'payment_method' => 'required|in:cash,check,credit_card,debit_card,other'
        ]);

        $invoice->markAsPaid($validated['amount'], $validated['payment_method']);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Payment recorded successfully.');
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['customer', 'vehicle', 'items']);

        return view('invoices.print', compact('invoice'));
    }

    public function getLaborEstimate(Request $request, MechanicToolsService $tools)
    {
        $vehicleId = $request->get('vehicle_id');
        $task = $request->get('task');

        $vehicle = Vehicle::findOrFail($vehicleId);

        $result = $tools->getLaborEstimate(
            $vehicle->year,
            $vehicle->make,
            $vehicle->model,
            $task
        );

        return response()->json($result);
    }
}

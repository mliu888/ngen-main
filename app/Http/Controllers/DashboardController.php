<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Vehicle, Invoice, Appointment, InventoryItem, ServiceRequest, PickupJob};
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's appointments
        $todaysAppointments = Appointment::today()
            ->with(['customer', 'vehicle'])
            ->orderBy('appointment_time')
            ->get();

        // Upcoming appointments (next 7 days)
        $upcomingAppointments = Appointment::where('appointment_date', '>', now())
            ->where('appointment_date', '<=', now()->addDays(7))
            ->where('status', 'scheduled')
            ->count();

        // Recent invoices
        $recentInvoices = Invoice::with(['customer', 'vehicle'])
            ->latest('invoice_date')
            ->limit(5)
            ->get();

        // Revenue statistics
        $revenueStats = [
            'today' => Invoice::whereDate('invoice_date', today())->sum('total'),
            'this_week' => Invoice::whereBetween('invoice_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->sum('total'),
            'this_month' => Invoice::whereMonth('invoice_date', now()->month)
                ->whereYear('invoice_date', now()->year)
                ->sum('total'),
            'this_year' => Invoice::whereYear('invoice_date', now()->year)->sum('total')
        ];

        // Outstanding payments
        $outstandingPayments = Invoice::unpaid()->sum('total');
        $overduePayments = Invoice::overdue()->sum('total');

        // Inventory alerts
        $lowStockItems = InventoryItem::lowStock()->count();
        $outOfStockItems = InventoryItem::outOfStock()->count();

        // Customer statistics
        $totalCustomers = Customer::count();
        $newCustomersThisMonth = Customer::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Vehicle statistics
        $totalVehicles = Vehicle::count();

        // Monthly revenue chart data (last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => Invoice::whereMonth('invoice_date', $date->month)
                    ->whereYear('invoice_date', $date->year)
                    ->sum('total')
            ];
        }

        // Popular services
        $popularServices = \DB::table('services')
            ->select('service_type', \DB::raw('count(*) as count'))
            ->groupBy('service_type')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        // Walk-in queue (self check-in customers waiting)
        $walkInQueue = ServiceRequest::where('status', 'queued')
            ->orderBy('checked_in_at', 'asc')
            ->get();

        // Active pickup jobs (grouped by status)
        $activePickups = PickupJob::with('assignedDriver')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderByRaw("FIELD(status,'in_shop','picked_up','en_route','dispatched','pending')")
            ->get();

        $pickupCounts = [
            'pending'    => PickupJob::where('status', 'pending')->count(),
            'dispatched' => PickupJob::where('status', 'dispatched')->count(),
            'en_route'   => PickupJob::where('status', 'en_route')->count(),
            'picked_up'  => PickupJob::where('status', 'picked_up')->count(),
            'in_shop'    => PickupJob::where('status', 'in_shop')->count(),
        ];

        return view('dashboard', compact(
            'todaysAppointments',
            'upcomingAppointments',
            'recentInvoices',
            'revenueStats',
            'outstandingPayments',
            'overduePayments',
            'lowStockItems',
            'outOfStockItems',
            'totalCustomers',
            'newCustomersThisMonth',
            'totalVehicles',
            'monthlyRevenue',
            'popularServices',
            'walkInQueue',
            'activePickups',
            'pickupCounts'
        ));
    }

    public function reports()
    {
        return view('dashboard.reports');
    }

    public function salesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $invoices = Invoice::whereBetween('invoice_date', [$startDate, $endDate])
            ->with(['customer', 'vehicle'])
            ->get();

        $stats = [
            'total_invoices' => $invoices->count(),
            'total_revenue' => $invoices->sum('total'),
            'total_tax' => $invoices->sum('tax'),
            'avg_invoice_amount' => $invoices->avg('total'),
            'total_paid' => $invoices->where('payment_status', 'paid')->sum('total'),
            'total_unpaid' => $invoices->where('payment_status', 'unpaid')->sum('total')
        ];

        return view('dashboard.sales-report', compact('invoices', 'stats', 'startDate', 'endDate'));
    }
}

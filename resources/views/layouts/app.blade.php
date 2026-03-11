<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ngen - Management Platform')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #FF4C1C;
            --secondary-color: #1A1A1A;
            --accent-color: #FFD700;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--secondary-color);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
        }

        .sidebar .brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .brand h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
        }

        .sidebar .brand small {
            color: #999;
            font-size: 0.75rem;
            display: block;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 76, 28, 0.1);
            border-left-color: var(--primary-color);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .top-bar {
            background: white;
            padding: 15px 30px;
            margin: -20px -20px 20px -20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-header {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .page-header h1 {
            margin: 0;
            color: var(--secondary-color);
            font-size: 1.75rem;
        }

        .page-header .breadcrumb {
            margin: 5px 0 0 0;
            background: none;
            padding: 0;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px 20px;
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #CC3D16;
            border-color: #CC3D16;
        }

        .badge {
            padding: 5px 10px;
            font-weight: 500;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-left: 4px solid var(--primary-color);
        }

        .stat-card h3 {
            font-size: 2rem;
            margin: 0;
            font-weight: 700;
            color: var(--secondary-color);
        }

        .stat-card p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 0.9rem;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--secondary-color);
            border-bottom: 2px solid #dee2e6;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-paid { background: #d4edda; color: #155724; }
        .status-unpaid { background: #f8d7da; color: #721c24; }
        .status-partial { background: #fff3cd; color: #856404; }
        .status-scheduled { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #e2e3e5; color: #383d41; }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(255, 76, 28, 0.25);
        }

        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <h4>NGEN</h4>
            <small>MANAGEMENT PLATFORM</small>
        </div>
        <nav class="nav flex-column mt-3">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="px-3 py-2 mt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                <small class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Workflow</small>
            </div>

            <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-1-circle"></i> Customers
            </a>
            <a href="{{ route('appointments.index') }}" class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                <i class="bi bi-2-circle"></i> Appointments
            </a>
            <a href="{{ route('vehicles.index') }}" class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
                <i class="bi bi-3-circle"></i> Vehicles
            </a>
            <a href="{{ route('work-orders.index') }}" class="nav-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}">
                <i class="bi bi-4-circle"></i> Work Orders
            </a>
            <a href="{{ route('invoices.index') }}" class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                <i class="bi bi-5-circle"></i> Invoices
            </a>

            <div class="px-3 py-2 mt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                <small class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Shop Operations</small>
            </div>

            <a href="{{ route('kds.index') }}" class="nav-link {{ request()->routeIs('kds.*') ? 'active' : '' }}">
                <i class="bi bi-tv"></i> Work Order Display
            </a>
            <a href="{{ route('pickup-jobs.index') }}" class="nav-link {{ request()->routeIs('pickup-jobs.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Pickup Jobs
                @php $pCount = \App\Models\PickupJob::whereIn('status',['in_shop','picked_up','en_route'])->count(); @endphp
                @if($pCount > 0)
                    <span class="badge bg-info ms-1" style="font-size:.65rem;">{{ $pCount }}</span>
                @endif
            </a>
            <a href="{{ url('/driver') }}" class="nav-link {{ request()->routeIs('driver.*') ? 'active' : '' }}">
                <i class="bi bi-phone"></i> Driver View
            </a>
            <a href="{{ route('timeclock.index') }}" class="nav-link {{ request()->routeIs('timeclock.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Time Clock
            </a>

            <div class="px-3 py-2 mt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                <small class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Management</small>
            </div>

            <a href="{{ route('technicians.index') }}" class="nav-link {{ request()->routeIs('technicians.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Technicians
            </a>
            <a href="{{ route('service-requests.index') }}" class="nav-link {{ request()->routeIs('service-requests.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Service Requests
                @php $qCount = \App\Models\ServiceRequest::where('status','queued')->count(); @endphp
                @if($qCount > 0)
                    <span class="badge ms-1" style="background:#FF4C1C;font-size:.65rem;">{{ $qCount }}</span>
                @endif
            </a>
            <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Inventory
            </a>
            <a href="{{ route('dashboard.reports') }}" class="nav-link {{ request()->routeIs('*.reports') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <a href="{{ route('settings.referrals.index') }}" class="nav-link {{ request()->routeIs('settings.referrals*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Referral Partners
                @php
                    $owedCommissions = \App\Models\ReferralCommission::whereIn('status',['pending','approved'])->count();
                    $pendingApprovals = \App\Models\PickupJob::where('approval_status','pending_approval')->count();
                @endphp
                @if($owedCommissions > 0)
                    <span class="badge ms-1" style="background:#fd7e14;font-size:.65rem;">{{ $owedCommissions }}</span>
                @endif
            </a>
            <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.index') || request()->routeIs('settings.update') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
                @if($pendingApprovals > 0)
                    <span class="badge ms-1" style="background:#dc3545;font-size:.65rem;">{{ $pendingApprovals }}</span>
                @endif
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-link d-md-none" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center">
                    <span class="me-3"><i class="bi bi-telephone"></i> 901-357-2348</span>
                    <span class="text-muted me-3">{{ now()->format('l, F j, Y') }}</span>
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Content -->
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery (for easier AJAX) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // CSRF token setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>

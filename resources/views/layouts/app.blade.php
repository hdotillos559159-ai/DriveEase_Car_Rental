
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Car Rental')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- SWEETALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #1a1a2e;
            --secondary: #16213e;
            --accent: #e94560;
            --light-bg: #f4f6f9;
        }

        body {
            background: var(--light-bg);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--primary);
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar .brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar .brand h4 {
            color: var(--accent);
            font-weight: 800;
            margin: 0;
        }

        .sidebar .brand small {
            color: rgba(255,255,255,.65);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,.78);
            padding: .8rem 1.5rem;
            display: flex;
            gap: .75rem;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: rgba(255,255,255,.08);
            border-left: 3px solid var(--accent);
            color: #fff;
        }

        .sidebar hr {
            border-color: rgba(255,255,255,.1);
            margin: 1rem 1.5rem;
        }

.main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* Mobile: avoid clipping the whole page (let the browser scroll normally) */
@media (max-width: 768px) {
            html, body {
                height: auto;
                overflow-x: hidden;
            }


            .page-wrapper {
                padding: 1rem;
                overflow-y: visible;
            }
        }

        .topbar {
            background: #fff;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(15, 23, 42, .08);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
        }

        .page-wrapper {
            padding: 1.75rem;
        }

        .card,
        .stat-card,
        .report-panel {
            background: #fff;
            border: 1px solid rgba(15, 23, 42, .08);
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .06);
        }

        .card.p-4,
        .report-panel {
            padding: 1.75rem;
        }

        .stat-card {
            padding: 1.75rem 1.5rem;
            min-height: 150px;
        }

        .stat-card h6 {
            color: #6b7280;
            font-size: .82rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: .85rem;
        }

        .stat-card h3 {
            font-size: 2.15rem;
            margin-bottom: 0;
        }

        .btn-accent {
            background: var(--accent);
            color: #fff;
            border: none;
            transition: background .25s ease, transform .25s ease;
        }

        .btn-accent:hover,
        .btn-accent:focus {
            background: #d32f56;
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-dark,
        .btn-success,
        .btn-primary,
        .btn-outline-primary,
        .btn-outline-secondary {
            border-radius: .85rem;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0 0.75rem;
            background: transparent;
        }

        .table thead th {
            border-bottom: none;
            color: #334155;
            font-weight: 700;
            background: transparent;
            padding-bottom: .85rem;
        }

        .table tbody tr {
            background: #fff;
        }

        .table tbody td {
            border: none;
            vertical-align: middle;
            padding: 1rem;
        }

        .form-control,
        .form-select {
            border-radius: .85rem;
            border: 1px solid rgba(15, 23, 42, .12);
            min-height: 48px;
        }

        .badge-role {
            background: var(--secondary);
            color: #fff;
            font-size: .8rem;
            padding: .45rem .75rem;
            border-radius: 999px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: unset;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

@auth

<div class="sidebar">
    <div class="brand">
        <h4><i class="bi bi-car-front-fill me-2"></i>DriveEase</h4>
        <small>Management System</small>
    </div>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('admin.cars.index') }}" class="nav-link">Cars</a>
        <a href="{{ route('admin.users.index') }}" class="nav-link">Users</a>
        <a href="{{ route('admin.rentals.index') }}" class="nav-link">Rentals</a>
        <a href="{{ route('admin.payments.index') }}" class="nav-link">Payments</a>
        <a href="{{ route('admin.bookings.index') }}" class="nav-link">Bookings</a>
        <a href="{{ route('admin.reports.index') }}" class="nav-link">Reports</a>

    @elseif(auth()->user()->role === 'staff')
        <a href="{{ route('staff.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('staff.profile.edit') }}" class="nav-link">Profile</a>
        <a href="{{ route('staff.bookings.index') }}" class="nav-link">Bookings</a>
        <a href="{{ route('staff.rentals.index') }}" class="nav-link">Rentals</a>
        <a href="{{ route('staff.payments.index') }}" class="nav-link">Payments</a>

    @elseif(auth()->user()->isCustomer())
        <a href="{{ route('customer.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('customer.bookings.index') }}" class="nav-link">My Bookings</a>
        <a href="{{ route('customer.payments.index') }}" class="nav-link">Payments</a>
    @endif

    <hr>

    <a href="#" class="nav-link text-danger" onclick="confirmLogout()">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<form method="POST" action="{{ route('logout') }}" id="logout-form" style="display:none;">
    @csrf
</form>

<div class="main-content">

    <div class="topbar">
        <h5>@yield('page-title', 'Dashboard')</h5>

        <div class="d-flex align-items-center gap-3">
            <span class="badge-role">{{ auth()->user()->role }}</span>

            @if(auth()->user()->isCustomer())
                @php
                    $customer = auth()->user()->customer;
                    $pendingPaymentCount = $customer
                        ? $customer->payments()->where('status', 'claimed_paid')->count()
                        : 0;

                    $pendingBookingCount = $customer
                        ? $customer->bookings()->where('status', 'pending')->count()
                        : 0;
                @endphp

                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary position-relative" style="border-radius: .85rem;" type="button" id="customerNotifications" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                        @if(($pendingPaymentCount + $pendingBookingCount) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $pendingPaymentCount + $pendingBookingCount }}</span>
                        @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="customerNotifications" style="min-width: 320px;">
                        <div class="fw-bold mb-2">Notifications</div>
                        <div class="text-muted small mb-3">Updates from staff about your bookings/payments.</div>

                        <div class="mb-2">
                            <div class="fw-semibold small text-muted mb-1">Confirmations</div>
                            @if($pendingBookingCount > 0)
                                <a class="dropdown-item" href="{{ route('customer.bookings.index') }}" onclick="markCustomerNotificationsRead()">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    {{ $pendingBookingCount }} booking(s) waiting confirmation
                                </a>
                            @else
                                <div class="dropdown-item-text text-muted">No booking confirmations.</div>
                            @endif
                        </div>

                        <div class="mb-2">
                            <div class="fw-semibold small text-muted mb-1">Payment Verifications</div>
                            @if($pendingPaymentCount > 0)
                                <a class="dropdown-item" href="{{ route('customer.payments.index') }}" onclick="markCustomerNotificationsRead()">
                                    <i class="bi bi-bell-fill text-warning me-2"></i>
                                    {{ $pendingPaymentCount }} payment(s) submitted for staff verification
                                </a>
                            @else
                                <div class="dropdown-item-text text-muted">No payment verifications.</div>
                            @endif
                        </div>

                        <hr class="my-2">
                        <a class="dropdown-item" href="{{ route('customer.bookings.index') }}" onclick="markCustomerNotificationsRead()">
                            View all bookings
                        </a>
                        <a class="dropdown-item" href="{{ route('customer.payments.index') }}" onclick="markCustomerNotificationsRead()">
                            View payment history
                        </a>
                    </ul>
                </div>
            @endif
        </div>

    </div>

    <div class="page-wrapper">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')

    </div>
</div>

@endauth

@guest
    @yield('content')
@endguest

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Confirm sign-out',
        text: 'Are you sure you want to sign out of DriveEase?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e94560',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sign out',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
}

function handleDelete(event, options = {}) {
    event.preventDefault();

    const form = event.target && event.target.closest ? event.target.closest('form') : null;

    const title = options.title || 'Confirm deletion';
    const confirmButtonText = options.confirmButtonText || 'Yes, Delete';
    const cancelButtonText = options.cancelButtonText || 'Cancel';
    const icon = options.icon || 'warning';
    const html = options.html || `This action cannot be undone.`;

    Swal.fire({
        icon,
        title,
        html,
        showCancelButton: true,
        confirmButtonColor: '#e94560',
        cancelButtonColor: '#6c757d',
        confirmButtonText,
        cancelButtonText
    }).then((result) => {
        if (result.isConfirmed) {
            if (form) form.submit();
        }
    });
}

function markCustomerNotificationsRead() {
    // No DB notifications in this project yet; we only update the UI badge instantly.
    const badge = document.querySelector('#customerNotifications .badge');
    if (badge) badge.remove();
}

function handleCarDelete(event) {
    event.preventDefault();


    const form = event.target && event.target.closest ? event.target.closest('form') : null;
    const carName = form ? form.getAttribute('data-car-name') : '';

    Swal.fire({
        icon: 'warning',
        title: 'Delete this car?',
        html: carName
            ? `You are about to delete <b>${carName}</b>. This action cannot be undone.`
            : 'This action cannot be undone.',
        showCancelButton: true,
        confirmButtonColor: '#e94560',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            if (form) form.submit();
        }
    });
}
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Rental</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #111827;
            --secondary: #1f2937;
            --accent: #e94560;
            --accent-dark: #c73652;
            --text-muted: #6b7280;
            --bg-light: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg-light);
        }

        .login-wrapper {
            min-height: 100vh;
        }

        .login-left {
            min-height: 100vh;
            background:
                linear-gradient(rgba(17, 24, 39, 0.88), rgba(31, 41, 55, 0.88)),
                url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat;
            color: #fff;
            display: flex;
            align-items: center;
            padding: 60px;
        }

        .login-left-content {
            max-width: 460px;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(255,255,255,0.12);
            font-size: 14px;
            margin-bottom: 24px;
            color: #fff;
        }

        .brand-badge svg,
        .brand-badge img {
            width: 30px;
            height: auto;
            display: block;
        }

        .login-left h1 {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 18px;
        }

        .login-left p {
            font-size: 17px;
            line-height: 1.8;
            color: rgba(255,255,255,0.78);
            margin-bottom: 28px;
        }

        .feature-list {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .feature-list li {
            margin-bottom: 14px;
            color: rgba(255,255,255,0.9);
            font-size: 15px;
        }

        .feature-list li::before {
            content: "•";
            color: var(--accent);
            font-weight: bold;
            display: inline-block;
            width: 20px;
        }

        .login-right {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: #f8fafc;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.08);
            border: 1px solid #eef2f7;
        }

        .login-card h2 {
            font-size: 30px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .login-card .subtitle {
            color: var(--text-muted);
            margin-bottom: 28px;
            font-size: 15px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            font-size: 15px;
            padding: 0 14px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(233, 69, 96, 0.12);
            border-color: var(--accent);
        }

        .btn-login {
            background: var(--accent);
            border: none;
            height: 50px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
        }

        .btn-login:hover {
            background: var(--accent-dark);
        }

        .bottom-links {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .bottom-links a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .bottom-links a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
            font-size: 14px;
        }

        @media (max-width: 991px) {
            .login-left {
                display: none;
            }

            .login-card {
                padding: 30px 24px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid login-wrapper">
    <div class="row g-0">

        <!-- LEFT PANEL -->
        <div class="col-lg-6 login-left">
            <div class="login-left-content">
                <div class="brand-badge">
                    DriveEase Car Rental
                </div>

                <h1>Manage rentals with confidence.</h1>

                <p>
                    Access your dashboard to handle car rentals, bookings, payments, and customer records in one organized platform.
                </p>

                <ul class="feature-list">
                    <li>Professional and secure access</li>
                    <li>Organized role-based dashboard</li>
                    <li>Fast rental and payment management</li>
                </ul>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="col-lg-6 login-right">
            <div class="login-card">
                <h2>Welcome back</h2>
                <div class="subtitle">Please sign in to continue to your account.</div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-login w-100">
                        Log In
                    </button>
                </form>

                <div class="bottom-links">
                    Don’t have an account?
                    <a href="{{ route('register') }}">Create account</a>
                </div>

                <div class="bottom-links mt-2">
                    <a href="{{ route('home') }}">Back to home</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
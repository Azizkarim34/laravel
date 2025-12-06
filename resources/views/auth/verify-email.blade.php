<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Email - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f7f7f8;font-family:system-ui, -apple-system, 'Segoe UI', Roboto, Arial">
    <div class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card" style="width:100%;max-width:640px;">
            <div class="card-body">
                <h5 class="card-title">Verify your email</h5>
                <p class="text-muted">Thanks for signing up! Please verify your email by clicking the link we sent. If you didn't receive it, request another.</p>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success">A new verification link has been sent to your email address.</div>
                @endif

                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button class="btn btn-primary">Resend Verification Email</button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

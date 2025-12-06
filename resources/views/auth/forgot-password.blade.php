<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f7f7f8;font-family:system-ui, -apple-system, 'Segoe UI', Roboto, Arial">
    <div class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card" style="width:100%;max-width:480px;">
            <div class="card-body">
                <h5 class="card-title">Reset password</h5>
                <p class="text-muted">Enter your email and we'll send a password reset link.</p>

                @if(session('status'))
                    <div class="alert alert-info">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" required class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary">Email Password Reset Link</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

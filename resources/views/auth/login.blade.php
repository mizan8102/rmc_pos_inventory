@extends('layouts.app')

@section('content')
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RMC — Sign In</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0; min-height: 100vh;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      display: flex;
    }

    /* Left panel */
    .login-left {
      flex: 0 0 480px; max-width: 480px;
      display: flex; flex-direction: column;
      justify-content: center; padding: 48px 56px;
      background: #fff; position: relative; z-index: 1;
      box-shadow: 4px 0 40px rgba(0,0,0,.06);
    }

    /* Right panel */
    .login-right {
      flex: 1;
      background: linear-gradient(135deg, #1a2332 0%, #243044 50%, #1e3a5f 100%);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      position: relative; overflow: hidden;
    }
    .login-right::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .hero-icon {
      width: 100px; height: 100px; border-radius: 24px;
      background: rgba(255,255,255,.1); backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,.15);
      display: flex; align-items: center; justify-content: center;
      font-size: 2.5rem; color: #fff; margin-bottom: 28px;
    }
    .hero-title { color: #fff; font-size: 1.75rem; font-weight: 800; text-align: center; }
    .hero-sub { color: rgba(255,255,255,.5); font-size: .9rem; text-align: center; margin-top: 10px; max-width: 280px; line-height: 1.6; }

    .stat-pill {
      display: flex; align-items: center; gap: 10px;
      background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
      border-radius: 12px; padding: 12px 20px;
      color: rgba(255,255,255,.85); font-size: .82rem; font-weight: 500;
      margin-top: 12px; backdrop-filter: blur(4px);
    }
    .stat-pill i { color: #60a5fa; font-size: 1rem; }

    /* Form */
    .login-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 36px; }
    .login-logo img { width: 44px; height: 44px; border-radius: 10px; }
    .login-logo .brand { font-size: 1.1rem; font-weight: 800; color: #1e2a3b; }
    .login-logo .brand-sub { font-size: .72rem; color: #9ca3af; font-weight: 400; }

    h1.signin-title { font-size: 1.6rem; font-weight: 800; color: #1e2a3b; margin: 0 0 6px; }
    .signin-subtitle { color: #6b7280; font-size: .875rem; margin-bottom: 32px; }

    .form-floating label { color: #9ca3af; font-size: .875rem; }
    .form-floating .form-control {
      border-radius: 10px; border-color: #e5e7eb; font-size: .875rem;
      height: 52px; padding-top: 20px;
    }
    .form-floating .form-control:focus {
      border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
      color: #3b82f6; font-size: .72rem;
    }

    .input-icon-wrap { position: relative; }
    .input-icon-wrap .form-control { padding-left: 42px; }
    .input-icon-wrap .input-icon {
      position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
      color: #9ca3af; font-size: .9rem;
    }

    .btn-signin {
      height: 50px; border-radius: 10px; font-size: .945rem; font-weight: 600;
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      border: none; color: #fff; letter-spacing: .2px;
      transition: all .2s; width: 100%;
    }
    .btn-signin:hover { background: linear-gradient(135deg, #2563eb, #1d4ed8); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(59,130,246,.4); }

    .remember-row { display: flex; align-items: center; gap: 8px; margin: 16px 0; }
    .form-check-input { border-radius: 5px; border-color: #d1d5db; }
    .form-check-input:checked { background-color: #3b82f6; border-color: #3b82f6; }
    .form-check-label { font-size: .845rem; color: #6b7280; cursor: pointer; }

    .login-footer { text-align: center; font-size: .78rem; color: #9ca3af; margin-top: 32px; }

    @media (max-width: 767.98px) {
      body { flex-direction: column; }
      .login-left { flex: none; max-width: 100%; padding: 40px 28px; box-shadow: none; }
      .login-right { display: none; }
    }
  </style>
</head>
<body>

  <!-- Left: Login form -->
  <div class="login-left">
    <div class="login-logo">
      <img src="{{ asset('assets/img/logo2.png') }}" alt="RMC">
      <div>
        <div class="brand">RMC Inventory</div>
        <div class="brand-sub">Management System</div>
      </div>
    </div>

    <h1 class="signin-title">Welcome back</h1>
    <p class="signin-subtitle">Sign in to your account to continue</p>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-500" style="font-size:.845rem;color:#374151">Email Address</label>
        <div class="input-icon-wrap">
          <i class="input-icon fa-solid fa-envelope"></i>
          <input type="email" name="email" value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            style="padding-left:42px;border-radius:10px;height:48px;font-size:.875rem"
            placeholder="you@example.com" required autofocus autocomplete="email">
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-500" style="font-size:.845rem;color:#374151">Password</label>
        <div class="input-icon-wrap">
          <i class="input-icon fa-solid fa-lock"></i>
          <input type="password" name="password" id="passwordInput"
            class="form-control @error('password') is-invalid @enderror"
            style="padding-left:42px;padding-right:42px;border-radius:10px;height:48px;font-size:.875rem"
            placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" onclick="togglePwd()" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#9ca3af;cursor:pointer;padding:0;font-size:.85rem">
            <i class="fa-solid fa-eye" id="pwdEyeIcon"></i>
          </button>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="remember-row">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label" for="remember">Keep me signed in</label>
      </div>

      <button type="submit" class="btn-signin">
        <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
      </button>
    </form>

    <div class="login-footer">
      &copy; {{ date('Y') }} RMC Chemical Co. Ltd &mdash; All rights reserved.
    </div>
  </div>

  <!-- Right: Hero panel -->
  <div class="login-right">
    <div class="hero-icon">
      <i class="fa-solid fa-chart-line"></i>
    </div>
    <div class="hero-title">RMC Inventory</div>
    <p class="hero-sub">Manage your inventory, sales, purchases, and finances all in one place.</p>

    <div style="margin-top:32px;display:flex;flex-direction:column;gap:10px;width:300px">
      <div class="stat-pill"><i class="fa-solid fa-cart-shopping"></i> Sales & Purchase Management</div>
      <div class="stat-pill"><i class="fa-solid fa-boxes-stacked"></i> Real-time Stock Tracking</div>
      <div class="stat-pill"><i class="fa-solid fa-chart-pie"></i> Financial Reports & Analytics</div>
      <div class="stat-pill"><i class="fa-solid fa-users"></i> Customer & Supplier Control</div>
    </div>
  </div>

</body>
</html>
<script>
function togglePwd() {
  var inp = document.getElementById('passwordInput');
  var icon = document.getElementById('pwdEyeIcon');
  if (inp.type === 'password') {
    inp.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    inp.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  }
}
</script>
@endsection

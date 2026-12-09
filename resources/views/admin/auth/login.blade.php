<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>QR Food Menu | Restaurant Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/admin-login.css" rel="stylesheet">
</head>
<body>
  <main class="login-shell">
    <section class="visual-panel" aria-label="QR Food Menu administration">
      <div class="visual-content">
        <div class="brand"><i class="bi bi-shop"></i><span>QR Food Menu</span></div>
        <h1>Run your restaurant from one simple workspace.</h1>
        <p>Manage your digital menu, incoming orders, payments, tables, and team in one place.</p>
        <div class="feature-list">
          <span class="feature"><i class="bi bi-qr-code"></i>QR menus</span>
          <span class="feature"><i class="bi bi-receipt"></i>Order management</span>
          <span class="feature"><i class="bi bi-shield-check"></i>Secure access</span>
        </div>
      </div>
      <div class="visual-footer">© <span id="year"></span> QR Food Menu</div>
    </section>

    <section class="form-panel">
      <div class="login-card">
        <div class="mobile-brand"><i class="bi bi-shop me-2"></i>QR Food Menu</div>
        <div class="eyebrow">Admin portal</div>
        <h2>Welcome back!</h2>
        <p class="intro">Please sign in to continue to your dashboard.</p>

        <div class="alert alert-danger d-none" id="errorAlert" role="alert"></div>
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>
    </div>
@endif
        <form id="loginForm" novalidate action="{{ route('admin.login') }}" method="POST">
            @csrf
          <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input class="form-control"  name="email" value="{{ old('email') }}" id="email" type="email" placeholder="owner@example.com" autocomplete="username" required>
            </div>
              @error('email')
    <small class="text-danger">{{ $message }}</small>
@enderror
            <div class="invalid-feedback">Please enter a valid email address.</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input class="form-control"  name="password" id="password" type="password" placeholder="Enter your password" autocomplete="current-password" minlength="6" required>
              <button class="btn" type="button" id="togglePassword" aria-label="Show password"><i class="bi bi-eye" id="eyeIcon"></i></button>
            </div>
             @error('password')
    <small class="text-danger">{{ $message }}</small>
@enderror
            <div class="invalid-feedback">Password must contain at least 6 characters.</div>
          </div>
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <span class="forgot">Need help? Contact your restaurant administrator.</span>
          </div>
          <button class="btn btn-login" type="submit" id="loginButton">Sign In <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <div class="security-note"><i class="bi bi-shield-lock"></i>Your account is protected with secure sign-in.</div>
      </div>
    </section>
  </main>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const form = document.getElementById('loginForm');
    const errorAlert = document.getElementById('errorAlert');
    const button = document.getElementById('loginButton');

    toggle.addEventListener('click', () => {
      const show = password.type === 'password';
      password.type = show ? 'text' : 'password';
      document.getElementById('eyeIcon').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
      toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });

form.addEventListener('submit', function (event) {

    errorAlert?.classList.add('d-none');

    form.classList.add('was-validated');

    if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();

        if (errorAlert) {
            errorAlert.textContent = 'Please enter a valid email and password.';
            errorAlert.classList.remove('d-none');
        }

        return;
    }

    button.disabled = true;
    button.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Signing in...
    `;
});

  </script>
</body>
</html>

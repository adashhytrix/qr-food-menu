<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GetStats | Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/admin-login.css" rel="stylesheet">
</head>
<body>
  <main class="login-shell">
    <section class="visual-panel" aria-label="GetStats introduction">
      <div class="visual-content">
        <div class="brand"><i class="bi bi-funnel"></i><span><span class="get">Get</span>Stats</span></div>
        <h1>Manage your business with confidence.</h1>
        <p>One simple workspace to monitor performance, manage clients and keep your business data organized.</p>
        <div class="feature-list">
          <span class="feature"><i class="bi bi-graph-up-arrow"></i>Live insights</span>
          <span class="feature"><i class="bi bi-people"></i>Client management</span>
          <span class="feature"><i class="bi bi-shield-check"></i>Secure access</span>
        </div>
      </div>
      <div class="visual-footer">© <span id="year"></span> GetStats. All rights reserved.</div>
    </section>

    <section class="form-panel">
      <div class="login-card">
        <div class="mobile-brand"><i class="bi bi-funnel me-2"></i><span class="get">Get</span>Stats</div>
        <div class="eyebrow">Admin portal</div>
        <h2>Welcome back!</h2>
        <p class="intro">Please sign in to continue to your dashboard.</p>

        <div class="alert alert-danger d-none" id="errorAlert" role="alert"></div>
        <div class="alert alert-success d-none" id="successAlert" role="status"></div>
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
              <input class="form-control"  name="email" value="{{ old('email') }}" id="email" type="email" placeholder="admin@example.com" autocomplete="username" required>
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
              <input class="form-check-input" type="checkbox" id="remember">
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <a href="#" class="forgot" id="forgotLink">Forgot password?</a>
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
    const successAlert = document.getElementById('successAlert');
    const button = document.getElementById('loginButton');

    toggle.addEventListener('click', () => {
      const show = password.type === 'password';
      password.type = show ? 'text' : 'password';
      document.getElementById('eyeIcon').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
      toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });

   const form = document.getElementById('loginForm');
const button = document.getElementById('loginButton');
const errorAlert = document.getElementById('errorAlert');
const successAlert = document.getElementById('successAlert');

form.addEventListener('submit', function (event) {

    errorAlert?.classList.add('d-none');
    successAlert?.classList.add('d-none');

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

    // Laravel ko form submit hone dein
    button.disabled = true;
    button.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Signing in...
    `;
});

    document.getElementById('forgotLink').addEventListener('click', (event) => {
      event.preventDefault();
      errorAlert.textContent = 'Please contact your system administrator to reset your password.';
      errorAlert.classList.remove('d-none');
      successAlert.classList.add('d-none');
    });
  </script>
</body>
</html>

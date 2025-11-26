<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login – Student Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/assets/css/styles.css" rel="stylesheet" />
  <script defer src="/assets/js/app.js"></script>
  <script>
    async function handleLogin(e){
      e.preventDefault();
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      try {
        const res = await api('/api/login.php', { method: 'POST', body: JSON.stringify({ email, password }) });
        window.location.href = '/pages/dashboard.php';
      } catch (err) {
        toast(err.message);
      }
    }
  </script>
  <style> .card{max-width:420px;margin:auto;} </style>
  </head>
<body>
  <nav class="navbar fixed-top navbar-dark bg-dark"><div class="container"><span class="navbar-brand">Student Management</span></div></nav>
  <main class="container">
    <div class="card mt-5 p-4">
      <h4 class="mb-3">Sign in</h4>
      <form onsubmit="handleLogin(event)">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input id="email" type="email" class="form-control" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input id="password" type="password" class="form-control" required />
        </div>
        <button class="btn btn-primary w-100" type="submit">Login</button>
        <p class="mt-3 text-muted">Use the seeded admin or create students later.</p>
      </form>
    </div>
  </main>
</body>
</html>


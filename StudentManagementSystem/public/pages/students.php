<?php require_once __DIR__ . '/../../config/config.php'; if (empty($_SESSION['user'])) { header('Location: /pages/login.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Students – Student Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/assets/css/styles.css" rel="stylesheet" />
  <script defer src="/assets/js/app.js"></script>
  <script>
    async function loadStudents(){
      const rows = await api('/api/students.php');
      const tbody = document.getElementById('tbody');
      tbody.innerHTML = rows.map(r => `<tr><td>${r.id}</td><td>${r.name}</td><td>${r.email}</td><td>${r.roll_number}</td><td>${r.phone||''}</td></tr>`).join('');
    }
    async function addStudent(e){
      e.preventDefault();
      const payload = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        roll_number: document.getElementById('roll').value,
        dob: document.getElementById('dob').value,
        address: document.getElementById('address').value,
        phone: document.getElementById('phone').value,
      };
      try {
        await api('/api/students.php', { method: 'POST', body: JSON.stringify(payload) });
        toast('Student added');
        e.target.reset();
        loadStudents();
      } catch(err){ toast(err.message); }
    }
    document.addEventListener('DOMContentLoaded', loadStudents);
  </script>
</head>
<body>
  <nav class="navbar fixed-top navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="/">Student Management</a></div></nav>
  <main class="container">
    <h3 class="mb-3">Students</h3>
    <div class="card p-3 mb-3">
      <form onsubmit="addStudent(event)">
        <div class="row g-2">
          <div class="col-md-4"><input id="name" class="form-control" placeholder="Full Name" required></div>
          <div class="col-md-4"><input id="email" type="email" class="form-control" placeholder="Email" required></div>
          <div class="col-md-4"><input id="password" type="password" class="form-control" placeholder="Temp Password" required></div>
          <div class="col-md-3"><input id="roll" class="form-control" placeholder="Roll Number" required></div>
          <div class="col-md-3"><input id="dob" type="date" class="form-control" placeholder="DOB"></div>
          <div class="col-md-3"><input id="phone" class="form-control" placeholder="Phone"></div>
          <div class="col-md-3"><input id="address" class="form-control" placeholder="Address"></div>
        </div>
        <div class="mt-3"><button class="btn btn-primary" type="submit">Add Student</button></div>
      </form>
    </div>
    <div class="card p-3">
      <table class="table table-striped"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Roll #</th><th>Phone</th></tr></thead><tbody id="tbody"></tbody></table>
    </div>
  </main>
</body>
</html>


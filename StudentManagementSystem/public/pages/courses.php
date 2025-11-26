<?php require_once __DIR__ . '/../../config/config.php'; if (empty($_SESSION['user'])) { header('Location: /pages/login.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Courses – Student Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/assets/css/styles.css" rel="stylesheet" />
  <script defer src="/assets/js/app.js"></script>
  <script>
    async function loadCourses(){
      const rows = await api('/api/courses.php');
      const tbody = document.getElementById('tbody');
      tbody.innerHTML = rows.map(r => `<tr><td>${r.id}</td><td>${r.code}</td><td>${r.name}</td><td>${r.credits}</td></tr>`).join('');
    }
    async function addCourse(e){
      e.preventDefault();
      const payload = {
        code: document.getElementById('code').value,
        name: document.getElementById('name').value,
        description: document.getElementById('description').value,
        credits: parseInt(document.getElementById('credits').value || '3', 10),
      };
      try {
        await api('/api/courses.php', { method: 'POST', body: JSON.stringify(payload) });
        toast('Course added');
        e.target.reset();
        loadCourses();
      } catch(err){ toast(err.message); }
    }
    document.addEventListener('DOMContentLoaded', loadCourses);
  </script>
</head>
<body>
  <nav class="navbar fixed-top navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="/">Student Management</a></div></nav>
  <main class="container">
    <h3 class="mb-3">Courses</h3>
    <div class="card p-3 mb-3">
      <form onsubmit="addCourse(event)">
        <div class="row g-2">
          <div class="col-md-3"><input id="code" class="form-control" placeholder="Code" required></div>
          <div class="col-md-5"><input id="name" class="form-control" placeholder="Name" required></div>
          <div class="col-md-2"><input id="credits" type="number" min="1" max="10" class="form-control" placeholder="Credits" value="3"></div>
          <div class="col-md-12"><input id="description" class="form-control" placeholder="Description"></div>
        </div>
        <div class="mt-3"><button class="btn btn-primary" type="submit">Add Course</button></div>
      </form>
    </div>
    <div class="card p-3">
      <table class="table table-striped"><thead><tr><th>ID</th><th>Code</th><th>Name</th><th>Credits</th></tr></thead><tbody id="tbody"></tbody></table>
    </div>
  </main>
</body>
</html>


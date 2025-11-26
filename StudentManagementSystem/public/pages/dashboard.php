<?php require_once __DIR__ . '/../../config/config.php'; if (empty($_SESSION['user'])) { header('Location: /pages/login.php'); exit; } $me = $_SESSION['user']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard – Student Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="/assets/css/styles.css" rel="stylesheet" />
  <script defer src="/assets/js/app.js"></script>
  <script>
    async function loadCounts(){
      try{
        const students = await api('/api/students.php');
        const courses = await api('/api/courses.php');
        document.getElementById('count-students').textContent = students.length;
        document.getElementById('count-courses').textContent = courses.length;
      }catch(err){ console.error(err); }
    }
    document.addEventListener('DOMContentLoaded', loadCounts);
  </script>
</head>
<body>
  <nav class="navbar fixed-top navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="/">Student Management</a>
      <div class="text-white">Logged in as: <?php echo htmlspecialchars($me['name']); ?> (<?php echo htmlspecialchars($me['role']); ?>)</div>
    </div>
  </nav>
  <main class="container">
    <h3 class="mb-4">Dashboard</h3>
    <div class="row g-3">
      <div class="col-md-6">
        <div class="card p-3"><h5>Students</h5><p class="display-6" id="count-students">0</p><a href="/pages/students.php" class="btn btn-outline-primary">Manage Students</a></div>
      </div>
      <div class="col-md-6">
        <div class="card p-3"><h5>Courses</h5><p class="display-6" id="count-courses">0</p><a href="/pages/courses.php" class="btn btn-outline-primary">Manage Courses</a></div>
      </div>
    </div>
    <div class="mt-4">
      <a href="/api/logout.php" class="btn btn-danger">Logout</a>
    </div>
  </main>
</body>
</html>


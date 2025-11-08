<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4 col-md-6 mx-auto">
      <h3 class="text-center mb-4">User Login</h3>
      <form id="loginForm" method="POST" action="{{ url('/api/login') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <div id="responseMessage" class="mt-3 text-center"></div>
    </div>
  </div>

</body>
</html>

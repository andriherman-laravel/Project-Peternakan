<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Farm App</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #198754, #20c997);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* CARD */
.login-card {
  width: 100%;
  max-width: 400px;
  border-radius: 15px;
  padding: 30px;
  background: white;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* INPUT */
.form-control {
  border-radius: 10px;
  padding: 10px;
}

/* BUTTON */
.btn-success {
  border-radius: 10px;
  padding: 10px;
}

/* ICON */
.input-group-text {
  border-radius: 10px 0 0 10px;
}
</style>

</head>

<body>

<div class="login-card">

<h3 class="text-center fw-bold text-success mb-4">
🐔 Farm App
</h3>

<form method="POST" action="proses_login.php">

<!-- USERNAME -->
<div class="mb-3">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input name="username" class="form-control" placeholder="Username" required>
</div>
</div>

<!-- PASSWORD -->
<div class="mb-3">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-lock"></i></span>
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>
</div>

<!-- BUTTON -->
<button class="btn btn-success w-100">
<i class="bi bi-box-arrow-in-right"></i> Login
</button>

</form>

<!-- REGISTER -->
<p class="text-center mt-3">
Belum punya akun? 
<a href="register.php" class="text-success fw-bold">Daftar</a>
</p>

</div>

</body>
</html>
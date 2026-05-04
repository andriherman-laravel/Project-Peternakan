<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Farm App</title>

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
.register-card {
  width: 100%;
  max-width: 420px;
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

/* ANIMATION */
.register-card {
  animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>

</head>

<body>

<div class="register-card">

<h3 class="text-center fw-bold text-success mb-4">
🐔 Farm App
</h3>

<form method="POST" action="proses_register.php">

<!-- NAMA -->
<div class="mb-3">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input name="nama" class="form-control" placeholder="Nama Lengkap" required>
</div>
</div>

<!-- USERNAME -->
<div class="mb-3">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person-badge"></i></span>
<input name="username" class="form-control" placeholder="Username" required>
</div>
</div>

<!-- PASSWORD -->
<div class="mb-2">
<div class="input-group">
<span class="input-group-text"><i class="bi bi-lock"></i></span>
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>
</div>

<!-- SHOW PASSWORD -->
<div class="form-check mb-3">
<input type="checkbox" onclick="showPass()"> Tampilkan Password
</div>

<!-- BUTTON -->
<button class="btn btn-success w-100">
<i class="bi bi-person-plus"></i> Daftar
</button>

</form>

<!-- LOGIN LINK -->
<p class="text-center mt-3">
Sudah punya akun? 
<a href="login.php" class="text-success fw-bold">Login</a>
</p>

</div>

<script>
function showPass(){
  let x = document.querySelector('input[name="password"]');
  x.type = x.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
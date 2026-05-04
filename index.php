<?php
session_start();

// ================= AI FUNCTION =================
function analisaKandang($ayam, $produksi, $pakan, $mati){

    if($ayam == 0) return null;

    $produktivitas = ($produksi / $ayam) * 100;
    $mortalitas = ($mati / $ayam) * 100;
    $efisiensi = $produksi > 0 ? ($pakan / $produksi) : 0;

    $status = "SEHAT";
    $catatan = [];

    if($produktivitas < 75){
        $status = "BERMASALAH";
        $catatan[] = "Produksi rendah";
    }

    if($mortalitas > 5){
        $status = "BAHAYA";
        $catatan[] = "Kematian tinggi";
    }

    if($efisiensi > 0.2){
        $status = "BERMASALAH";
        $catatan[] = "Pakan boros";
    }

    return [
        "status" => $status,
        "produktivitas" => round($produktivitas,2),
        "mortalitas" => round($mortalitas,2),
        "efisiensi" => round($efisiensi,2),
        "catatan" => implode(", ", $catatan)
    ];
}

// ================= SIMULASI DATA =================
$ai = analisaKandang(1000, 650, 200, 80);

// ================= FORM CEK =================
$hasil = null;
$warna = "success";

if(isset($_POST['cek'])){
    $hasil = analisaKandang(
        $_POST['ayam'],
        $_POST['produksi'],
        $_POST['pakan'],
        $_POST['mati']
    );

    if($hasil){
        if($hasil['status'] == "BERMASALAH") $warna = "warning";
        if($hasil['status'] == "BAHAYA") $warna = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Farm Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>
body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
.hero {
  height: 100vh;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #198754, #20c997);
  color: white;
}
.section { padding: 80px 0; }
.feature-card { border-radius: 15px; transition: 0.3s; }
.feature-card:hover { transform: translateY(-10px); }
.fade-up { opacity:0; transform:translateY(40px); transition:0.8s; }
.fade-up.show { opacity:1; transform:translateY(0); }
footer { background:#198754; color:white; }
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
<div class="container">
<a class="navbar-brand fw-bold text-success">🐔 Farm App</a>
<div class="ms-auto">
<a href="#cek" class="btn btn-success">Cek Kandang</a>
</div>
</div>
</nav>
<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
<div class="container">
<a class="navbar-brand fw-bold text-success">🐔 Farm App</a>

<div class="ms-auto">
<a href="#cek" class="btn btn-success me-2">Cek Kandang</a>

<!-- TAMBAHKAN INI -->
<a href="auth/login.php" class="btn btn-outline-success">Login</a>
</div>

</div>
</nav>
<!-- HERO -->
<section class="hero text-center">
<div class="container">
<h1 class="fade-up">Pantau Profit dan Produksi Kandang Setiap Hari</h1>
<p class="mt-3 fade-up">Aplikasi untuk kelola telur, pakan, dan moralitas dalam satu dashboard sederhana</p>
<a href="#cek" class="btn btn-light mt-4 fade-up">Coba AI Sekarang</a>
</div>
</section>

<!-- FITUR -->
<section class="section bg-light text-center">
<div class="container">
<h2 class="fw-bold mb-5">Fitur Utama</h2>

<div class="row g-4">
<div class="col-md-4">
<div class="card p-4 shadow-sm feature-card">
<h5>Profit Harian Otomatis</h5>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 shadow-sm feature-card">
<h5>Deteksi Masalah Cepat</h5>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 shadow-sm feature-card">
<h5>Efisiensi Pakan</h5>
</div>
</div>
</div>

</div>
</section>

<!-- CEK KANDANG -->
<section id="cek" class="section">
<div class="container">

<h2 class="text-center mb-5">🔍 Cek AI Kandang</h2>

<div class="row">

<!-- FORM -->
<div class="col-md-6">
<div class="card p-4 shadow">

<form method="POST">
<input type="number" name="ayam" class="form-control mb-3" placeholder="Jumlah Ayam" required>
<input type="number" name="produksi" class="form-control mb-3" placeholder="Produksi Telur" required>
<input type="number" name="pakan" class="form-control mb-3" placeholder="Pakan (kg)" required>
<input type="number" name="mati" class="form-control mb-3" placeholder="Kematian" required>

<button name="cek" class="btn btn-success w-100">Analisa Sekarang</button>
</form>

</div>
</div>

<!-- HASIL -->
<div class="col-md-6">
<?php if($hasil): ?>
<div class="card p-4 shadow border-<?php echo $warna; ?>">

<h4 class="text-<?php echo $warna; ?>">
Status: <?php echo $hasil['status']; ?>
</h4>

<hr>

<p>Produktivitas: <?php echo $hasil['produktivitas']; ?>%</p>
<p>Mortalitas: <?php echo $hasil['mortalitas']; ?>%</p>
<p>Efisiensi: <?php echo $hasil['efisiensi']; ?></p>

<p class="text-muted mt-3"><?php echo $hasil['catatan']; ?></p>

</div>
<?php endif; ?>
</div>

</div>
</div>
</section>

<!-- FOOTER -->
<footer class="text-center py-4">
<p>© 2026 Farm App</p>
</footer>

<script>
const elements = document.querySelectorAll('.fade-up');
function showOnScroll(){
  elements.forEach(el => {
    if(el.getBoundingClientRect().top < window.innerHeight - 50){
      el.classList.add('show');
    }
  });
}
window.addEventListener('scroll', showOnScroll);
window.onload = showOnScroll;
</script>

</body>
</html>
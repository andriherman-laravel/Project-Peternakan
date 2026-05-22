<?php
// SMART FARM SAAS PREMIUM LANDING
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Smart Farm AI SaaS</title>

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<style>
:root{
    --bg:#f6f7fb;
    --card:#ffffff;
    --text:#222;
    --primary:#1abc9c;
}

/* DARK MODE */
body.dark{
    --bg:#0f172a;
    --card:#1e293b;
    --text:#f1f5f9;
}

body{
    margin:0;
    font-family:Segoe UI;
    background:var(--bg);
    color:var(--text);
    transition:0.3s;
}

/* NAV */
.nav{
    display:flex;
    justify-content:space-between;
    padding:20px 60px;
    background:var(--card);
    position:sticky;
    top:0;
}

.nav h2{
    color:var(--primary);
}

.nav a{
    margin-left:15px;
    text-decoration:none;
    color:var(--text);
}

.btn{
    background:var(--primary);
    color:white;
    padding:10px 15px;
    border-radius:8px;
}

/* HERO */
.hero{
    text-align:center;
    padding:100px 20px;
}

.hero h1{
    font-size:48px;
}

.hero p{
    opacity:0.8;
    margin-top:10px;
}

.hero .cta{
    margin-top:20px;
    display:inline-block;
    background:var(--primary);
    color:white;
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    padding:50px;
}

.card{
    background:var(--card);
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

/* AI */
.ai{
    margin:30px;
    background:var(--card);
    padding:30px;
    border-radius:15px;
}

input{
    padding:10px;
    margin:5px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    padding:10px 15px;
    background:var(--primary);
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.result{
    margin-top:15px;
    padding:15px;
    border-left:4px solid var(--primary);
}

/* TOGGLE */
.toggle{
    cursor:pointer;
    padding:8px 12px;
    border-radius:8px;
    background:#eee;
}
</style>
</head>

<body>

<!-- NAV -->
<div class="nav">
    <h2>SmartFarm AI</h2>
    <div>
        <a href="#fitur">Fitur</a>
        <a href="#ai">AI</a>
        <a href="auth/login.php" class="btn">Login</a>
        <span class="toggle" onclick="toggleDark()">🌙</span>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1 id="title">Smart Farm AI System</h1>
    <p>Monitoring & analisis peternakan otomatis dengan AI modern</p>
    <a href="auth/login.php" class="cta">Mulai Sekarang</a>
</div>

<!-- FEATURES -->
<div class="grid" id="fitur">
    <div class="card" data-aos="fade-up">
        <h3>📊 Monitoring Real-time</h3>
        <p>Data produksi otomatis</p>
    </div>

    <div class="card" data-aos="fade-up" data-aos-delay="100">
        <h3>🤖 AI Analisis</h3>
        <p>Hitung mortalitas & HDP otomatis</p>
    </div>

    <div class="card" data-aos="fade-up" data-aos-delay="200">
        <h3>⚠️ Alert System</h3>
        <p>Notifikasi kondisi kandang</p>
    </div>
</div>

<!-- AI -->
<div class="ai" id="ai" data-aos="zoom-in">
    <h2>AI Kalkulator Peternakan</h2>

    <form method="POST">
        <input type="number" name="populasi" placeholder="Populasi">
        <input type="number" name="mati" placeholder="Mati">
        <input type="number" name="telur" placeholder="Telur">
        <button name="hitung">Hitung</button>
    </form>

<?php
if(isset($_POST['hitung'])){

    $pop = $_POST['populasi'];
    $mati = $_POST['mati'];
    $telur = $_POST['telur'];

    if($pop > 0){

        $mortalitas = ($mati/$pop)*100;
        $hdp = ($telur/$pop)*100;

        if($mortalitas < 3 && $hdp > 75){
            $status = "🟢 SANGAT BAIK";
        }elseif($mortalitas < 5){
            $status = "🟡 NORMAL";
        }else{
            $status = "🔴 BURUK";
        }

        echo "<div class='result'>";
        echo "Mortalitas: <b>".round($mortalitas,2)."%</b><br>";
        echo "HDP: <b>".round($hdp,2)."%</b><br>";
        echo "Status: <b>$status</b>";
        echo "</div>";
    }
}
?>

</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init();

// GSAP HERO ANIMATION
gsap.from("#title", {
    duration:1,
    y:50,
    opacity:0,
    ease:"power3.out"
});

// DARK MODE
function toggleDark(){
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>
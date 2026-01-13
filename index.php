<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>VeronicaCaffe</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    margin-top:70px;
}

/* HERO */
.hero{
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url('https://images.unsplash.com/photo-1509042239860-f550ce710b93');
    background-size:cover;
    background-position:center;
    height:420px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-align:center;
}

/* SECTION TITLE */
.section-title{
    text-align:center;
    margin-bottom:40px;
}
.section-title b{ color:#c0392b; }

/* MENU CARD */
.menu-card{
    background:black;
    color:white;
    padding:70px 0;
    border-radius:15px;
    font-size:24px;
    transition:.3s;
}
.menu-card:hover{
    transform:translateY(-8px);
}

/* IMAGE GRID */
.menu-img{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:12px;
}

/* TESTIMONI */
.testimoni-card{
    background:#f8f9fa;
    border-radius:12px;
    padding:20px;
    height:100%;
    border-left:4px solid #c0392b;
}

/* ICON */
.icon-circle{
    width:45px;
    height:45px;
    background:#c0392b;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    margin-right:12px;
}

/* FOOTER */
footer{
    background:#212529;
    color:white;
    padding:20px;
    margin-top:60px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
<div class="container">
    <a class="navbar-brand fw-bold" href="#">VeronicaCaffe</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
    </ul>
</div>
</nav>

<!-- HERO -->
<section id="home" class="hero">
<div>
    <h1>VeronicaCaffe</h1>
    <p>Harmoni kopi, makanan otentik, dan suasana cozy.</p>
</div>
</section>

<!-- QUICK MENU -->
<section class="container my-5">
<div class="row text-center g-4">
    <div class="col-md-4"><div class="menu-card">Menu</div></div>
    <div class="col-md-4"><div class="menu-card">Profil</div></div>
    <div class="col-md-4"><div class="menu-card">Kontak</div></div>
</div>
</section>

<!-- MENU -->
<section id="menu" class="container my-5">
<div class="section-title"><h3>Menu <b>Kami</b></h3></div>
<div class="row g-4">
    <div class="col-md-3">
        <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348" class="menu-img">
        <p class="text-center mt-2">Espresso</p>
    </div>
    <div class="col-md-3">
        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93" class="menu-img">
        <p class="text-center mt-2">Cappuccino</p>
    </div>
    <div class="col-md-3">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085" class="menu-img">
        <p class="text-center mt-2">Latte</p>
    </div>
    <div class="col-md-3">
        <img src="https://images.unsplash.com/photo-1499028344343-cd173ffc68a9" class="menu-img">
        <p class="text-center mt-2">Snack</p>
    </div>
</div>
</section>

<!-- PROFIL -->
<section id="profil" class="container my-5">
<div class="section-title"><h3>Profil <b>Kami</b></h3></div>

<div class="d-flex align-items-start">
    <div class="icon-circle"><i class="bi bi-cup-hot"></i></div>
    <p>
        <b>VeronicaCaffe</b> adalah tempat nongkrong cozy yang menghadirkan
        kopi berkualitas, makanan otentik, dan suasana nyaman untuk bekerja
        maupun bersantai.
    </p>
</div>
</section>

<!-- TESTIMONI -->
<section class="container my-5">
<div class="section-title"><h3>Apa Kata <b>Pelanggan</b></h3></div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="testimoni-card">
            <h6>Candra</h6>
            <small>Pelanggan</small>
            <p class="mt-2">Tempatnya nyaman banget, kopinya enak.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="testimoni-card">
            <h6>Caca</h6>
            <small>Pelanggan</small>
            <p class="mt-2">Estetik dan cocok buat kerja lama.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="testimoni-card">
            <h6>Alzero</h6>
            <small>Pelanggan</small>
            <p class="mt-2">Pelayanan ramah, rasa kopi mantap.</p>
        </div>
    </div>
</div>
</section>

<!-- KONTAK + MAPS -->
<section id="kontak" class="container my-5">
<div class="section-title"><h3>Kontak <b>Kami</b></h3></div>

<div class="row g-4 align-items-center">
    <div class="col-md-5">
        <div class="d-flex mb-3">
            <div class="icon-circle"><i class="bi bi-geo-alt"></i></div>
            <p>Jalan Raya Surabaya, Bojonegoro</p>
        </div>
        <div class="d-flex mb-3">
            <div class="icon-circle"><i class="bi bi-instagram"></i></div>
            <p>@VeronicaCaffe.id</p>
        </div>
        <div class="d-flex mb-3">
            <div class="icon-circle"><i class="bi bi-whatsapp"></i></div>
            <p>0888-0351-7600</p>
        </div>
    </div>

    <div class="col-md-7">
        <!-- MAPS -->
      <div class="col-lg-7">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2778.1843731350245!2d111.90544650857692!3d-7.18063947043645!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77810651b96081%3A0xf1720c99ff09edce!2sSMK%20Negeri%204%20Bojonegoro!5e1!3m2!1sid!2sid!4v1758073274046!5m2!1sid!2sid"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" width="100%" height="450" style="border:0;"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
    </div>
</div>
</section>

<!-- FOOTER -->
<footer class="text-center">
<p class="mb-0">© 2023 VeronicaCaffe</p>
</footer>

</body>
</html>

<?php include 'inc/header.php'; ?>

<!-- Hero Section About -->
<div class="hero-section-about py-5 mb-4 position-relative" style="background: linear-gradient(135deg, #3ec6e0 0%, #0e5ba7 100%); overflow: hidden;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
            Tentang Betta Nusantara
        </h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp" style="font-size:1.25rem; color:#e0f7fa; max-width:600px; margin:auto;">
            Mengenal lebih dekat visi, tim, dan perjalanan kami dalam dunia <span style="color:#fff;font-weight:600;">betta fish Indonesia</span>
        </p>
        <a href="#team" class="btn btn-maroon btn-lg px-4 shadow animate__animated animate__fadeInUp" style="border-radius:30px; font-weight:600; letter-spacing:0.03em;">Kenali Tim Kami</a>
    </div>
    <!-- Decorative SVG & Bubbles -->
    <svg style="position:absolute;bottom:0;left:0;width:100%;height:60px;z-index:1;" viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#a2d4f7" fill-opacity="1" d="M0,40L60,36C120,32,240,24,360,24C480,24,600,32,720,42C840,52,960,65,1080,61C1200,58,1320,40,1380,30L1440,20L1440,60L1380,60C1320,60,1200,60,1080,60C960,60,840,60,720,60C600,60,480,60,360,60C240,60,120,60,60,60L0,60Z"></path></svg>
    <div class="hero-bubbles">
        <span style="left:10%; animation-delay:0s;"></span>
        <span style="left:25%; animation-delay:1.5s;"></span>
        <span style="left:40%; animation-delay:3s;"></span>
        <span style="left:60%; animation-delay:2s;"></span>
        <span style="left:80%; animation-delay:0.8s;"></span>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
.hero-section-about {
    min-height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background-repeat: no-repeat;
    background-size: cover;
}
.hero-section-about .btn-maroon {
    box-shadow: 0 4px 16px rgba(14,91,167,0.10);
}
.hero-bubbles {
    position: absolute;
    bottom: 30px;
    left: 0;
    width: 100%;
    height: 60px;
    pointer-events: none;
    z-index: 2;
}
.hero-bubbles span {
    position: absolute;
    bottom: 0;
    width: 18px;
    height: 18px;
    background: rgba(255,255,255,0.7);
    border-radius: 50%;
    animation: hero-bubble 6s infinite;
    opacity: 0.7;
}
.hero-bubbles span:nth-child(2) { width: 12px; height: 12px; }
.hero-bubbles span:nth-child(3) { width: 22px; height: 22px; }
.hero-bubbles span:nth-child(4) { width: 16px; height: 16px; }
.hero-bubbles span:nth-child(5) { width: 20px; height: 20px; }
@keyframes hero-bubble {
    0% { transform: translateY(0) scale(1); opacity:0.7; }
    70% { opacity:1; }
    100% { transform: translateY(-60px) scale(0.7); opacity:0; }
}
@media (max-width: 767px) {
    .hero-section-about h1 { font-size: 1.5rem !important; }
    .hero-section-about .lead { font-size: 1rem !important; }
}
.hero-title-gradient {
    background: linear-gradient(90deg, #fff 60%, #a2d4f7 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #0e5ba7;
    /* Fallback for browsers that don't support background-clip:text */
}
@supports not (-webkit-background-clip: text) {
    .hero-title-gradient {
        color: #0e5ba7;
        background: none;
    }
}
</style>

<!-- Timeline/Sejarah Singkat -->
<div class="container my-5">
    <h2 class="text-center mb-4" style="color:#0e5ba7;">Perjalanan Kami</h2>
    <div class="timeline-horizontal-wrapper">
        <ul class="timeline-horizontal">
            <li>
                <div class="timeline-content text-center">
                    <h5>2023</h5>
                    <p>Betta Nusantara didirikan dengan semangat menghadirkan produk betta fish terbaik di Indonesia.</p>
                </div>
            </li>
            <li>
                <div class="timeline-content text-center">
                    <h5>2024</h5>
                    <p>Memperluas koleksi produk dan memperkuat layanan pelanggan di seluruh Indonesia.</p>
                </div>
            </li>
            <li>
                <div class="timeline-content text-center">
                    <h5>2025</h5>
                    <p>Menjadi salah satu toko online perlengkapan betta fish terlengkap dan terpercaya.</p>
                </div>
            </li>
        </ul>
    </div>
</div>
<style>
.timeline-horizontal-wrapper {
    overflow-x: auto;
    padding-bottom: 16px;
}
.timeline-horizontal {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
    list-style: none;
    padding: 0;
    margin: 0;
    position: relative;
}
.timeline-horizontal li {
    position: relative;
    flex: 0 0 260px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.timeline-horizontal li:before {
    display: none !important;
}
.timeline-horizontal .timeline-content {
    background: #f8fafc;
    border-radius: 12px;
    padding: 1.2rem 1.2rem;
    box-shadow: 0 4px 24px rgba(62,198,224,0.10);
    color: #183153;
    min-width: 200px;
    max-width: 240px;
    margin-bottom: 0;
    position: relative;
    z-index: 2;
}
.timeline-horizontal h5 {
    color: #0e5ba7;
    font-weight: bold;
    margin-bottom: 0.5rem;
}
@media (max-width: 767px) {
    .timeline-horizontal {
        gap: 16px;
    }
    .timeline-horizontal li {
        flex: 0 0 180px;
    }
    .timeline-horizontal .timeline-content {
        min-width: 120px;
        max-width: 160px;
        padding: 0.7rem 0.5rem;
    }
}
</style>

<!-- Section Visi & Misi -->
<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-6 mb-4">
            <div class="p-4 shadow rounded bg-white h-100">
                <h5 class="fw-bold mb-3" style="color:#0e5ba7;">Visi</h5>
                <p style="font-size:1.15rem;">Menjadi pusat perlengkapan dan komunitas betta fish terbaik di Indonesia.</p>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="p-4 shadow rounded bg-white h-100">
                <h5 class="fw-bold mb-3" style="color:#0e5ba7;">Misi</h5>
                <p style="font-size:1.15rem;">Menyediakan produk berkualitas, edukasi, dan layanan terbaik untuk pecinta betta fish.</p>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <h1 class="text-center mb-5">About Us</h1>
    <div class="row">
        <div class="col-md-6">
            <h2>Betta Nusa</h2>
            <p>Didirikan pada tahun 2023, Betta Nusa mengkhususkan diri dalam menyediakan spesies ikan berkualitas tinggi untuk berbagai bisnis atau hewan peliharaan. Misi kami adalah meningkatkan produktivitas dan gaya melalui produk yang kami jual dengan cermat dan juga menjaga integritas.</p>
            <p>Kami percaya bahwa jenis ikan yang tepat dapat memberikan perbedaan yang signifikan dalam kehidupan sehari-hari pembeli dalam memelihara dan merawatnya, dan kami berkomitmen untuk menawarkan produk yang menggabungkan fungsionalitas, keindahan, dan gaya.</p>
        </div>
        <div class="col-md-6 d-flex justify-content-center align-items-center">
            <img src="assets/images/tim.jpeg" class="img-fluid rounded shadow" alt="Our Office" style="max-width:310px; width:100%; height:auto; object-fit:cover; border-radius:18px; box-shadow:0 4px 24px #a2d4f7;">
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-12" id="team">
            <h2 class="text-center mb-4">Meet Our Team</h2>
            <div class="row">
                <!-- Team Member 1 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 text-center" data-bs-toggle="modal" data-bs-target="#team2Modal" style="cursor:pointer;">
                        <img src="assets/images/davfa.jpeg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Team Member 2">
                        <div class="card-body">
                            <h5 class="card-title">Muhammad Dava Kayla Kalam Perdana</h5>
                            <p class="card-text">UI/UX Designer Specialist</p>
                            <p class="card-text"><small class="text-muted">Pakuan University</small></p>
                        </div>
                    </div>
                </div>
                <!-- Team Member  2-->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 text-center" data-bs-toggle="modal" data-bs-target="#team1Modal" style="cursor:pointer;">
                        <img src="assets/images/rizha.jpeg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Team Member 1">
                        <div class="card-body">
                            <h5 class="card-title">Rizha Adytia</h5>
                            <p class="card-text">Database Administrator Specialist</p>
                            <p class="card-text"><small class="text-muted">Pakuan University</small></p>
                        </div>
                    </div>
                </div>
                <!-- Team Member 3 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 text-center" data-bs-toggle="modal" data-bs-target="#team3Modal" style="cursor:pointer;">
                        <img src="assets/images/bagas.jpeg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Team Member 3">
                        <div class="card-body">
                            <h5 class="card-title">Bagas Arya Putra Sofyan</h5>
                            <p class="card-text">Backend Developer Specialist</p>
                            <p class="card-text"><small class="text-muted">Pakuan University</small></p>
                        </div>
                    </div>
                </div>
                <!-- Team Member 4 -->
                <div class="col-md-3 mb-4">
                    <div class="card h-100 text-center" data-bs-toggle="modal" data-bs-target="#team4Modal" style="cursor:pointer;">
                        <img src="assets/images/ziran.jpeg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Team Member 4">
                        <div class="card-body">
                            <h5 class="card-title">Muhammad Ziran</h5>
                            <p class="card-text">Frontend Developer Specialist</p>
                            <p class="card-text"><small class="text-muted">Pakuan University</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimoni Singkat tentang Tim -->
<div class="container my-5">
    <h2 class="text-center mb-4" style="color:#0e5ba7;">Apa Kata Partner</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow p-4 text-center">
                <blockquote class="blockquote mb-0">"Tim Betta Nusantara sangat profesional dan selalu memberikan solusi terbaik untuk kebutuhan akuarium saya."</blockquote>
                <footer class="blockquote-footer mt-2">Mang Sukma, Ciseeng</footer>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email').value.trim();
    var subject = document.getElementById('subject').value;
    var message = document.getElementById('message').value.trim();
    var alertBox = document.getElementById('formAlert');
    if(!name || !email || !subject || !message) {
        alertBox.innerHTML = '<div class="alert alert-danger">Semua field wajib diisi.</div>';
        return;
    }
    // Simulasi kirim (AJAX bisa ditambahkan ke backend jika ada)
    alertBox.innerHTML = '<div class="alert alert-success">Terima kasih, pesan Anda sudah terkirim!</div>';
    this.reset();
});
</script>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6285129781951" target="_blank" style="position:fixed;bottom:30px;right:30px;z-index:9999;background:#25d366;color:#fff;border-radius:50%;width:60px;height:60px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.2);font-size:2rem;">
    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
        <path d="M13.601 2.326A7.875 7.875 0 0 0 8.003 0C3.582 0 .003 3.582.003 8c0 1.409.37 2.773 1.07 3.98L0 16l4.13-1.08A7.963 7.963 0 0 0 8.003 16c4.418 0 7.997-3.582 7.997-8 0-1.99-.651-3.85-1.899-5.174zM8.003 14.5c-1.3 0-2.57-.34-3.67-.98l-.26-.15-2.45.64.66-2.39-.17-.25A6.48 6.48 0 0 1 1.503 8c0-3.59 2.91-6.5 6.5-6.5 1.74 0 3.37.68 4.6 1.92A6.44 6.44 0 0 1 14.503 8c0 3.59-2.91 6.5-6.5 6.5zm3.62-4.47c-.2-.1-1.18-.58-1.36-.65-.18-.07-.31-.1-.44.1-.13.19-.5.65-.62.78-.11.13-.23.15-.43.05-.2-.1-.84-.31-1.6-.99-.59-.53-.99-1.18-1.11-1.38-.12-.2-.01-.3.09-.4.09-.09.2-.23.3-.34.1-.11.13-.19.2-.32.07-.13.03-.25-.01-.35-.05-.1-.44-1.07-.6-1.47-.16-.39-.32-.34-.44-.35-.11-.01-.25-.01-.39-.01-.13 0-.34.05-.52.25-.18.2-.7.68-.7 1.65 0 .97.71 1.91.81 2.05.1.13 1.4 2.14 3.4 2.92.48.21.85.33 1.14.42.48.15.92.13 1.27.08.39-.06 1.18-.48 1.35-.94.17-.46.17-.85.12-.94-.05-.09-.18-.13-.38-.23z"/>
    </svg>
</a>

<!-- Custom CSS for timeline & hover effect -->
<style>
body, html {
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    color: #183153;
    background-color: #f6fbff;
}
.hero-section h1, .display-4, h1, h2, h3, h4, h5, h6 {
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    font-weight: 700;
    color: #0e5ba7;
    letter-spacing: 0.02em;
}
.hero-section p.lead, .lead, .timeline-content p, .card-text, p, li, .blockquote {
    font-family: 'Segoe UI', Arial, sans-serif;
    color: #2d3a4a;
    font-size: 1.08rem;
    line-height: 1.7;
}
.timeline-content {
    background: #f8fafc;
    border-radius: 12px;
    padding: 1.2rem 2rem;
    box-shadow: 0 4px 24px rgba(62,198,224,0.10);
    color: #183153;
}
.card.h-100.text-center[data-bs-toggle="modal"] {
    background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%);
    border: none;
    box-shadow: 0 2px 12px rgba(62,198,224,0.10);
    transition: transform 0.2s, box-shadow 0.2s;
}
.card.h-100.text-center[data-bs-toggle="modal"]:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 8px 32px rgba(62,198,224,0.18);
}
.card-title {
    color: #0e5ba7;
    font-weight: 600;
    font-size: 1.15rem;
}
.card-text small {
    color: #3ec6e0 !important;
}
.bg-white {
    background: #fff !important;
}
.shadow {
    box-shadow: 0 2px 12px rgba(62,198,224,0.10) !important;
}
.btn-maroon {
    background: linear-gradient(90deg, #a80038 0%, #0e5ba7 100%);
    color: #fff;
    border: none;
    font-weight: 600;
    letter-spacing: 0.02em;
    transition: background 0.2s, box-shadow 0.2s;
}
.btn-maroon:hover, .btn-maroon:focus {
    background: linear-gradient(90deg, #0e5ba7 0%, #a80038 100%);
    color: #fff;
    box-shadow: 0 4px 16px rgba(168,0,56,0.12);
}
.blockquote {
    font-style: italic;
    color: #0e5ba7;
    font-size: 1.1rem;
}
.blockquote-footer {
    color: #3ec6e0;
}
/* Responsive font size */
@media (max-width: 767px) {
    .hero-section h1, .display-4 { font-size: 2rem; }
    .timeline-content { padding: 1rem 0.7rem; }
    .card-title { font-size: 1rem; }
}
.timeline {
    list-style: none;
    padding: 0;
    position: relative;
}
.timeline li {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}
.timeline-content {
    background: #f8fafc;
    border-radius: 8px;
    padding: 1rem 1.5rem;
    box-shadow: 0 2px 8px rgba(62,198,224,0.08);
    max-width: 500px;
    width: 100%;
}
@media (max-width: 767px) {
    .timeline li { flex-direction: column; align-items: center; }
}
.card.h-100.text-center[data-bs-toggle="modal"] {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card.h-100.text-center[data-bs-toggle="modal"]:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 8px 24px rgba(62,198,224,0.18);
}
</style>

<!-- Team Member Modals -->
 <!-- Modal 1 -->
<div class="modal fade" id="team2Modal" tabindex="-1" aria-labelledby="team2ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%); border: 2px solid #3ec6e0; color: #0e5ba7;">
      <div class="modal-header" style="background: linear-gradient(90deg, #0e5ba7 60%, #3ec6e0 100%); color: #fff;">
        <h5 class="modal-title" id="team2ModalLabel" style="color:#fff;">Muhammad Dava Kayla Kalam Perdana</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="assets/images/davfa.jpeg" class="rounded-circle mb-3 shadow" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Muhammad Dava Kalam Perdana">
        <h5 class="fw-bold mb-1" style="color:#0e5ba7;">Muhammad Dava Kayla Kalam Perdana</h5>
        <p class="mb-1 text-primary">UI/UX Designer Specialist</p>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> Depok, Indonesia</p>
        <p class="mb-1"><i class="bi bi-envelope"></i> 065123002@student.unpak.ac.id</p>
        <p class="mb-1"><i class="bi bi-mortarboard"></i> University of Pakuan</p>
        <hr>
        <p class="mb-2">Dava adalah spesialis desainer antarmuka pengguna dengan pendekatan berbasis penelitian pengguna untuk menciptakan pengalaman yang optimal.</p>
        <ul class="list-unstyled mb-2">
          <li><strong>Keahlian:</strong> UI/UX Designer, Project Manager, System Analyst</li>
        </ul>
        <div class="d-flex justify-content-center gap-2">
          <a href="https://instagram.com/dvaakyla_" class="btn btn-outline-danger btn-sm" title="Instagram" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://github.com/davfaa" class="btn btn-outline-dark btn-sm" title="GitHub" target="_blank"><i class="bi bi-github"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal 2 -->
<div class="modal fade" id="team1Modal" tabindex="-1" aria-labelledby="team1ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%); border: 2px solid #3ec6e0; color: #0e5ba7;">
      <div class="modal-header" style="background: linear-gradient(90deg, #0e5ba7 60%, #3ec6e0 100%); color: #fff;">
        <h5 class="modal-title" id="team1ModalLabel" style="color:#fff;">Rizha Adytia</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="assets/images/rizha.jpeg" class="rounded-circle mb-3 shadow" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Rizha Adytia">
        <h5 class="fw-bold mb-1" style="color:#0e5ba7;">Rizha Adytia</h5>
        <p class="mb-1 text-primary">Database Administrator Specialist</p>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> Bogor, Indonesia</p>
        <p class="mb-1"><i class="bi bi-envelope"></i> 065123004@student.unpak.ac.id</p>
        <p class="mb-1"><i class="bi bi-mortarboard"></i> University of Pakuan</p>
        <hr>
        <p class="mb-2">Rizha adalah spesialis database dengan sertifikasi Oracle dan MySQL, juga berpengalaman dalam pengujian perangkat lunak dan jaminan kualitas.</p>
        <ul class="list-unstyled mb-2">
          <li><strong>Keahlian:</strong> Database Adminitstrator, Backend Developer</li>
        </ul>
        <div class="d-flex justify-content-center gap-2">
          <a href="https://instagram.com/rizhaady._" class="btn btn-outline-danger btn-sm" title="Instagram" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://github.com/RizhaAdytia" class="btn btn-outline-dark btn-sm" title="GitHub" target="_blank"><i class="bi bi-github"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal 3 -->
<div class="modal fade" id="team3Modal" tabindex="-1" aria-labelledby="team3ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%); border: 2px solid #3ec6e0; color: #0e5ba7;">
      <div class="modal-header" style="background: linear-gradient(90deg, #0e5ba7 60%, #3ec6e0 100%); color: #fff;">
        <h5 class="modal-title" id="team3ModalLabel" style="color:#fff;">Bagas Arya Putra Sofyan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="assets/images/bagas.jpeg" class="rounded-circle mb-3 shadow" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Bagas Arya Putra Sofyan">
        <h5 class="fw-bold mb-1" style="color:#0e5ba7;">Bagas Arya Putra Sofyan</h5>
        <p class="mb-1 text-primary">Backend Developer Specialist</p>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> Bogor, Indonesia</p>
        <p class="mb-1"><i class="bi bi-envelope"></i> 065123014@student.unpak.ac.id</p>
        <p class="mb-1"><i class="bi bi-mortarboard"></i> University of Pakuan</p>
        <hr>
        <p class="mb-2">Bagas adalah spesialis pengembangan backend dengan keahlian dalam berbagai jenis bahasa pemrogaman. Fokus pada pembuatan API yang efisien dan aman.</p>
        <ul class="list-unstyled mb-2">
          <li><strong>Keahlian:</strong> Backend Developer, Cloud & DevOps Engineer</li>
        </ul>
        <div class="d-flex justify-content-center gap-2">
          <a href="https://instagram.com/bagassssar" class="btn btn-outline-danger btn-sm" title="Instagram" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://github.com/aryaaa00" class="btn btn-outline-dark btn-sm" title="GitHub" target="_blank"><i class="bi bi-github"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal 4 -->
<div class="modal fade" id="team4Modal" tabindex="-1" aria-labelledby="team4ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%); border: 2px solid #3ec6e0; color: #0e5ba7;">
      <div class="modal-header" style="background: linear-gradient(90deg, #0e5ba7 60%, #3ec6e0 100%); color: #fff;">
        <h5 class="modal-title" id="team4ModalLabel" style="color:#fff;">Muhammad Ziran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="assets/images/ziran.jpeg" class="rounded-circle mb-3 shadow" style="width: 140px; height: 140px; object-fit:cover; border:4px solid #3ec6e0; image-rendering: auto;" alt="Muhammad Ziran">
        <h5 class="fw-bold mb-1" style="color:#0e5ba7;">Muhammad Ziran</h5>
        <p class="mb-1 text-primary">Frontend Developer Specialist</p>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> Bekasi, Indonesia</p>
        <p class="mb-1"><i class="bi bi-envelope"></i> 065123023@student.unpak.ac.id</p>
        <p class="mb-1"><i class="bi bi-mortarboard"></i> University of Pakuan</p>
        <hr>
        <p class="mb-2">Ziran adalah spesialis frontend dengan pengalaman dalam jenis bahasa pemrogaman. Juga mengelola infrastruktur cloud dan pipeline CI/CD.</p>
        <ul class="list-unstyled mb-2">
          <li><strong>Keahlian:</strong> Frontend Developer, UI/UX Designer, Quality Assurance Engineer</li>
        </ul>
        <div class="d-flex justify-content-center gap-2">
          <a href="https://instagram.com/muhammadziran15" class="btn btn-outline-danger btn-sm" title="Instagram" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://github.com/Ziranaja" class="btn btn-outline-dark btn-sm" title="GitHub" target="_blank"><i class="bi bi-github"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Tambahkan CDN Bootstrap Icons jika belum ada -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'inc/footer.php'; ?>
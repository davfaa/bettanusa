<?php include 'inc/header.php'; ?>
<?php include 'config/database.php'; ?>

<!-- Hero Section Home -->
<div class="hero-section-home py-5 mb-4 position-relative" style="background: linear-gradient(135deg, #3ec6e0 0%, #0e5ba7 100%); overflow: hidden;">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center flex-column-reverse flex-md-row">
            <div class="col-md-7 text-center text-md-start mb-4 mb-md-0">
                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown hero-title-gradient" style="text-shadow: 0 4px 24px #3ec6e0, 0 1px 0 #fff; letter-spacing:0.04em; font-size:2.7rem; background: none; color: #fff;">
                    Welcome to <span style="color:#0e5ba7; background: none;">Betta Nusantara</span>
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeInUp" style="font-size:1.18rem; color:#e0f7fa; max-width:600px;">
                    Premium Betta Fish Supplies in Indonesia
                </p>
                <a href="products.php" class="btn btn-maroon btn-lg px-4 shadow animate__animated animate__fadeInUp hero-cta-btn">
                    <span class="hero-cta-icon me-2">🐟</span>Telusuri Produk
                </a>
            </div>
            <div class="col-md-5 text-center mb-3 mb-md-0">
                <img src="assets/images/logo.png" alt="Betta Nusantara Logo" style="width:180px;max-width:20vw;height:auto;object-fit:contain;filter:drop-shadow(0 4px 24px #0e5ba7);background:#fff;border-radius:18px;padding:0px;">
            </div>
        </div>
    </div>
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
.hero-section-home {
    min-height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background-repeat: no-repeat;
    background-size: cover;
}
.hero-title-gradient {
    background: none !important;
    color: #183153 !important;
    font-weight: 700;
}
.hero-title-gradient span {
    color: #0e5ba7 !important;
    background: none !important;
}
@supports not (-webkit-background-clip: text) {
    .hero-title-gradient {
        color: #0e5ba7;
        background: none;
    }
}
.hero-section-home .btn-maroon {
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
    .hero-section-home { min-height: 200px; }
    .hero-section-home h1 { font-size: 1.3rem !important; }
    .hero-section-home .lead { font-size: 1rem !important; }
}
.hero-cta-btn {
    border-radius: 30px;
    font-weight: 700;
    letter-spacing: 0.03em;
    background: linear-gradient(90deg, #0e5ba7 0%, #3ec6e0 100%);
    color: #fff;
    box-shadow: 0 6px 24px rgba(14,91,167,0.13), 0 1.5px 8px #3ec6e0;
    transition: background 0.18s, transform 0.18s, box-shadow 0.18s;
    position: relative;
    overflow: hidden;
}
.hero-cta-btn .hero-cta-icon {
    font-size: 1.3em;
    vertical-align: middle;
    transition: transform 0.18s;
}
.hero-cta-btn:hover, .hero-cta-btn:focus {
    background: linear-gradient(90deg, #3ec6e0 0%, #0e5ba7 100%);
    color: #fff;
    transform: translateY(-2px) scale(1.04);
    box-shadow: 0 12px 32px rgba(14,91,167,0.18), 0 2px 12px #3ec6e0;
    text-decoration: none;
}
.hero-cta-btn:hover .hero-cta-icon, .hero-cta-btn:focus .hero-cta-icon {
    transform: scale(1.18) rotate(-8deg);
}
</style>

<!-- Search Bar Produk -->
<div class="container my-4">
    <form class="search-bar-custom d-flex align-items-center justify-content-center gap-2 flex-wrap p-3 shadow-sm" method="get" action="products.php" style="background:linear-gradient(90deg,#e0f7fa 0%,#fff 100%);border-radius:32px;max-width:540px;margin:auto;box-shadow:0 2px 12px #a2d4f7;">
        <input class="form-control border-0" name="search" type="search" placeholder="Cari produk betta..." aria-label="Search" style="border-radius:24px;min-width:180px;max-width:320px;background:#fff;color:#0e5ba7;font-size:1.08rem;box-shadow:none;">
        <button class="btn btn-maroon d-flex align-items-center gap-1 px-4 py-2" type="submit" style="border-radius:24px;font-weight:600;font-size:1.08rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.242 1.106a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/></svg>
            <span class="d-none d-md-inline">Cari</span>
        </button>
    </form>
</div>
<style>
.search-bar-custom {
    background: linear-gradient(90deg, #e0f7fa 0%, #fff 100%) !important;
    border-radius: 32px !important;
    box-shadow: 0 2px 12px #a2d4f7 !important;
    transition: box-shadow 0.18s;
}
.search-bar-custom:focus-within {
    box-shadow: 0 4px 24px #3ec6e0 !important;
}
.search-bar-custom input.form-control {
    border: none !important;
    background: #fff !important;
    color: #0e5ba7 !important;
    font-size: 1.08rem;
    box-shadow: none !important;
    padding: 0.7rem 1.1rem;
}
.search-bar-custom input.form-control:focus {
    background: #e0f7fa !important;
    color: #0e5ba7 !important;
    outline: none;
    box-shadow: 0 0 0 2px #3ec6e0 !important;
}
.search-bar-custom button.btn-maroon {
    border-radius: 24px !important;
    font-weight: 600;
    font-size: 1.08rem;
    box-shadow: none !important;
    padding: 0.7rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
@media (max-width: 575px) {
    .search-bar-custom { flex-direction: column !important; gap: 0.7rem !important; padding: 1.2rem 0.7rem !important; }
    .search-bar-custom input.form-control { width: 100% !important; min-width: 0 !important; }
    .search-bar-custom button.btn-maroon { width: 100% !important; justify-content: center; }
}
</style>

<!-- Featured Products -->
<div class="container my-5">
    <h2 class="text-center mb-4" style="color:#0e5ba7;text-shadow:0 2px 8px #a2d4f7;">Featured Products</h2>
    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY id DESC LIMIT 4");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<div class="col-md-3 mb-4">'
                .'<div class="card h-100 shadow aquatic-card product-hover" style="border-radius:18px;background:linear-gradient(135deg,#e0f7fa 0%,#fff 100%);">'
                .'<img src="assets/images/' . $row['image'] . '" class="card-img-top" alt="' . htmlspecialchars($row['name']) . '" style="border-radius:18px 18px 0 0;object-fit:cover;max-height:180px;">'
                .'<div class="card-body">'
                .'<h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>'
                .'<p class="card-text fw-bold" style="color:#0e5ba7;">Rp. ' . number_format($row['price']) . '</p>'
                .'</div>'
                .'<div class="card-footer bg-white border-0">'
                .'<a href="products.php" class="btn btn-sm btn-maroon w-100">View Details</a>'
                .'</div>'
                .'</div>'
                .'</div>';
        }
        ?>
    </div>
</div>

<!-- Testimoni Pelanggan Carousel -->
<div class="container my-5">
    <h2 class="text-center mb-4" style="color:#0e5ba7;">Apa Kata Pelanggan?</h2>
    <div id="testimonialCarousel" class="carousel slide testimonial-carousel-custom" data-bs-ride="carousel">
        <div class="carousel-inner">
        <?php
        $testi_stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 10");
        $testi = $testi_stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($testi) > 0) {
            foreach ($testi as $i => $t) {
                $active = $i === 0 ? 'active' : '';
                $stars = isset($t['rating']) ? intval($t['rating']) : 5;
                $starHtml = '<div class="testimonial-rating mb-1" style="color:#FFD700;font-size:1.2em;">';
                for ($s=1; $s<=5; $s++) {
                    $starHtml .= $s <= $stars ? '★' : '☆';
                }
                $starHtml .= '</div>';
                echo '<div class="carousel-item ' . $active . ' text-center p-4">'
                    .'<div class="testimonial-card mx-auto">'
                    .'<img src="assets/images/' . htmlspecialchars($t['photo']) . '" class="rounded-circle mb-3 shadow" width="72" height="72" alt="Testimoni">'
                    .$starHtml
                    .'<div class="testimonial-quote mb-2">“' . htmlspecialchars($t['message']) . '”</div>'
                    .'<div class="testimonial-name">' . htmlspecialchars($t['name']) . '</div>'
                    .'<div class="testimonial-city">' . htmlspecialchars($t['city']) . '</div>'
                    .'</div>'
                    .'</div>';
            }
        } else {
            // Jika belum ada testimoni
            echo '<div class="carousel-item active text-center p-4">'
                .'<div class="testimonial-card mx-auto">'
                .'<img src="assets/images/any.png" class="rounded-circle mb-3 shadow" width="72" height="72" alt="Testimoni">'
                .'<div class="testimonial-quote mb-2">Belum ada testimoni pelanggan.</div>'
                .'<div class="testimonial-name">-</div>'
                .'<div class="testimonial-city">-</div>'
                .'</div>'
                .'</div>';
        }
        ?>
        </div>
        <button class="carousel-control-prev testimonial-carousel-btn" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next testimonial-carousel-btn" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<style>
.testimonial-card {
    background: linear-gradient(135deg, #e0f7fa 0%, #fff 100%);
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(62,198,224,0.10);
    padding: 1.5rem 1.2rem 1.2rem 1.2rem;
    max-width: 370px;
    min-height: 180px;
    position: relative;
    border: 1.5px solid #a2d4f7;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.testimonial-card img {
    border: 2px solid #3ec6e0;
    box-shadow: 0 2px 8px #a2d4f7;
}
.testimonial-quote {
    font-size: 1.08rem;
    color: #0e5ba7;
    font-style: italic;
    line-height: 1.6;
    margin-bottom: 0.5rem;
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    letter-spacing: 0.01em;
}
.testimonial-name {
    font-weight: 600;
    color: #0e5ba7;
    font-size: 1.05rem;
    margin-bottom: 0;
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
}
.testimonial-city {
    color: #3ec6e0;
    font-size: 0.98rem;
    margin-bottom: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
}
.testimonial-carousel-custom .carousel-control-prev,
.testimonial-carousel-custom .carousel-control-next {
    width: 44px;
    height: 44px;
    top: 50%;
    transform: translateY(-50%);
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 2px 8px #a2d4f7;
    opacity: 0.85;
    border: 1.5px solid #a2d4f7;
}
.testimonial-carousel-custom .carousel-control-prev:hover,
.testimonial-carousel-custom .carousel-control-next:hover {
    background: #e0f7fa;
    opacity: 1;
}
.testimonial-carousel-custom .carousel-control-prev-icon,
.testimonial-carousel-custom .carousel-control-next-icon {
    filter: invert(40%) sepia(80%) saturate(400%) hue-rotate(160deg);
}
@media (max-width: 767px) {
    .testimonial-card { padding: 1rem 0.3rem; min-height: 120px; max-width: 98vw; }
    .testimonial-card img { width: 48px; height: 48px; }
    .testimonial-quote { font-size: 0.98rem; }
    .testimonial-name { font-size: 0.98rem; }
    .testimonial-city { font-size: 0.92rem; }
}
</style>

<!-- Section Keunggulan -->
<div class="container my-5">
    <h2 class="text-center mb-4" style="color:#0e5ba7;">Kenapa Pilih Betta Nusantara?</h2>
    <div class="row justify-content-center g-3">
        <div class="col-12 col-md-4">
            <div class="keunggulan-simple d-flex flex-column align-items-center text-center p-3 h-100" style="background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(62,198,224,0.07);transition:box-shadow 0.2s,transform 0.2s;min-height:140px;">
                <img src="assets/images/quality.jpeg" alt="Produk Berkualitas" width="40" height="40" class="mb-2" style="object-fit:contain;">
                <h6 class="fw-bold mb-1" style="color:#0e5ba7; font-size:1.08rem;">Produk Berkualitas</h6>
                <small style="color:#2d3a4a;">Hanya produk terbaik dan terjamin untuk kebutuhan betta Anda.</small>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="keunggulan-simple d-flex flex-column align-items-center text-center p-3 h-100" style="background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(62,198,224,0.07);transition:box-shadow 0.2s,transform 0.2s;min-height:140px;">
                <img src="assets/images/delivery.jpeg" alt="Pengiriman Cepat" width="40" height="40" class="mb-2" style="object-fit:contain;">
                <h6 class="fw-bold mb-1" style="color:#0e5ba7; font-size:1.08rem;">Pengiriman Cepat</h6>
                <small style="color:#2d3a4a;">Pesanan Anda diproses dan dikirim dengan cepat ke seluruh Indonesia.</small>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="keunggulan-simple d-flex flex-column align-items-center text-center p-3 h-100" style="background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(62,198,224,0.07);transition:box-shadow 0.2s,transform 0.2s;min-height:140px;">
                <img src="assets/images/friendlyservice.jpeg" alt="Layanan Ramah" width="40" height="40" class="mb-2" style="object-fit:contain;">
                <h6 class="fw-bold mb-1" style="color:#0e5ba7; font-size:1.08rem;">Layanan Ramah</h6>
                <small style="color:#2d3a4a;">Tim kami siap membantu Anda dengan pelayanan terbaik.</small>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5" style="background: linear-gradient(135deg, #a2d4f7 0%, #e0f7fa 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 style="color:#0e5ba7;">About Our Company</h2>
                <p style="color:#0e5ba7;">Didirikan pada tahun 2023, Betta Nusa mengkhususkan diri dalam menyediakan spesies ikan berkualitas tinggi untuk berbagai bisnis atau hewan peliharaan. Misi kami adalah meningkatkan produktivitas dan gaya melalui produk yang kami jual dengan hati-hati dan juga menjaga integritas.</p>
                <a href="about.php" class="btn btn-maroon">Lebih Lanjut</a>
            </div>
            <div class="col-md-6 position-relative">
                <div class="d-flex justify-content-center align-items-center" style="height:100%;">
                    <img src="assets/images/tim.jpeg" class="img-fluid rounded shadow" alt="Office Space" style="max-width:320px; width:100%; height:auto; object-fit:cover; border-radius:18px; box-shadow:0 4px 24px #a2d4f7;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Iklan Kerjasama -->
<div class="container my-5">
    <div class="row align-items-center justify-content-center g-4">
        <div class="col-md-6 text-center position-relative">
            <div class="p-3 bg-white rounded shadow-lg d-inline-block" style="max-width:400px; border:3px solid #3ec6e0;">
                <img src="assets/images/ikanril.jpeg" alt="Kerjasama Betta Nusantara" class="img-fluid rounded shadow mb-3" style="max-width:340px; border:4px solid #a2d4f7;">
                <div class="mt-2 fw-bold" style="color:#0e5ba7;font-size:1.18rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#3ec6e0" class="me-1 mb-1" viewBox="0 0 16 16"><path d="M8 0a8 8 0 1 0 8 8A8 8 0 0 0 8 0Zm3.93 6.588-4.39 4.39a.5.5 0 0 1-.707 0l-2.12-2.12a.5.5 0 0 1 0-.707l4.39-4.39a.5.5 0 0 1 .707 0l2.12 2.12a.5.5 0 0 1 0 .707Z"/></svg>
                    Bermitra dengan <span style="color:#3ec6e0;">Betta Nusantara</span> untuk solusi produk ikan hias terbaik!
                </div>
                <div class="mt-2" style="color:#2d3a4a;font-size:1.05rem;">Gabung sebagai mitra, dapatkan harga khusus & peluang bisnis menarik!</div>
                <a href="faq.php" class="btn btn-maroon mt-3 px-4 py-2" style="border-radius:24px;font-weight:600;">Lihat Info Kemitraan</a>
            </div>
            <img src="assets/images/ketapang.jpg" alt="Daun Ketapang" style="position:absolute;bottom:-18px;left:10px;width:60px;opacity:0.7;transform:rotate(-12deg);z-index:2;">
        </div>
        <div class="col-md-6 text-center">
            <div class="ratio ratio-16x9 rounded shadow-lg overflow-hidden position-relative" style="max-width:420px;margin:auto; border:3px solid #3ec6e0;">
                <video controls poster="assets/images/ikanril.jpeg" style="border-radius:12px;">
                    <source src="assets/videos/iklan.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <svg style="position:absolute;bottom:10px;right:10px;width:48px;height:32px;opacity:0.6;z-index:2;" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="18" cy="16" rx="10" ry="6" fill="#3ec6e0"/>
                    <polygon points="6,16 14,12 14,20" fill="#0e5ba7"/>
                    <circle cx="23" cy="16" r="1.2" fill="#0e5ba7"/>
                </svg>
            </div>
            <div class="mt-3" style="color:#2d3a4a;font-size:1.08rem;">
                <span style="font-weight:600;color:#0e5ba7;">Betta Nusa</span> telah melakukan kemitraan luar negri sesama produk ikan hias betta.<br>
                <span style="font-size:0.98em;color:#3ec6e0;">Hubungi kami untuk konsultasi atau jalin kerjasama!</span>
            </div>
            <a href="https://wa.me/6285129781951" target="_blank" class="btn btn-success mt-3 px-4 py-2" style="border-radius:24px;font-weight:600;background:#25d366;border:none;">Chat WhatsApp</a>
        </div>
    </div>
</div>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6285129781951" target="_blank" style="position:fixed;bottom:30px;right:30px;z-index:9999;background:#25d366;color:#fff;border-radius:50%;width:60px;height:60px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.2);font-size:2rem;">
    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
        <path d="M13.601 2.326A7.875 7.875 0 0 0 8.003 0C3.582 0 .003 3.582.003 8c0 1.409.37 2.773 1.07 3.98L0 16l4.13-1.08A7.963 7.963 0 0 0 8.003 16c4.418 0 7.997-3.582 7.997-8 0-1.99-.651-3.85-1.899-5.174zM8.003 14.5c-1.3 0-2.57-.34-3.67-.98l-.26-.15-2.45.64.66-2.39-.17-.25A6.48 6.48 0 0 1 1.503 8c0-3.59 2.91-6.5 6.5-6.5 1.74 0 3.37.68 4.6 1.92A6.44 6.44 0 0 1 14.503 8c0 3.59-2.91 6.5-6.5 6.5zm3.62-4.47c-.2-.1-1.18-.58-1.36-.65-.18-.07-.31-.1-.44.1-.13.19-.5.65-.62.78-.11.13-.23.15-.43.05-.2-.1-.84-.31-1.6-.99-.59-.53-.99-1.18-1.11-1.38-.12-.2-.01-.3.09-.4.09-.09.2-.23.3-.34.1-.11.13-.19.2-.32.07-.13.03-.25-.01-.35-.05-.1-.44-1.07-.6-1.47-.16-.39-.32-.34-.44-.35-.11-.01-.25-.01-.39-.01-.13 0-.34.05-.52.25-.18.2-.7.68-.7 1.65 0 .97.71 1.91.81 2.05.1.13 1.4 2.14 3.4 2.92.48.21.85.33 1.14.42.48.15.92.13 1.27.08.39-.06 1.18-.48 1.35-.94.17-.46.17-.85.12-.94-.05-.09-.18-.13-.38-.23z"/>
    </svg>
</a>

<!-- Floating Help Center Button -->
<button id="helpCenterBtn" class="help-center-float-btn" title="Help Center / FAQ">
    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
      <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 13A6 6 0 1 1 8 2a6 6 0 0 1 0 12zm-.25-3.75a.75.75 0 1 1 1.5 0 .75.75 0 0 1-1.5 0zm2.25-4.25c0 1.07-.9 1.5-1.5 1.5-.28 0-.5.22-.5.5v.5a.5.5 0 0 1-1 0v-.5c0-.83.67-1.5 1.5-1.5.28 0 .5-.22.5-.5s-.22-.5-.5-.5a.5.5 0 0 1-.5-.5.5.5 0 0 1 .5-.5c.83 0 1.5.67 1.5 1.5z"/>
    </svg>
    <span class="help-center-float-label">Help Center</span>
</button>

<!-- Help Center Modal -->
<div class="modal fade" id="helpCenterModal" tabindex="-1" aria-labelledby="helpCenterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:18px;overflow:hidden;">
      <div class="modal-header" style="background:linear-gradient(135deg,#3ec6e0 0%,#0e5ba7 100%);color:#fff;">
        <h5 class="modal-title" id="helpCenterModalLabel">Help Center & FAQ</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0" style="height:70vh;">
        <iframe src="faq.php" style="width:100%;height:100%;border:0;" title="FAQ"></iframe>
      </div>
    </div>
  </div>
</div>

<style>
.help-center-float-btn {
    position: fixed;
    right: 28px;
    bottom: 100px;
    z-index: 9999;
    background: linear-gradient(135deg, #0e5ba7 60%, #3ec6e0 100%);
    color: #fff;
    border-radius: 50px;
    box-shadow: 0 4px 24px rgba(14,91,167,0.18);
    padding: 12px 22px 12px 18px;
    display: flex;
    align-items: center;
    font-weight: 600;
    font-size: 1.1rem;
    text-decoration: none;
    border: none;
    outline: none;
    transition: box-shadow 0.2s, background 0.2s, transform 0.2s;
    cursor: pointer;
}
.help-center-float-btn:hover {
    background: linear-gradient(135deg, #3ec6e0 0%, #0e5ba7 100%);
    color: #fff;
    box-shadow: 0 8px 32px rgba(14,91,167,0.28);
    transform: translateY(-3px) scale(1.04);
}
.help-center-float-btn svg {
    margin-right: 10px;
}
.help-center-float-label {
    font-size: 1.08rem;
    letter-spacing: 0.02em;
}
@media (max-width: 600px) {
    .help-center-float-btn {
        right: 12px;
        bottom: 80px;
        padding: 10px 16px 10px 12px;
        font-size: 0.98rem;
    }
    .help-center-float-btn svg {
        width: 22px;
        height: 22px;
        margin-right: 7px;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var helpBtn = document.getElementById('helpCenterBtn');
    if (helpBtn) {
        helpBtn.addEventListener('click', function() {
            var modal = new bootstrap.Modal(document.getElementById('helpCenterModal'));
            modal.show();
        });
    }
});
</script>

<!-- Custom CSS for hover effect -->
<style>
.product-hover {
    transition: transform 0.2s, box-shadow 0.2s;
}
.product-hover:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 8px 24px rgba(62,198,224,0.18);
}
</style>

<!-- Promo Spesial Hari Ini -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center p-4 rounded shadow" style="background: linear-gradient(90deg, #3ec6e0 0%, #a2d4f7 100%); color:#0e5ba7;">
            <h4 class="mb-3">Promo Spesial Hari Ini!</h4>
            <div class="fs-5 fw-semibold mb-2" style="color:#0e5ba7;">
                <?php
                $promos = [
                    [
                        'judul' => 'Diskon 10% untuk Semua Pelet Ikan',
                        'deskripsi' => 'Dapatkan pelet ikan berkualitas dengan harga spesial hari ini saja!',
                    ],
                    [
                        'judul' => 'Gratis Ongkir Minimal Belanja 200rb',
                        'deskripsi' => 'Berlaku untuk seluruh Indonesia. Yuk checkout sekarang!',
                    ],
                    [
                        'judul' => 'Beli 2 Jenis Ikan, Gratis 1 Ketapang',
                        'deskripsi' => 'Khusus pembelian 2 Ikan, dapatkan daun ketapang gratis.',
                    ],
                    [
                        'judul' => 'Flash Sale: Betta Halfmoon',
                        'deskripsi' => 'Harga spesial untuk Betta Halfmoon, hanya hari ini!',
                    ],
                    [
                        'judul' => 'Voucher 20rb untuk Pembelian diatas 500rb',
                        'deskripsi' => 'Khusus pembelian diatas 500rb, dapatkan voucher 20rb.',
                    ],
                ];
                $promo = $promos[array_rand($promos)];
                ?>
                <div class="mb-1" style="font-size:1.18em;font-weight:700;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#0e5ba7" class="me-2" viewBox="0 0 16 16"><path d="M8 0a8 8 0 1 0 8 8A8 8 0 0 0 8 0Zm3.93 6.588-4.39 4.39a.5.5 0 0 1-.707 0l-2.12-2.12a.5.5 0 0 1 0-.707l4.39-4.39a.5.5 0 0 1 .707 0l2.12 2.12a.5.5 0 0 1 0 .707Z"/></svg>
                    <?php echo $promo['judul']; ?>
                </div>
                <div style="font-size:1.05em;">
                    <?php echo $promo['deskripsi']; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Tambahkan Bootstrap JS agar komponen interaktif seperti carousel berjalan
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'inc/footer.php'; ?>
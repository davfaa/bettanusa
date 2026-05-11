<?php include 'inc/header.php'; ?>

<div class="faq-hero-section py-4 mb-3 position-relative" style="background: linear-gradient(135deg, #3ec6e0 0%, #0e5ba7 100%); overflow: hidden; min-height: 160px;">
    <div class="container text-center position-relative" style="z-index:2;">
        <img src="assets/images/logo.png" alt="Betta Nusantara Logo" style="width:160px;max-width:38vw;height:auto;margin-bottom:14px;">
        <h1 class="display-5 fw-bold mb-1 animate__animated animate__fadeInDown" style="color:#fff; text-shadow:0 2px 12px #0e5ba7;">Frequently Asked Questions (FAQ)</h1>
        <p class="lead animate__animated animate__fadeInUp" style="color:#e0f7fa; max-width:600px; margin:auto; margin-top:2px;">Temukan jawaban atas pertanyaan umum tentang layanan, produk, dan pengalaman berbelanja di Betta Nusantara.</p>
    </div>
    <svg style="position:absolute;bottom:0;left:0;width:100%;height:40px;z-index:1;" viewBox="0 0 1440 40" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#a2d4f7" fill-opacity="1" d="M0,28L60,25C120,22,240,16,360,16C480,16,600,22,720,29C840,36,960,45,1080,42C1200,39,1320,28,1380,21L1440,14L1440,40L1380,40C1320,40,1200,40,1080,40C960,40,840,40,720,40C600,40,480,40,360,40C240,40,120,40,60,40L0,40Z"></path></svg>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
.faq-logo-hero {
    width: 72px;
    height: 72px;
    object-fit: contain;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 2px 12px #a2d4f7;
    border: 2px solid #3ec6e0;
    padding: 8px;
    margin-bottom: 18px;
    display: inline-block;
}
.faq-hero-section {
    min-height: 260px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background-repeat: no-repeat;
    background-size: cover;
}
.faq-accordion-custom .accordion-item {
    border-radius: 16px;
    margin-bottom: 1.2rem;
    box-shadow: 0 2px 16px rgba(62,198,224,0.10);
    border: none;
    overflow: hidden;
}
.faq-accordion-custom .accordion-button {
    background: linear-gradient(90deg, #e0f7fa 0%, #fff 100%);
    color: #0e5ba7;
    font-weight: 600;
    font-size: 1.08rem;
    border: none;
    border-radius: 0;
    box-shadow: none;
    transition: background 0.2s, color 0.2s;
}
.faq-accordion-custom .accordion-button:not(.collapsed) {
    background: linear-gradient(90deg, #3ec6e0 0%, #a2d4f7 100%);
    color: #fff;
}
.faq-accordion-custom .accordion-body {
    background: #f8fafc;
    color: #2d3a4a;
    font-size: 1.07rem;
    line-height: 1.7;
    padding: 1.2rem 1.5rem;
}
.faq-accordion-custom .accordion-button:after {
    filter: brightness(0.7);
}
@media (max-width: 767px) {
    .faq-logo-hero { width: 48px; height: 48px; padding: 4px; }
    .faq-hero-section h1 { font-size: 1.3rem !important; }
    .faq-hero-section .lead { font-size: 1rem !important; }
}
</style>

<div class="container my-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-12">
            <div class="accordion faq-accordion-custom" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq1">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                            Apa itu Betta Nusantara?
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Betta Nusantara adalah toko online yang menyediakan perlengkapan dan ikan cupang (betta fish) premium di Indonesia.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                            Bagaimana cara memesan produk di Betta Nusantara?
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Anda dapat memesan produk melalui halaman <a href="products.php">Products</a> dan mengikuti petunjuk checkout yang tersedia.
                        </div>
                    </div>
                </div>
                 <div class="accordion-item">
                    <h2 class="accordion-header" id="faq3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                            Bagaimana cara menjalin kerjasama produk mitra di Betta Nusantara?
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Anda dapat menghubungi kami melalui WhatsApp di <a href="https://wa.me/6285129781951" target="_blank">+62 8512 9781 951</a>.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq4">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                            Apakah pengiriman tersedia ke seluruh Indonesia?
                        </button>
                    </h2>
                    <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="faq4" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Ya, kami melayani pengiriman ke seluruh wilayah Indonesia dengan jasa ekspedisi terpercaya.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq5">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                            Bagaimana jika produk yang diterima rusak?
                        </button>
                    </h2>
                    <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="faq5" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Silakan hubungi layanan pelanggan kami melalui WhatsApp untuk proses retur atau penggantian produk.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq6">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                            Bagaimana cara menghubungi customer service?
                        </button>
                    </h2>
                    <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="faq6" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Anda dapat menghubungi kami melalui WhatsApp di <a href="https://wa.me/6285129781951" target="_blank">+62 8512 9781 951</a>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-12 text-center">
            <img src="assets/images/any.png" alt="Betta Fish Mini" class="faq-illustration animate__animated animate__fadeInUp" style="max-width:110px;box-shadow:0 2px 16px #a2d4f7;background:#fff;padding:10px;border-radius:16px;">
            <p class="mt-3" style="color:#0e5ba7;font-size:1.1rem;">Masih punya pertanyaan? <a href="https://wa.me/6285129781951" class="fw-bold" style="color:#a80038;">Hubungi kami</a> atau cek <a href="products.php" class="fw-bold" style="color:#3ec6e0;">produk unggulan</a> kami!</p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'inc/footer.php'; ?>

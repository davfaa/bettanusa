<footer class="footer-minimal bg-aquatic text-white pt-4 pb-2 mt-5 position-relative" style="background: linear-gradient(90deg, #0e5ba7 60%, #3ec6e0 100%);">
    <div class="container">
        <div class="row align-items-center g-3 flex-column flex-md-row justify-content-between">
            <div class="col-12 col-md-4 text-center text-md-start mb-2 mb-md-0 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                <img src="assets/images/logo.png" alt="Betta Nusantara Logo" style="height:38px; background:#fff; border-radius:8px; padding:2px;">
                <span class="fw-bold" style="font-size:1.1rem;letter-spacing:0.5px;">Betta Nusantara</span>
            </div>
            <div class="col-12 col-md-5 text-center mb-2 mb-md-0 d-flex flex-wrap justify-content-center align-items-center gap-2 mx-auto" style="min-height:38px;">
                <a href="index.php" class="footer-link px-2">Home</a>
                <span class="footer-sep d-none d-md-inline">|</span>
                <a href="products.php" class="footer-link px-2">Products</a>
                <span class="footer-sep d-none d-md-inline">|</span>
                <a href="about.php" class="footer-link px-2">About</a>
                <span class="footer-sep d-none d-md-inline">|</span>
                <a href="faq.php" class="footer-link px-2">FAQ</a>
                <span class="footer-sep d-none d-md-inline">|</span>
                <a href="https://wa.me/6285129781951" class="footer-link px-2">Contact</a>
            </div>
            <div class="col-12 col-md-3 text-center text-md-end mt-2 mt-md-0 d-flex justify-content-center justify-content-md-end align-items-center gap-2">
                <a href="https://instagram.com/" target="_blank" class="footer-social-minimal" title="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://facebook.com/" target="_blank" class="footer-social-minimal" title="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://wa.me/6285129781951" target="_blank" class="footer-social-minimal" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12 d-flex justify-content-center align-items-center" style="min-height:32px;">
                <small class="footer-copyright text-white-50 text-center" style="letter-spacing:0.02em;font-size:0.98rem;line-height:1.7;">
                    &copy; <?php echo date('Y'); ?> <span class="fw-semibold">BettaNusantara</span>. All rights reserved.
                </small>
            </div>
        </div>
    </div>
</footer>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
.footer-minimal {
    background: linear-gradient(90deg, #0e5ba7 60%, #3ec6e0 100%) !important;
    border-top-left-radius: 18px;
    border-top-right-radius: 18px;
    box-shadow: 0 -2px 16px rgba(14,91,167,0.07);
}
.footer-link {
    color: #e0f7fa;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    transition: color 0.2s;
    padding-left: 0.2rem;
    padding-right: 0.2rem;
    display: inline-block;
}
.footer-link:hover, .footer-link:focus {
    color: #fff;
    text-decoration: underline;
}
.footer-social-minimal {
    color: #e0f7fa;
    font-size: 1.3rem;
    margin: 0 6px;
    transition: color 0.2s, transform 0.2s;
    vertical-align: middle;
}
.footer-social-minimal:hover, .footer-social-minimal:focus {
    color: #fff;
    transform: scale(1.18);
}
.footer-sep {
    color: #e0f7fa;
    opacity: 0.5;
    font-size: 1.1em;
    margin: 0 2px;
    user-select: none;
}
.footer-copyright {
    margin: 0 auto;
    padding: 0.2rem 0;
    display: block;
    width: 100%;
    font-size: 0.98rem;
    color: #e0f7fa;
    opacity: 0.7;
    letter-spacing: 0.02em;
}
@media (max-width: 767px) {
    .footer-minimal .row { flex-direction: column !important; }
    .footer-link, .footer-social-minimal { font-size: 1.08rem; }
    .footer-sep { display: none !important; }
    .footer-link { margin-bottom: 2px; }
    .footer-copyright { font-size: 0.95rem; }
}
</style>
</body>
</html>
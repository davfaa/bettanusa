<?php include 'inc/header.php'; ?>
<?php include 'config/database.php'; ?>

<!-- Hero Section Products -->
<div class="hero-section-products py-5 mb-4 position-relative" style="background: linear-gradient(135deg, #3ec6e0 0%, #0e5ba7 100%); overflow: hidden;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown hero-title-gradient">
            Produk Kita
        </h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp" style="font-size:1.18rem; color:#e0f7fa; max-width:600px; margin:auto;">
            Temukan koleksi produk <span style="color:#fff;font-weight:600;">betta fish</span> terbaik, vitamin, aksesoris, dan kebutuhan akuarium lainnya di Betta Nusantara.
        </p>
    </div>
    <!-- Decorative Bubbles -->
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
.hero-section-products {
    min-height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background-repeat: no-repeat;
    background-size: cover;
}
.hero-title-gradient {
    background: linear-gradient(90deg, #fff 60%, #a2d4f7 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #0e5ba7;
}
@supports not (-webkit-background-clip: text) {
    .hero-title-gradient {
        color: #0e5ba7;
        background: none;
    }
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
    .hero-section-products h1 { font-size: 1.5rem !important; }
    .hero-section-products .lead { font-size: 1rem !important; }
}
</style>

<!-- Tangkap input pencarian -->
<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// --- PAGINATION SETUP ---
$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;
// --- END PAGINATION SETUP ---

// Tambahkan kategori vitamin
$categoryList = ['food','ikan hias','aksesoris','vitamin', 'Endemik Indonesia'];

// Query dengan filter kategori dan endemik
$query = "SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?)";
$params = ["%$search%", "%$search%"];
if ($category && in_array($category, $categoryList)) {
    if ($category === 'endemik') {
        // Filter produk endemik indonesia
        $query .= " AND (description LIKE ? OR name LIKE ?)";
        $params[] = '%endemik indonesia%';
        $params[] = '%endemik indonesia%';
    } else {
        $query .= " AND category = ?";
        $params[] = $category;
    }
}
$query_count = $query; // Simpan query untuk count
$query .= " ORDER BY price ASC LIMIT $per_page OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);

// Hitung total produk untuk pagination
$stmt_count = $pdo->prepare(str_replace('SELECT *', 'SELECT COUNT(*) as total', $query_count));
$stmt_count->execute($params);
$total_produk = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
$total_page = ceil($total_produk / $per_page);
?>

<div class="container my-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 mb-2 mb-md-0">
            <h3 class="fw-bold" style="color:#0e5ba7;letter-spacing:0.02em;">Katalog Produk Betta Nusantara</h3>
        </div>
        <div class="col-md-6 text-md-end">
            <form class="d-flex flex-wrap gap-2 justify-content-end" method="get">
                <div class="input-group me-2" style="max-width:220px;">
                    <input class="form-control" name="search" type="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>" style="border-radius:30px 0 0 30px;">
                    <button class="btn btn-maroon" type="submit" title="Cari" style="border-radius:0 30px 30px 0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.242 1.106a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
                        </svg>
                    </button>
                </div>
                <div style="min-width:160px;">
                    <select class="form-select" name="category" style="border-radius:30px;">
                        <option value="">Semua Kategori</option>
                        <option value="food" <?php if($category=='food') echo 'selected'; ?>>Food</option>
                        <option value="ikan hias" <?php if($category=='ikan hias') echo 'selected'; ?>>Ikan Hias</option>
                        <option value="aksesoris" <?php if($category=='aksesoris') echo 'selected'; ?>>Aksesoris</option>
                        <option value="vitamin" <?php if($category=='vitamin') echo 'selected'; ?>>Vitamin</option>
                        <option value="Endemik Indonesia" <?php if($category=='Endemik Indonesia') echo 'selected'; ?>>Endemik Indonesia</option>
                    </select>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <?php
        $hasProduct = false;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hasProduct = true;
            echo '<div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <img src="assets/images/' . $row['image'] . '" class="card-img-top" alt="' . $row['name'] . '">
                    <div class="card-body">
                        <h5 class="card-title">' . $row['name'] . '</h5>
                        <p class="card-text text-muted">' . substr($row['description'], 0, 60) . '...</p>
                        <p class="card-text fw-bold">Rp. ' . number_format($row['price']) . '</p>
                        <p class="card-text"><span class="badge bg-info text-dark">Stok: ' . $row['stock'] . '</span></p>
                    </div>
                    <div class="card-footer bg-white">
                        <button class="btn btn-sm btn-maroon w-100" data-bs-toggle="modal" data-bs-target="#productModal' . $row['id'] . '">View Details</button>
                    </div>
                </div>
            </div>';
            // Modal for product details (floating, large size, with order message)
            echo '<div class="modal fade" id="productModal' . $row['id'] . '" tabindex="-1" aria-labelledby="productModalLabel' . $row['id'] . '" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- Ubah modal-sm menjadi modal-lg -->
                    <div class="modal-content" style="border-radius:18px; box-shadow:0 8px 32px rgba(30,80,120,0.18);">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title" id="productModalLabel' . $row['id'] . '" style="font-weight:700;">' . $row['name'] . '</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body pt-0">
                            <img src="assets/images/' . $row['image'] . '" class="img-fluid rounded mb-2 d-block mx-auto" alt="' . $row['name'] . '" style="max-height:260px;object-fit:cover;">
                            <p class="mb-1"><strong>Price:</strong> Rp. ' . number_format($row['price']) . '</p>
                            <p class="mb-1"><strong>Description:</strong> ' . $row['description'] . '</p>
                            <p class="mb-1"><span class="badge bg-info text-dark">Stok: ' . $row['stock'] . '</span></p>
                            <div class="alert alert-info mt-3 mb-1 p-2 text-center" style="font-size:0.98rem;">
                                Interested? <br>Order this product via 
                                <a href="mailto:info@marooncompany.com?subject=Order%20' . rawurlencode($row['name']) . '" class="text-primary fw-bold"></a> or 
                                <a href="https://wa.me/6285129781951?text=' . rawurlencode(
                                    "Formulir Pemesanan Ikan Cupang\n\n" .
                                    "Terima kasih telah mempercayakan pembelian ikan cupang Anda kepada kami. Untuk memproses pesanan dengan cepat dan akurat, silakan isi data berikut dengan lengkap:\n\n" .
                                    "Nama Pemesan: \n" .
                                    "Alamat tujuan: \n" .
                                    "Jenis dan Jumlah Ikan yang Dipesan: ( " . $row['name'] . ")\n" .
                                    "Metode Pembayaran: \n" .
                                    "Catatan Khusus (jika ada):\n"
                                ) . '" target="_blank" class="text-success fw-bold">WhatsApp</a>!
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary btn-sm w-100" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>';
        }
        if (!$hasProduct) {
            echo '<div class="col-12 text-center text-muted">Produk tidak ditemukan.</div>';
        }
        ?>
    </div>
    <!-- PAGINATION NAVIGATION -->
    <?php if ($total_page > 1): ?>
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
          <li class="page-item"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page-1])); ?>">&laquo; Prev</a></li>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $total_page; $i++): ?>
          <li class="page-item <?php if($i==$page) echo 'active'; ?>">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>
        <?php if ($page < $total_page): ?>
          <li class="page-item"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page+1])); ?>">Next &raquo;</a></li>
        <?php endif; ?>
      </ul>
    </nav>
    <?php endif; ?>
    <!-- END PAGINATION NAVIGATION -->
</div>

<?php include 'inc/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
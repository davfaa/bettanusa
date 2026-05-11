<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}
require_once '../config/database.php';

// Handle Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    if ($image) {
        move_uploaded_file($image_tmp, "../assets/images/" . $image);
    }
    // Batasi featured hanya 4 produk, jika sudah 4, un-feature produk featured tertua
    $stmt = $pdo->query("SELECT id FROM products WHERE is_featured = 1 ORDER BY id ASC");
    $featured_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (count($featured_ids) >= 4) {
        $oldest_id = $featured_ids[0];
        $pdo->prepare("UPDATE products SET is_featured = 0 WHERE id = ?")->execute([$oldest_id]);
    }
    // Produk baru jadi featured
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, stock, is_featured) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->execute([$name, $description, $price, $image, $category, $stock]);
    header('Location: admin_dashboard.php');
    exit;
}

// Handle Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_dashboard.php');
    exit;
}

// Handle Edit Product
if (isset($_POST['edit_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    if ($image) {
        move_uploaded_file($image_tmp, "../assets/images/" . $image);
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category=?, stock=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $image, $category, $stock, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, stock=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $category, $stock, $id]);
    }
    header('Location: admin_dashboard.php');
    exit;
}

// Handle Add Stock
if (isset($_POST['add_stock'])) {
    $id = $_POST['product_id'];
    $add_stock = (int)$_POST['add_stock_amount'];
    $stmt = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
    $stmt->execute([$add_stock, $id]);
    header('Location: admin_dashboard.php');
    exit;
}

// Handle Add Testimonial
if (isset($_POST['add_testimonial'])) {
    $t_name = $_POST['t_name'];
    $t_city = $_POST['t_city'];
    $t_message = $_POST['t_message'];
    $t_rating = isset($_POST['t_rating']) ? (int)$_POST['t_rating'] : 5;
    $t_photo = $_FILES['t_photo']['name'];
    $t_photo_tmp = $_FILES['t_photo']['tmp_name'];
    if ($t_photo) {
        move_uploaded_file($t_photo_tmp, "../assets/images/" . $t_photo);
    }
    $stmt = $pdo->prepare("INSERT INTO testimonials (name, city, photo, message, rating) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$t_name, $t_city, $t_photo, $t_message, $t_rating]);
    header('Location: admin_dashboard.php');
    exit;
}
// Handle Delete Testimonial
if (isset($_GET['delete_testimonial'])) {
    $id = $_GET['delete_testimonial'];
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_dashboard.php');
    exit;
}

// --- PAGINATION SETUP ---
$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;
// --- END PAGINATION SETUP ---

// Fetch products
$stmt_count = $pdo->query("SELECT COUNT(*) as total FROM products");
$total_produk = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
$total_page = ceil($total_produk / $per_page);
$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT $per_page OFFSET $offset");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch product for edit
$edit_product = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $edit_product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch testimonials
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color:#0e5ba7;">Dashboard Produk</h2>
        <a href="admin_logout.php" class="btn btn-danger">Logout</a>
    </div>
    <!-- Add/Edit Product Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3"><?= $edit_product ? 'Edit Produk' : 'Tambah Produk' ?></h5>
            <form method="post" enctype="multipart/form-data">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="id" value="<?= $edit_product['id'] ?>">
                <?php endif; ?>
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="Nama Produk" value="<?= $edit_product['name'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="food" <?= (isset($edit_product['category']) && $edit_product['category']=='food') ? 'selected' : '' ?>>Food</option>
                            <option value="ikan hias" <?= (isset($edit_product['category']) && $edit_product['category']=='ikan hias') ? 'selected' : '' ?>>Ikan Hias</option>
                            <option value="aksesoris" <?= (isset($edit_product['category']) && $edit_product['category']=='aksesoris') ? 'selected' : '' ?>>Aksesoris</option>
                            <option value="vitamin" <?= (isset($edit_product['category']) && $edit_product['category']=='vitamin') ? 'selected' : '' ?>>Vitamin</option>
                            <option value="Endemik Indonesia" <?= (isset($edit_product['category']) && $edit_product['category']=='Endemik Indonesia') ? 'selected' : '' ?>>Endemik Indonesia</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="price" class="form-control" placeholder="Harga" value="<?= $edit_product['price'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="stock" class="form-control" placeholder="Stok" value="<?= $edit_product['stock'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="file" name="image" class="form-control" <?= $edit_product ? '' : 'required' ?> accept="image/*">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <textarea name="description" class="form-control" placeholder="Deskripsi" required><?= $edit_product['description'] ?? '' ?></textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <?php if ($edit_product): ?>
                        <button type="submit" name="edit_product" class="btn btn-warning">Update</button>
                        <a href="admin_dashboard.php" class="btn btn-secondary">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="add_product" class="btn btn-primary">Tambah</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    <!-- Product Table -->
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">Daftar Produk</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-info">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Gambar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="8" class="text-center text-muted">Produk tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td>Rp. <?= number_format($p['price']) ?></td>
                            <td>
                                <?= $p['stock'] ?>
                                <form method="post" class="d-inline-block ms-2" style="width:110px;">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <input type="number" name="add_stock_amount" min="1" class="form-control form-control-sm d-inline-block" style="width:50px;display:inline-block;" placeholder="+" required>
                                    <button type="submit" name="add_stock" class="btn btn-success btn-sm">+</button>
                                </form>
                            </td>
                            <td><?php if ($p['image']): ?><img src="../assets/images/<?= htmlspecialchars($p['image']) ?>" width="60"/><?php endif; ?></td>
                            <td><?= htmlspecialchars($p['description']) ?></td>
                            <td>
                                <a href="admin_dashboard.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="admin_dashboard.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                                <button type="button" class="btn btn-sm btn-info text-white view-details-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#detailsModal"
                                    data-id="<?= $p['id'] ?>"
                                    data-name="<?= htmlspecialchars($p['name']) ?>"
                                    data-category="<?= htmlspecialchars($p['category']) ?>"
                                    data-price="<?= number_format($p['price']) ?>"
                                    data-stock="<?= $p['stock'] ?>"
                                    data-image="<?= htmlspecialchars($p['image']) ?>"
                                    data-description="<?= htmlspecialchars($p['description']) ?>">
                                    View Details
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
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
    </div>
    <!-- Modal for Product Details -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="detailsModalLabel">Detail Produk</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-4 text-center">
                <img id="modalProductImage" src="" alt="Gambar Produk" class="img-fluid rounded mb-3" style="max-height:200px;">
              </div>
              <div class="col-md-8">
                <h4 id="modalProductName"></h4>
                <p><strong>Kategori:</strong> <span id="modalProductCategory"></span></p>
                <p><strong>Harga:</strong> Rp. <span id="modalProductPrice"></span></p>
                <p><strong>Stok:</strong> <span id="modalProductStock"></span></p>
                <p><strong>Deskripsi:</strong></p>
                <p id="modalProductDescription"></p>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Testimonial Form & List -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Tambah Testimoni Pelanggan</h5>
            <form method="post" enctype="multipart/form-data" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="text" name="t_name" class="form-control" placeholder="Nama Pelanggan" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="t_city" class="form-control" placeholder="Kota" required>
                    </div>
                    <div class="col-md-2">
                        <input type="file" name="t_photo" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="t_message" class="form-control" placeholder="Pesan Testimoni" required>
                    </div>
                    <div class="col-md-2">
                        <select name="t_rating" class="form-select" required>
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★☆ (4)</option>
                            <option value="3">★★★☆☆ (3)</option>
                            <option value="2">★★☆☆☆ (2)</option>
                            <option value="1">★☆☆☆☆ (1)</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" name="add_testimonial" class="btn btn-primary">Tambah Testimoni</button>
                </div>
            </form>
            <h6 class="mb-2">Daftar Testimoni</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Kota</th>
                            <th>Pesan</th>
                            <th>Rating</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($testimonials as $t): ?>
                        <tr>
                            <td><?php if ($t['photo']): ?><img src="../assets/images/<?= htmlspecialchars($t['photo']) ?>" width="48" class="rounded-circle"/><?php endif; ?></td>
                            <td><?= htmlspecialchars($t['name']) ?></td>
                            <td><?= htmlspecialchars($t['city']) ?></td>
                            <td><?= htmlspecialchars($t['message']) ?></td>
                            <td><?php
                                $stars = isset($t['rating']) ? intval($t['rating']) : 5;
                                for ($i=1; $i<=5; $i++) {
                                    echo $i <= $stars ? '★' : '☆';
                                }
                            ?></td>
                            <td><?= date('d-m-Y', strtotime($t['created_at'])) ?></td>
                            <td><a href="admin_dashboard.php?delete_testimonial=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus testimoni ini?')">Hapus</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.view-details-btn').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        // Isi data modal
        document.getElementById('modalProductName').textContent = btn.getAttribute('data-name') || '-';
        document.getElementById('modalProductCategory').textContent = btn.getAttribute('data-category') || '-';
        document.getElementById('modalProductPrice').textContent = btn.getAttribute('data-price') || '-';
        document.getElementById('modalProductStock').textContent = btn.getAttribute('data-stock') || '-';
        document.getElementById('modalProductDescription').textContent = btn.getAttribute('data-description') || '-';
        var img = btn.getAttribute('data-image');
        var modalProductImage = document.getElementById('modalProductImage');
        if (img && img !== 'null' && img !== 'undefined') {
          modalProductImage.src = '../assets/images/' + img;
          modalProductImage.style.display = '';
        } else {
          modalProductImage.src = '';
          modalProductImage.style.display = 'none';
        }
        // Fallback: buka modal manual jika data-bs-toggle gagal
        var modalEl = document.getElementById('detailsModal');
        if (window.bootstrap && modalEl) {
          var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
          modal.show();
        }
      });
    });
    </script>
</div>
</body>
</html>

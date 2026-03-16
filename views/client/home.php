<div id="carouselExample" class="carousel slide"data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/image/ban1.webp" class="d-block w-100" alt="..." height="400">
    </div>
    <div class="carousel-item">
      <img src="assets/image/ban2.webp" class="d-block w-100" alt="..."height="400">
    </div>
    <div class="carousel-item">
      <img src="assets/image/ban3.webp" class="d-block w-100" alt="..."height="400">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<div class="mb-2 mt-5">
<h1>Sản phẩm nổi bật</h1>
</div>
<div class="row featured-products">
  <?php if(!empty($featuredProducts)): ?>
    <?php foreach($featuredProducts as $p): ?>
      <div class="col-6 col-md-3 mb-4">
        <div class="card h-100 product-card">
            <div class="card-image-wrap bg-white">
              <img src="<?= BASE_URL . ltrim($p['image'], '/') ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
            </div>
            <div class="card-body d-flex flex-column bg-white">
              <h6 class="card-title mb-2"><?= $p['name'] ?></h6>
              <p class="card-text text-danger fw-bold mb-3 price"><?= number_format($p['price']) ?> VNĐ</p>
              <a href="<?= BASE_URL ?>?action=client-detail-products&id=<?= $p['id'] ?>" class="btn btn-primary mt-auto btn-sm w-100">Xem chi tiết</a>
            </div>
          </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Chưa có sản phẩm nổi bật.</p>
  <?php endif; ?>
</div>
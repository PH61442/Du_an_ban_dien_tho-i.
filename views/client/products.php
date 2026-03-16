<div class="container">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-3">
            <form class="border p-3"action="<?=BASE_URL?>" method="GET">
                <input type="hidden" name="action" value="client-list-products">
                <h4>Tìm kiếm sản phẩm</h4>
                <input type="text" class="form-control" placeholder="Search...." name="search_name">
                <button class="btn btn-sm btn-primary mt-2">Tìm kiếm</button>
            </form>
            <div class="mt-5 border p-3">
                 <h4>Lọc theo danh mục</h4>
                    <div class="list-group">
                        <?php foreach($listCategory as $value):?>
                            <a href="<?=BASE_URL?>?action=client-list-products&search_category=<?= $value['id']?>" class="list-group-item list-group-item-action active" aria-current="true">
                            <?=$value['name'] ?>
                            </a>
                        <?php endforeach;?>
                    </div>
            </div>
          <div class="mt-5 border p-3">
                <h4>Lọc theo giá</h4>
                <form action="">
                    <input type="hidden" name="action" value="client-list-products">

                    <div class ="mb-2">
                        <input type="text" class="form-control" placeholder="Từ...." name ="search_min_price">
                    </div>
                    <div class ="mb-2">
                        <input type="text" class="form-control" placeholder="Đến...." name="search_max_price">
                    </div>
                    <button class="btn btn-sm btn-success">Lọc</button>
                </form>
          </div>
            
        </div>

        <!-- Nội dung chính -->
        <div class="col-9">
          

            <div class="row g-3"> <!-- g-3 là khoảng cách giữa các cột -->
                <?php foreach ($listProduct as $value): ?>
                    <div class="col-md-4"> <!-- mỗi cột chiếm 4/12 -->
                        <div class="card h-100">
                          <div class="p-4"><img src="<?= $value['image'] ?>" class="card-img-top" alt="..."width="300" height="200"></div>
                            <div class="card-body">
                                <h5 class="card-title"><?= $value['name'] ?></h5>
                                <p class="card-text"><?= number_format($value['price']) ?>VNĐ</p>
                                <a href="<?=BASE_URL?>?action=client-detail-products&id=<?=$value['id']?>" class="btn btn-primary">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

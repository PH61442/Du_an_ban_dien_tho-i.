<div class="container">
    <div class="row">
        <div class="col-3">
            <div class="p-3">
                <img src="<?=$data['image']?>" alt="">
            </div>
        </div>
        <div class="col-9">
            <div class="p-3">
                <h2>Tên sản phẩm : <?=$data['name']?></h2>
                <h6>Danh mục : <?=$data['categoryName']?></h6>
                <p>
                    Giá : <?= number_format($data['price'])?>VNĐ
                </p>
                <p> 
                    <small>Số lượng còn : <?=$data['quantity']?></small>
                </p>
                <hr>
                <form class="mt-5 d-flex align-items-center" action="<?=BASE_URL?>" methodd="GET">
                    <input type="hidden" name="action" value="client-add-to-cart">
                    <input type="hidden" name ="id" value="<?=$data['id']?>">
                    <div class="me-4" width="50">
                        <input type="number" class="form-control" value="1" min="1" max="<?=$data['quantity']?>" name ="quantity">
                    </div>
                    <?php if(isset($_SESSION['userLogin'])): ?>
                            <button type="submit"class=" btn btn-danger">Thêm vào giỏ hàng</button>
                        <?php else: ?>
                          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalLogin">Thêm vào giỏ hàng</button>
                          
                
                      <?php endif; ?>
                        </form>

            </div>
        </div>
    </div>
    <div class="row">
                <div class="col-12">
                    <div class="p-3">
                        <h3>Mô tả sản phẩm</h3>
                        <p><?=$data['description']?></p>
                    </div>
                    <div class="p-3">
                        <h1>Sản phẩm cùng loại</h1>
                        <div class="col-9">
                

                    <div class="row g-3"> <!-- g-3 là khoảng cách giữa các cột -->
                        <?php foreach ($listOtherProduct as $value): ?>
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
    </div>
</div>

<div class="modal fade" id="modalLogin" tabindex="-1" aria-labelledby="modalLoginLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Thông báo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
    <p>Bạn chưa đăng nhập!Vui lòng đăng nhập để mua sản phẩm</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <a href="<?=BASE_URL?>?action=login" class="btn btn-primary">Đăng nhập<a>
      </div>
    </div>
  </div>
</div>
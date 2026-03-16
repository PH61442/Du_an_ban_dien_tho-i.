<div class="container">
    <div class="row">
        <div class="col-9">
            <div class="p-4">
                <table class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>

                        </tr>
                    </thead>
                    <tbody>
                            <?php $tongtien= 0; ?>
                        <?php if(!empty($cartUserProduct)): ?>
                    
                        <?php foreach($cartUserProduct as $value):?>
                            
                            <tr>
                                <td>
                                    <a class="btn btn-sm btn-danger" onclick="return confirm('Bạn có muốn xóa sản phẩm này không?')"  href="<?= BASE_URL ?>?action=client-delete-cart-detail&idCartDetail=<?= $value['id'] ?>">
                                    Xóa
                                    </a>
                                    
                                </td>
                                <td>
                                    <div class="d-flex items-center justify-between">
                                        <img src="<?=$value['image'] ?>" alt="" width="100">
                                        <div>
                                            <a 
                                            target="_blank"
                                            href="<?=BASE_URL?>?action=client-detail-products&id=<?=$value['product_id']?>">
                                                  <h5><?= $value['name']?></h5>
                                            </a>
                                            <small>Số lượng: <?=$value['productQuantity']?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?=number_format($value['price'])?>VNĐ</td>
                                <td>
                                    <div class="input-group mb-3">
                                        <a class="btn btn-secondary" href="<?=BASE_URL?>?action=client-minus-cart-detail&idCartDetail=<?= $value['id'] ?>">-</a>
                                        <input type="text" class="form-control" value="<?=$value['quantity']?>" disabled>
                                        <a class="btn btn-secondary" href="<?=BASE_URL?>?action=client-plus-cart-detail&idCartDetail=<?= $value['id'] ?>">+</a>
                                    </div>
                                </td>
                                <td>
                                    <?php $thanhtien =intval($value['price']) * intval($value['quantity']);
                                    echo number_format($thanhtien);
                                    $tongtien += $thanhtien;
                                    ?>VNĐ
                                </td>

                            </tr>
                            
                            
                        <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">Không có sản phẩm</td>
                            </tr>
                            <?php endif; ?>
                    </tbody>
                </table>
                <div class="d-flex justify-content-between">
                    <div class="p-4">
                        <a href="<?=BASE_URL?>?action=client-list-products">Tiếp tục xem</a>
                    </div>
                    <button class="btn btn-warning">Cập nhật</button>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-4 d-flex justify-content-between">
                <p>Tổng tiền:</p>
                <span class="text-danger">
                    <?= number_format($tongtien)?>VNĐ
                </span>
                
            </div>
             <?php if(!empty($cartUserProduct)): ?>
                <div class="d-flex d-flex justify-content-end">
                        <a class="btn btn-warning" href="<?=BASE_URL?>?action=client-pay">Thanh toán</a>
                </div>
             <?php endif; ?>   
        </div>
    </div>
</div>
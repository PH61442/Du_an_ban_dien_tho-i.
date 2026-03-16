<div class="container">
    <div class="row">
        <div class="col-12">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Người nhận</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orderData as $key => $value):?>
                            <tr>
                                <td><?= $key +1?></td>
                                <td>
                                    <p><?= $value['receiver_name']?>-<?= $value['receiver_email']?></p>
                                    <small><?= $value['receiver_phone']?></small><br>
                                    <small><?= $value['receiver_address']?></small>
                               </td>
                               <td>
                                <?=date("d/m/Y", strtotime($value['date']));?>
                                </td>
                                <td><?=number_format($value['total_money'])?>VNĐ</td>
                                    <td>
                                        <?php if($value['status'] == "pending"): ?>
                                            <span class="badge text-bg-warning">Đang chờ</span>
                                            <?php elseif($value['status'] == "processing"):?>
                                            <span class="badge text-bg-info">Đang xử lý</span>
                                            <?php elseif($value['status'] == "delivered"):?>
                                            <span class="badge text-bg-primary">Đã giao hàng</span>
                                            <?php elseif($value['status'] == "completed"):?>
                                            <span class="badge text-bg-success"> Hoàn thành</span>
                                                <?php endif; ?>
                                    </td>
                            </tr>
                            <tr>
                                <td colspan="5">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>#</th>
                                                <th>Sản phẩm</th>
                                                <th>Giá</th>
                                                <th>Số lượng</th>
                                                <th>Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($value['order_detail'] as $key2=>$value2):?>
                                                <tr>
                                                    <td></td>
                                                    <td><?=$key2 +1?></td>
                                                    <td>
                                                        <div class="d-flex items-center justify-between">
                                                                <img src="<?=$value2['image'] ?>" alt="" width="100">
                                                            <div>
                                                                <a 
                                                                target="_blank"
                                                                href="<?=BASE_URL?>?action=client-detail-products&id=<?=$value2['product_id']?>">
                                                                    <h5><?= $value2['product_name']?></h5>
                                                                </a>
                                    
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?=number_format($value2['product_price'])?>VNĐ
                                                    </td>
                                                    <td>
                                                        <?=number_format($value2['quantity']) ?>
                                                    </td>
                                                    <td>
                                                        <?=number_format(intval($value2['product_price'] *$value2['quantity']))?>VNĐ
                                                    </td>

                                                </tr>
                                                <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>
</div>
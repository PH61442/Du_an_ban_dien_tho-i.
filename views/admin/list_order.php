<div class="container">
    <div class="row">
        <div class="col-3">
        <?php include "views/admin/sidebar.php"?>
        </div>
        <div class="col-9">
            <!-- Nội dung chính -->
             <table class="table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt </th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                   <?php foreach($orderData as $key => $value):?>
                    <tr>
                        <td><?= $key + 1?></td>
                        <td>
                                        <p><?= $value['receiver_name']?>-<?= $value['receiver_email']?></p>
                                        <small><?= $value['receiver_phone']?></small><br>
                                        <small><?= $value['receiver_address']?></small>
                        </td>
                        <td>
                            <?=number_format($value['total_money'])?>VNĐ
                        </td>
                        <td>
                                <?=date("d/m/Y", strtotime($value['date']));?>
                        </td>
                            <td width="200">
                                <form action="<?=BASE_URL?>?action=admin-update-order&id=<?=$value['id']?>" method="POST">

                                <?php 
                                    // Thứ tự trạng thái
                                    $statusOrder = [
                                        "pending"     => 1, // Đang chờ
                                        "processing"  => 2, // Đang xử lý
                                        "delivered"   => 3, // Đã giao hàng
                                        "completed"   => 4  // Hoàn thành
                                    ];

                                    // Tên tiếng Việt
                                    $statusLabel = [
                                        "pending"     => "Đang chờ",
                                        "processing"  => "Đang xử lý",
                                        "delivered"   => "Đã giao hàng",
                                        "completed"   => "Hoàn thành"
                                    ];
                                ?>

                                <select name="status" class="form-control" onchange="this.form.submit()">
                                    <?php foreach ($statusOrder as $status => $level): ?>
                                        <?php if ($level >= $statusOrder[$value['status']]): ?>
                                            <option value="<?= $status ?>"
                                                <?= $value['status'] == $status ? "selected" : "" ?>>
                                                <?= $statusLabel[$status] ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>

                                </form>
                            </td>

                        <td>
                            <a href="<?= BASE_URL?>?action=admin-detail-order&id=<?=$value['id']?>">Chi tiết</a>
                        </td>
                    </tr>
                    <?php endforeach;?>
                </tbody>
             </table>
        </div>
    </div>
</div>
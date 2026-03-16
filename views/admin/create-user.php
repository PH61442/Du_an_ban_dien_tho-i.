<div class="container">
    <div class="row">
        <div class="col-3">
        <?php include "views/admin/sidebar.php"?>
        </div>
        <div class="col-9">
            <!-- Nội dung chính -->
          <form action="<?=BASE_URL?>?action=admin-create-users" method="post">
            <div class="mb-4">
                <label for="">Tên người dùng</label>
                <input type="text" class="form-control" name="name">
            </div>
              <div class="mb-4">
                <label for="">Email người dùng</label>
                <input type="text" class="form-control" name="email">
            </div>
              <div class="mb-4">
                <label for="">Password người dùng</label>
                <input type="password" class="form-control" name="password">
            </div>
              <div class="mb-4">
                <label for="">Số điện thoại người dùng</label>
                <input type="text" class="form-control" name="phone">
            </div>
              <div class="mb-4">
                <label for="">Địa chỉ người dùng</label>
                <input type="text" class="form-control" name="address">
            </div>
              <div class="mb-4">
                <label for="">Vai người dùng</label>
               <select name="role" id="form-control">
                <option value="0">User</option>
                <option value="1">Admin</option>
               </select>
            </div>
            <button class="btn btn-primary btn-sm">Thêm mới người dùng</button>
          </form>
        </div> 
    </div>
</div>
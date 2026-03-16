<?php

class HomeController
{
  private function ensureLoggedIn()
  {
    if (empty($_SESSION['userLogin'])) {
      $_SESSION['error'][] = "Vui lòng đăng nhập để thực hiện thao tác này";
      header("Location:" . BASE_URL . "?action=login");
      exit();
    }
  }
    public function index() 
    {
      $product = new Product();
      $allProducts = $product->getList();
      $featuredProducts = array_slice($allProducts, 0, 8);

      $title = " Trang chủ";
      $view ="client/home";
      require_once PATH_VIEW . 'main.php';
    }

    public function login()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method == 'POST') {
                $user = new User();
                $check = $user->checkLogin( $_POST['email'],  $_POST['password']);
         if($check){
                $_SESSION['success'][] = "Đăng nhập thành công!";
                // Thông tin user đã đăng nhập
                  $_SESSION['userLogin'] = [
                    'id'=>$check['id'],
                    'name'=>$check['name'],
                    'role'=>$check['role'],

                  ];
                  if($check['role'] == '1'){
                    header("Location:" . BASE_URL."?action=admin-dashboard" );
                    exit();
                  }
                    header("Location:" . BASE_URL );
                    exit();

         }else{
                $_SESSION['error'][] = "Đăng nhập thất bại";
                header("Location:" . BASE_URL . "?action=login");
                exit();
         }

        }

        $title = "Trang đăng nhập";
        $view = "login";
        require_once PATH_VIEW . 'main.php';
    }
    public function register()
  {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'POST') {
        // Kiểm tra password
        if ($_POST['password'] != $_POST['confirm']) {
            $_SESSION['error'][] = "Mật khẩu xác nhận không khớp";
            header("Location:" . BASE_URL . "?action=register");
            exit();
        }

        $user = new User();
        $check = $user->findByEmail($_POST['email']);

        // Kiểm tra email tồn tại
        if ($check) {
            $_SESSION['error'][] = "Email đã tồn tại";
            header("Location:" . BASE_URL . "?action=register");
            exit();
        }

        // Tiến hành đăng ký
        $user->register(
            $_POST['name'],
            $_POST['email'],
            $_POST['password'],
            $_POST['phone'],
            $_POST['address']
        );

        $_SESSION['success'][] = "Đăng ký thành công!";
        header("Location:" . BASE_URL . "?action=login");
        exit();
    }

    // GET request
    $title = "Trang đăng ký";
    $view = "register";
    require_once PATH_VIEW . 'main.php';
}
public function logout()
{
        unset($_SESSION['userLogin']);
        $_SESSION['success'][] = "Đăng xuất thành công!";
            header("Location:" . BASE_URL . "?action=login");
            exit();
}
public function clientProducts(){
    $product = new Product();
     $search=[
            'search_name'=>"",
            'search_category'=>"",
            'search_min_price'=>"",
             'search_max_price'=>"",
     ];
    if(isset($_GET['search_name'])){
        $search['search_name']=$_GET['search_name'];
        $listProduct=$product->getList($search);

    }else if(isset($_GET['search_category'])){
        $search['search_category']= $_GET['search_category'];
         $listProduct=$product->getList($search);
    }elseif(isset($_GET['search_min_price']) && isset($_GET['search_max_price'])){
             $search['search_min_price']= $_GET['search_min_price'];
            $search['search_max_price']= $_GET['search_max_price'];
            $listProduct=$product->getList($search);


    }else{
         $listProduct=$product->getList($search);
    }

   
    
    $category = new Category();
    $listCategory=$category->getList();

      $title = " Trang sản phẩm";
        $view ="client/products";
        require_once PATH_VIEW . 'main.php';
}
   public function detailProducts(){
    $product = new Product();
    $data=$product->getOne($_GET['id']);
    $listOtherProduct=$product->getOther($data);

         $title = " Trang chi tiết sản phẩm";
        $view ="client/detail-products";
        require_once PATH_VIEW . 'main.php';

   }
   public function addtoCart(){
      $this->ensureLoggedIn();
       $product = new Product();
        $data=$product->getOne($_GET['id']);
        $quantity=$_GET['quantity'];
        // Logic check số lượng
        if($quantity <1 || $quantity > $data['quantity']){
            $_SESSION['error'][] = "Số lượng sản phẩm không phù hợp";
            header("Location:" .BASE_URL. "?action=client-detail-products&id=".$_GET['id']);
            exit();
        }  
        $cart = new Cart();
        // Giỏ hàng user
        $cartUser = $cart->findCartByUserId($_SESSION['userLogin']['id']);
          if(!$cartUser){
            $cart->insert($_SESSION['userLogin']['id']);
            $cartUser = $cart->findCartByUserId($_SESSION['userLogin']['id']);

          }
          $cartDetail  = new CartDetail();
          $cartProduct =  $cartDetail->findCartDetailByProduct($cartUser['id'],$_GET['id']);
          if( $cartProduct){
                    // check số lượng tồn trong kho khi update mua sl hàng
                if(($cartProduct['quantity'] + $quantity) >$data['quantity']){
                      $_SESSION['error'][] = "Số lượng sản phẩm không phù hợp";
                      header("Location:" .BASE_URL. "?action=client-detail-products&id=".$_GET['id']);
                         exit();
                }
                 $cartDetail ->update($cartProduct,$cartUser['id'],$_GET['id'],$quantity,$data['quantity'] );
          }else {
            $cartDetail ->insert($cartUser['id'],$_GET['id'],$quantity );
          }
        

            $_SESSION['success'][] = "Mua hàng thành công!Vui lòng kiểm tra giỏ hàng";


            header("Location:" .BASE_URL. "?action=client-detail-products&id=".$_GET['id']);

        // var_dump($cartUser);

    }
    public function viewCart() {
      $this->ensureLoggedIn();
      $cart = new Cart();
      $cartUser = $cart->findCartByUserId($_SESSION['userLogin']['id']);
       $cartUserProduct = false;
       
      if($cartUser){
        $cartDetail = new CartDetail();
        $cartUserProduct=$cartDetail->findCartDetailByCartId($cartUser['id']);


      }

    $title = " Trang Giỏ hàng";
    $view ="client/cart";
    require_once PATH_VIEW . 'main.php';
  }

  public function deleteCart(){
    $this->ensureLoggedIn();
    if(isset($_GET['idCartDetail'])){
      $cartDetail = new CartDetail();
      $cartDetail->delete($_GET['idCartDetail']);
    }
    header("Location:" . BASE_URL ."?action=client-view-cart");
  }
  public function minusCart(){
        $this->ensureLoggedIn();
        $cartDetail = new CartDetail();
        $data = $cartDetail->getOne($_GET['idCartDetail']);
        if(intval($data['quantity']) - 1 <=0){
        $_SESSION['error'][] = "Không được cập nhật sản phẩm dưới 0";
        
        }else{
          $cartDetail->updateCartDetail($_GET['idCartDetail'],intval($data['quantity'] - 1));
        }
          header("Location:" . BASE_URL ."?action=client-view-cart");
                    exit();
    

  }
   public function plusCart(){
    $this->ensureLoggedIn();
    $cartDetail = new CartDetail();
    $data = $cartDetail->getOne($_GET['idCartDetail']);
    if(intval($data['quantity']) + 1 > intval($data['productQuantity'])){
           $_SESSION['error'][] = "Vượt quá số lượng có thể mua";      
    }else{
      $cartDetail->updateCartDetail($_GET['idCartDetail'],intval($data['quantity'] + 1));
    }
        
        header("Location:" . BASE_URL ."?action=client-view-cart");
                exit();
  }
  public function pay(){
      $this->ensureLoggedIn();
     $cart = new Cart();
      $cartUser = $cart->findCartByUserId($_SESSION['userLogin']['id']);
       $cartUserProduct = false;
       
      if($cartUser){
        $cartDetail = new CartDetail();
        $cartUserProduct=$cartDetail->findCartDetailByCartId($cartUser['id']);


      }
      $user = new User();
      $userInfo = $user->getOne($_SESSION['userLogin']['id']);

    $title = " Trang Thanh toán";
    $view ="client/pay";
    require_once PATH_VIEW . 'main.php';
  }
  public function saveOrder(){
      $this->ensureLoggedIn();
     $cart = new Cart();
      $cartUser = $cart->findCartByUserId($_SESSION['userLogin']['id']); // Cart
       $cartUserProduct = false;
       
      if($cartUser){
        $cartDetail = new CartDetail();
        $cartUserProduct=$cartDetail->findCartDetailByCartId($cartUser['id']); // CartDetail


      }
        $user = new User();
      $userInfo = $user->getOne($_SESSION['userLogin']['id']); //Thông tin user mua hàng

      $total_money=0;
      foreach($cartUserProduct as $value){
        $total_money += $value['quantity'] * $value['price'];

      }
      // Lưu order
      $order = new Order();
      $orderId=$order->insert(
      $_SESSION['userLogin']['id'],
      $total_money,
      date('Y-m-d'),
      $_POST['receiver_name'],
      $_POST['receiver_phone'],
      $_POST['receiver_address'],
      $_POST['receiver_email'],
      );
      // Lưu order detail
      $orderDetail = new OrderDetail();
       foreach($cartUserProduct as $value){
      $orderDetail->insert(
        $value['product_id'],
          $value['quantity'],
          $orderId,
          $value['name'],
          $value['price'],
      );}
              // Xóa giỏ  hàng
        foreach($cartUserProduct as $value){
          $cartDetail->delete($value['id']);

        }
          $cart->delete($cartUser['id']);
          $_SESSION['success'][] = "Đăng hàng thành công!";

          header("Location:" . BASE_URL);
          exit();
  }
  public function viewOrder(){
    $order = new Order();
    $orderData = $order->findOrderByUserId($_SESSION['userLogin']['id']);

    $orderDetail = new OrderDetail();
    foreach($orderData as $key=> $value){
        $orderDetailData=$orderDetail->findOrderDetailByOrderId($value['id']);
        $orderData[$key]['order_detail'] = $orderDetailData;

    }
   
    $title = " Trang đơn hàng";
    $view ="client/order";
    require_once PATH_VIEW . 'main.php';


  }
 

}
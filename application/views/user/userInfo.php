<?php require(__DIR__.'/layouts/header.php'); ?>    
<?php require(__DIR__.'/layouts/nav.php'); ?>
<?php if(isset($tt)){

  echo "<script type='text/javascript'>alert('Cập Nhật Thành Công');</script>";

} ?>

    <div class="container" style="width: 75%; max-width: 900px;">
      <form action="<?php echo base_url('khach-hang/cap-nhat-khach-hang'); ?>" method="POST" enctype='multipart/form-data' class="modern-card" style="margin: 54px auto;">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" style="width: 150px;height: 150px;display: block;margin-left: auto;margin-right: auto;">
    <h2 class="text-center" style="color: var(--primary-color); padding: 30px 0;">Thông Tin Khách Hàng</h2>
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="last">Tài Khoản</label>
          <input type="text" class="form-control" placeholder="tài khoản" id="last" value="<?php echo $customer[0]['taiKhoan'];?>" disabled >
        </div>
        <div class="form-group">
          <label for="first">Họ Tên</label>
          <input type="text" class="form-control" placeholder="họ tên" id="first" value="<?php echo $customer[0]['hoTen'];?>" name="hoTen">
          <?php if(isset($errht)) {?>
                  <p style="color: #D8000C;"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $errht;?></p>
                <?php } ?>
        </div>
        
      </div>
      <div class="col-md-6">


        



        <div class="row">
          <div class="col-md-5">
          <div class="form-group">
            <label for="phone">Số Điện Thoại</label>
            <input type="tel" class="form-control" id="phone" placeholder="số điện thoại" value="<?php echo $customer[0]['soDienThoai'];?>" name="soDienThoai">
            <?php if(isset($errdt)) {?>
                  <p style="color: #D8000C;"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $errdt;?></p>
                <?php } ?>
          </div>
          </div>
          <div class="col-md-7">
          <div class="form-group">
            <label for="phone">Địa Chỉ</label>
            <input type="tel" class="form-control" id="phone" placeholder="Địa Chỉ" value="<?php echo $customer[0]['diaChi'];?>" name="diaChi">
          </div>
          </div>
      </div>


        
        <div class="form-group">
          <div class="row">
            <div class="col-md-5">
              <div id="show-hidden-chage-pass" style="line-height: 100px">Thay đổi mật khẩu!</div>
              <?php if(isset($messmk)) {?>
                  <p style="color: #D8000C;"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $messmk;?></p>
                <?php } ?>

            </div>
          <div class="hidden-chage-pass" style="display: none;">
          <div class="col-md-9">
          <div class="form-group">
            <label for="company">Mật Khẩu Cũ | <span style="cursor: pointer; color: blue;" id="show-password"><i class="fa-solid fa-eye-slash" id="#td_id"></i></span> </label>

            <input type="password" class="form-control" placeholder="mật khẩu Cũ" id="password" name="old_matKhau">
          </div>
          </div>
          <div class="col-md-9">
          <div class="form-group">
            <label for="company">Mật khẩu mới </label>
            <input type="password" class="form-control" placeholder="mật khẩu mới" id="password" name="matKhau">
          </div>
          </div>
      </div>
          
        </div>
        </div>




    </div>


   
    </div>
    <!--  row   -->
    <?php if(isset($err)) {?>
            <div class="text-center" style="margin-top: 30px">
                <span style="font-weight: bold; color: #0e8ce4; font-size: 16px; color: red" class="small" ><?php echo $err; ?></span>
            </div>
    <?php }?>

    
    <div class="contact_form_button" style="display: flex;align-items: center;justify-content: center; gap: 20px; margin-top: 30px;">
      <button type="submit" class="btn-modern" >Cập nhật thông tin</button>
    </div>
    


      


    <div class="hidden-menu">
      <hr style="margin-top: 50px">

    <h2 class="text-center" style="color: var(--primary-color); padding: 40px;">Lịch Sử Mua Hàng</h2>
    <?php
        if(empty($cart)){ ?>
        <h4 style="margin-top: 30px; color: gray; text-align: center;"><a href="<?php echo base_url(); ?>" class="btn-modern"><i class="fa fa-angle-left"></i> Mua Hàng Ngay</a>  Bạn chưa mua sản phẩm nào</h4>
    <?php }else{ ?>

      <div class="row">
        <div class="col-md-12">
          <?php foreach ($cart as $key => $value) {
            $chitiethoadon = $this->model_vnpay->chitiethoadon($value['madonhang']);
            
            // Lấy thời gian
            $time = isset($value['thoigian']) && !empty($value['thoigian']) ? $value['thoigian'] : date('Y-m-d H:i:s'); 
            $time_str = date('H:i d/m/Y', strtotime($time));

            $status_class = "status-pending";
            $status_text = "Đang xử lý";
            $has_delivering = false;
            foreach($chitiethoadon as $k => $v1) { 
                if($v1['dagiaohang'] == 0){
                  $status_text = "Đang xử lý";
                  $status_class = "status-pending";
                  $has_delivering = false;
                  break;
                }elseif($v1['dagiaohang'] == 2){
                  $status_text = "Đang vận chuyển";
                  $status_class = "status-delivering";
                  $has_delivering = true;
                  break;
                }else{
                  $status_text = "Đã giao hàng";
                  $status_class = "status-completed";
                }
            }
          ?>
          <div class="order-card">
              <div class="order-header">
                  <div>
                      <span class="order-id">Đơn hàng #<?php echo $value['madonhang']; ?></span>
                      <br>
                      <span class="order-date"><i class="far fa-clock"></i> <?php echo $time_str; ?></span>
                  </div>
                  <div style="display: flex; align-items: center; gap: 10px;">
                      <div class="order-status <?php echo $status_class; ?>">
                          <?php echo $status_text; ?>
                      </div>
                      <?php if($status_class == 'status-completed') { ?>
                      <button type="button" class="btn btn-sm btn-outline-danger btn-hide-order" data-id="<?php echo $value['madonhang']; ?>" title="Xóa lịch sử đơn hàng này"><i class="fas fa-trash-alt"></i></button>
                      <?php } ?>
                  </div>
              </div>
              <div class="order-body">
                  <div class="order-items">
                      <?php foreach($chitiethoadon as $k => $v1) { ?>
                          <div class="order-item-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <a href="<?php echo base_url('san-pham/'.$v1['duongDan']); ?>" style="color: inherit;">
                                <?php echo $v1['tenSanPham'] ?> <span style="color: var(--primary-color);">x <?php echo $v1['soluongban'] ?></span>
                            </a>
                            <div class="item-actions">
                                <?php if($v1['hoantien'] == 0 && $v1['dagiaohang'] == 1) { ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-request-refund" data-id="<?php echo $v1['chitiethoadonID']; ?>" data-name="<?php echo $v1['tenSanPham']; ?>">Yêu Cầu Hoàn Tiền</button>
                                <?php } elseif($v1['hoantien'] == 2) { ?>
                                    <span class="badge badge-warning" style="padding: 8px;">Đang yêu cầu hoàn tiền</span>
                                <?php } elseif($v1['hoantien'] == 1) { ?>
                                    <span class="badge badge-success" style="padding: 8px;">Đã hoàn tiền</span>
                                <?php } ?>
                            </div>
                          </div>
                      <?php } ?>
                      <div class="order-total">
                          Tổng tiền: <?php echo number_format((float)$value['sotien'], 0, ',', '.'); ?> VNĐ
                      </div>
                  </div>
                  <?php if($status_class == 'status-delivering' || $status_class == 'status-pending') { ?>
                  <div class="order-actions">
                      <a href="<?php echo base_url('order/tracking/view/'.$value['madonhang']); ?>" class="btn-outline-modern">
                          <i class="fa fa-map-marker-alt"></i> Theo dõi bản đồ
                      </a>
                  </div>
                  <?php } ?>
              </div>
          </div>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
    </div>
  </form>   </div>

<!-- Refund Request Modal -->
<div class="modal fade" id="refundModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="font-weight: 600; color: #dc3545;">Yêu Cầu Hoàn Tiền</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Bạn đang yêu cầu hoàn tiền cho sản phẩm: <strong id="refundProductName"></strong></p>
        <div class="alert alert-info" style="font-size: 14px;">
            <strong><i class="fas fa-info-circle"></i> Hướng Dẫn Trả Hàng:</strong>
            <ul style="padding-left: 20px; margin-top: 10px; margin-bottom: 0;">
                <li>Vui lòng đóng gói sản phẩm cẩn thận, đảm bảo nguyên vẹn bao bì và phụ kiện đi kèm.</li>
                <li>Ghi rõ <strong>Mã Đơn Hàng</strong> và <strong>Số Điện Thoại</strong> bên ngoài hộp bưu phẩm.</li>
                <li>Gửi hàng về địa chỉ: <strong>Kho ThreeTech, Tầng 3, Tòa nhà Công Nghệ, Hà Nội</strong>.</li>
                <li>Tiền sẽ được hoàn lại vào tài khoản ngân hàng của bạn trong vòng 3-5 ngày làm việc sau khi chúng tôi nhận và kiểm tra hàng thành công.</li>
            </ul>
        </div>
        <p style="font-size: 14px; margin-bottom: 0;">Bạn có chắc chắn muốn gửi yêu cầu hoàn tiền cho sản phẩm này không?</p>
        <input type="hidden" id="refundItemId" value="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy Bỏ</button>
        <button type="button" class="btn btn-danger" id="confirmRefundBtn">Xác Nhận Yêu Cầu</button>
      </div>
    </div>
  </div>
</div>

<?php require(__DIR__.'/layouts/footer.php'); ?>
<script type="text/javascript">
  $(document).ready(function() {
      $('#show-hidden-chage-pass').click(function() {
        $('.hidden-chage-pass').slideToggle("slow");
      });

      var base_url = window.location.origin == "http://localhost" ? window.location.origin + "/ThreeTech" : window.location.origin;

      $('.btn-request-refund').click(function() {
          var id = $(this).data('id');
          var name = $(this).data('name');
          
          $('#refundItemId').val(id);
          $('#refundProductName').text(name);
          $('#refundModal').modal('show');
      });

      $('#confirmRefundBtn').click(function() {
          var id = $('#refundItemId').val();
          
          $.post(base_url + '/khach-hang/yeu-cau-hoan-tien/', { chitiethoadonID: id }, function(data) {
              if(data == "thanhcong") {
                  alert("Đã gửi yêu cầu hoàn tiền thành công! Vui lòng làm theo hướng dẫn trả hàng.");
                  location.reload();
              } else {
                  alert(data);
              }
          });
      });

      $('.btn-hide-order').click(function() {
          var id = $(this).data('id');
          if(confirm("Bạn có chắc chắn muốn xóa đơn hàng này khỏi lịch sử không? (Không thể hoàn tác)")) {
              $.post(base_url + '/khach-hang/an-don-hang/', { madonhang: id }, function(data) {
                  if(data == "thanhcong") {
                      alert("Xóa đơn hàng khỏi lịch sử thành công!");
                      location.reload();
                  } else {
                      alert(data);
                  }
              });
          }
      });
  });
</script>
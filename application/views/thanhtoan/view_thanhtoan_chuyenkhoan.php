<?php require(__DIR__ . '/layouts/header.php'); ?>
<?php require(__DIR__ . '/layouts/nav.php'); ?>

<div class="container" style="width: 50%; margin-top: 100px; margin-bottom: 100px; box-shadow: 0 0em 0.5em rgb(15 15 15 / 25%); padding: 50px 10px;">
            <div class="table-responsive" style="text-align: center;">
                <h3>Thông Tin Đơn Hàng</h3>
                <div class="form-group">
                    <label >Mã đơn hàng:</label>
                    <label><b><?php echo $madonhang; ?></b></label>
                </div>    
                <div class="form-group">
                    <label >Số tiền cần thanh toán:</label>
                    <label style="color: red; font-weight: bold; font-size: 18px;">
                        <?php echo number_format($tongtien * 1000); ?> VNĐ
                    </label>
                </div>  
                <div class="form-group">
                    <label >Nội dung chuyển khoản:</label>
                    <label><b>Thanh toan DH <?php echo $madonhang; ?></b></label>
                </div>
                <div class="form-group">
                    <label >Hình thức:</label>
                    <label>Chuyển khoản ngân hàng</label>
                </div> 
                <div class="form-group">
                    <label >Trạng thái:</label>
                    <label>
                        <span style='color:orange'>Đang chờ thanh toán</span>
                    </label>
                </div> 
                
                <hr style="margin: 30px 0;">
                
                <h3 style="color: #4CAF50;">Quét Mã QR Để Thanh Toán</h3>
                <p style="margin-bottom: 20px;">Vui lòng mở ứng dụng ngân hàng và quét mã dưới đây:</p>
                
                <?php 
                    // THAY ĐỔI THÔNG TIN TÀI KHOẢN NGÂN HÀNG CỦA BẠN TẠI ĐÂY
                    $bank_id = "TCB"; // Mã ngân hàng (ví dụ: MB, VCB, TCB, CTG...)
                    $account_no = "2729012006"; // Số tài khoản của bạn
                    $account_name = "VU QUOC CHI"; // Tên chủ tài khoản
                    
                    $amount = $tongtien * 1000;
                    $addInfo = "Thanh toan DH " . $madonhang;
                    
                    // Gọi API VietQR để tự động tạo mã QR có số tiền và nội dung
                    $qr_url = "https://img.vietqr.io/image/{$bank_id}-{$account_no}-compact2.png?amount={$amount}&addInfo=" . urlencode($addInfo) . "&accountName=" . urlencode($account_name);
                ?>
                
                <div style="background: #f9f9f9; padding: 20px; border-radius: 10px; display: inline-block;">
                    <img src="<?php echo $qr_url; ?>" alt="Mã QR Chuyển Khoản" style="max-width: 300px; width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                </div>
                
                <p style="margin-top: 20px; color: red; font-size: 15px;">
                    <i>* Đơn hàng sẽ được xử lý sau khi chúng tôi nhận được thanh toán. Vui lòng giữ lại biên lai nếu cần.</i>
                </p>

                <br>
                <a href="<?php echo base_url(); ?>" class="btn btn-warning" style="margin-top: 10px;"><i class="fa fa-angle-left"></i> Trở Lại Trang Chủ</a>
            </div>
        </div> 

<?php require(__DIR__ . '/layouts/footer.php'); ?>



<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class vnpay extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if($this->session->has_userdata('logged_in')==False){
			return redirect(base_url('dang-nhap/'));
		}
	}

	public function index()
	{
		$khachhang = $this->session->userdata('khachhang');
		$this->load->model('model_index');
		$result = $this->model_index->getCustomerLogin($khachhang);
		$khachHangId = $result[0]['khachHangId'];
		// echo $khachHangId;
		$this->load->model('cart/model_addToCart');
		$cart_product = $this->model_addToCart->CartKH($khachHangId);
		$soLuongSanPham = $this->model_index->countProduct($khachHangId);
		$khachhang = $this->session->userdata('khachhang');
		$logged_in = $this->session->userdata('logged_in');

		$hoten = $this->input->post('txt_ship_fullname');
		$sdt = $this->input->post('txt_ship_mobile');
		$diachi = $this->input->post('txt_ship_city');

		$bank_code = $this->input->post('bank_code');

		if(empty($hoten)){
			$data = array(
				'khachhang' => $khachhang,
				'logged_in' => $logged_in,
				'messht' => "Vui lòng nhập họ và tên!",
				'soLuongSanPham' =>$soLuongSanPham,
				'product' => $cart_product,
			);
			return $this->load->view('thanhtoan/view_dathang', $data);
		}

		if(empty($sdt)){
			$data = array(
				'khachhang' => $khachhang,
				'logged_in' => $logged_in,
				'messsdt' => "Vui lòng nhập số điện thoại!",
				'soLuongSanPham' =>$soLuongSanPham,
				'product' => $cart_product,
			);
			return $this->load->view('thanhtoan/view_dathang', $data);
		}
		if(empty($diachi)){
			$data = array(
				'khachhang' => $khachhang,
				'logged_in' => $logged_in,
				'messdc' => "Vui lòng nhập địa chỉ!",
				'soLuongSanPham' =>$soLuongSanPham,
				'product' => $cart_product,
			);
			return $this->load->view('thanhtoan/view_dathang', $data);
		}

		$madonhang = rand(1111111111,9999999999);
		$tongtien = 0;

		$this->load->model('thanhtoan/model_dathang');
		$rs = $this->model_dathang->dathang($madonhang, $hoten, $sdt, $diachi, $khachHangId);

		$this->load->model('cart/model_addToCart');
		$cart_product = $this->model_addToCart->CartKH($khachHangId);
		$this->load->model('thanhtoan/model_hoadon');
		$this->load->model('product/model_product');
		foreach ($cart_product as $key => $value){
			$kq = $this->model_hoadon->chitiethoadon($madonhang,$value['sanPhamId'],$value['so luong ban'] );
			$update = $this->model_hoadon->updateProduct($value['so luong ban'], $value['sanPhamId']);
			$tongtien += $value['so luong ban'] * $this->model_product->getProductByeId($value['sanPhamId'])[0]['giaBan'];
		} 
		$xoa = $this->model_addToCart->deleteCart($khachHangId);
		
		// LƯU VÀO BẢNG VNPAY (LỊCH SỬ MUA HÀNG)
		$this->load->model('thanhtoan/model_vnpay');
		$nganhang = ($bank_code == 'TRANSFER') ? 'VIETQR' : 'CASH';
		$noidung = "Thanh toan don hang " . $madonhang;
		$magiaodich = "GD_" . time(); // Tạo mã GD ngẫu nhiên cho tiền mặt/chuyển khoản
		$this->model_vnpay->add($khachHangId, $madonhang, $tongtien, $noidung, $nganhang, $magiaodich);

		$data['madonhang'] = $madonhang;
		$data['tongtien'] = $tongtien; 

		if($bank_code == 'TRANSFER') {
			return $this->load->view('thanhtoan/view_thanhtoan_chuyenkhoan', $data);
		} else {
			return $this->load->view('thanhtoan/view_thanhtoantratien', $data);
		}
	}

	public function thanhtoan(){

		$_GET['vnp_TxnRef'];//ma don hang
		$_GET['vnp_Amount']; // so tien
		$_GET['vnp_OrderInfo'];// noi dung
		$_GET['vnp_BankCode'];// ngan hang
		$_GET['vnp_TransactionNo'];// Mã GD Tại VNPAY
		$_GET['vnp_PayDate'];// ngay tao
		$_GET['vnp_ResponseCode'];// ket qua

		// $date = $_GET['vnp_PayDate'];

		// $year = $date[0].''.$date[1].''.$date[2].''.$date[3];
		// $mounht = $date[4].''.$date[5];

		// $days = $date[6].''.$date[7];
		// $hours = $date[8].''.$date[9];
		// $minute = $date[10].''.$date[11];
		// $second = $date[12].''.$date[13];
		// // echo $date;
		// // echo "<br>";
		// // echo $year.$mounht.$days.$hours.$minute.$second;
		// $time = $year."-".$mounht."-".$days."-".$hours."-".$minute."-".$second;

		$khachhang = $this->session->userdata('khachhang');
		$this->load->model('model_index');
		$result = $this->model_index->getCustomerLogin($khachhang);
		$khachHangId = $result[0]['khachHangId'];
		// echo $khachHangId;
		$this->load->model('cart/model_addToCart');
		$cart_product = $this->model_addToCart->CartKH($khachHangId);
		$soLuongSanPham = $this->model_index->countProduct($khachHangId);
		$khachhang = $this->session->userdata('khachhang');
		$logged_in = $this->session->userdata('logged_in');
		$cart_price = $this->model_addToCart->cart_price($khachHangId);

		if($_GET['vnp_ResponseCode'] == '00'){
			$khachhang = $this->session->userdata('khachhang');
			$this->load->model('model_index');
			$result = $this->model_index->getCustomerLogin($khachhang);
			$khachHangId = $result[0]['khachHangId'];
			$this->load->model('thanhtoan/model_vnpay');
			$result = $this->model_vnpay->add($khachHangId,$_GET['vnp_TxnRef'],$_GET['vnp_Amount']/100, $_GET['vnp_OrderInfo'],$_GET['vnp_BankCode'], $_GET['vnp_TransactionNo']);
			if($result>0){
				$this->load->model('cart/model_addToCart');
				$cart_product = $this->model_addToCart->CartKH($khachHangId);
				$this->load->model('thanhtoan/model_hoadon');
				foreach ($cart_product as $key => $value){

					$kq = $this->model_hoadon->chitiethoadon($_GET['vnp_TxnRef'],$value['sanPhamId'],$value['so luong ban'] );
					$update = $this->model_hoadon->updateProduct($value['so luong ban'], $value['sanPhamId']);

				} 
				$xoa = $this->model_addToCart->deleteCart($khachHangId);
				$data = array(
					'khachhang' => $khachhang,
					'logged_in' => $logged_in,
					'messht' => "Vui lòng nhập họ và tên!",
					'soLuongSanPham' =>$soLuongSanPham,
					'product' => $cart_product,
					'cart_price'=> $cart_price,
				);
				return $this->load->view('thanhtoan/view_thanhtoan', $data);
			}
		}else{
			$data = array(
				'khachhang' => $khachhang,
				'logged_in' => $logged_in,
				'messht' => "Vui lòng nhập họ và tên!",
				'soLuongSanPham' =>$soLuongSanPham,
				'product' => $cart_product,
				'cart_price'=> $cart_price,
			);
			return $this->load->view('thanhtoan/view_thanhtoan', $data);
		}
	}

	public function dathang(){
		$sum = $this->input->post('tongtien');
		// $hoten = $this->input->post('txt_ship_fullname');
		// $sdt = $this->input->post('txt_ship_mobile');
		// $diachi = $this->input->post('txt_ship_city');


		$this->load->model('thanhtoan/model_dathang');
		$this->load->model('model_index');
		$khachhang = $this->session->userdata('khachhang');
		$result = $this->model_index->getCustomerLogin($khachhang);
		$khachHangId = $result[0]['khachHangId'];
		// echo $khachHangId;
		$this->load->model('cart/model_addToCart');
		$cart_product = $this->model_addToCart->CartKH($khachHangId);
		$soLuongSanPham = $this->model_index->countProduct($khachHangId);
		$khachhang = $this->session->userdata('khachhang');
		$logged_in = $this->session->userdata('logged_in');
		$cart_price = $this->model_addToCart->cart_price($khachHangId);
		$data = array(	
			'tongtien'=>$sum,
			'khachhang' => $khachhang,
			'logged_in' => $logged_in,
			'soLuongSanPham' => $soLuongSanPham,
			'cart_price'=> $cart_price,
		);
		$this->load->view('thanhtoan/view_dathang', $data);
	}
}


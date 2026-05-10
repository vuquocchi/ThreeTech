<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tracking extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if($this->session->has_userdata('logged_in')==False){
			return redirect(base_url('dang-nhap/'));
		}
	}

	public function view($madonhang)
	{
        if(!is_numeric($madonhang)) {
            return redirect(base_url('khach-hang'));
        }
		$khachhang = $this->session->userdata('khachhang');
		$logged_in = $this->session->userdata('logged_in');
        
        // Lấy lại một số dữ liệu cần thiết cho header
        $this->load->model('model_index');
        $result = $this->model_index->getCustomerLogin($khachhang);
        $khachHangId = $result[0]['khachHangId'];
        $soLuongSanPham = $this->model_index->countProduct($khachHangId);
        
        $data = array(
            'khachhang' => $khachhang,
            'logged_in' => $logged_in,
            'soLuongSanPham' => $soLuongSanPham,
            'madonhang' => $madonhang
        );
        
		$this->load->view('user/view_order_tracking', $data);
	}
}

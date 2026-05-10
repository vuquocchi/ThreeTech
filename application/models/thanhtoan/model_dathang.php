<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class model_dathang extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ✅ THÊM ĐƠN HÀNG (ĐÃ GẮN USER)
	public function dathang($madonhang, $tenNguoiNhan, $soDienThoai, $diaChi, $khachHangId){
		$sql = "INSERT INTO dathang(madonhang, tenNguoiNhan, soDienThoai, diaChi, khachHangId, trangThai) 
				VALUES (?,?,?,?,?,?)";
		return $this->db->query($sql, array(
			$madonhang, 
			$tenNguoiNhan, 
			$soDienThoai, 
			$diaChi, 
			$khachHangId,
			'Chưa thanh toán'
		));
	}

	// ✅ UPDATE TRẠNG THÁI
	public function updateTrangThai($madonhang){
		$this->db->where('madonhang', $madonhang);
		return $this->db->update('dathang', ['trangThai' => 'Đã thanh toán']);
	}

	// ✅ LẤY LỊCH SỬ ĐƠN HÀNG THEO USER
	public function getDonHangByUser($khachHangId){
		$this->db->where('khachHangId', $khachHangId);
		$this->db->order_by('madonhang', 'DESC');
		return $this->db->get('dathang')->result_array();
	}
}
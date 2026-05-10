<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class model_vnpay extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function add($khachHangId, $madonhang, $sotien, $noidung, $nganhang, $magiaodich){
		$sql = "INSERT INTO vnpay(khachHangId, madonhang, sotien, noidung, nganhang, magiaodich) VALUES (?,?,?,?,?,?)";
		$result = $this->db->query($sql,array($khachHangId, $madonhang, $sotien, $noidung, $nganhang, $magiaodich));
		return $result;
	}
	public function giaohang($khachHangId){
		$sql = "SELECT * from vnpay where khachHangId=? AND hidden_by_user = 0";
		$result = $this->db->query($sql, array($khachHangId));
		return $result->result_array();
	}
	public function chitiethoadon($madonhang){
		$sql = "SELECT sanpham.* , chitiethoadon.soLuong as 'soluongban', chitiethoadon.dagiaohang  as 'dagiaohang', chitiethoadon.chitiethoadonID, chitiethoadon.hoantien FROM chitiethoadon, sanpham WHERE sanpham.sanPhamId = chitiethoadon.sanPhamId and madonhang = ?";
		$result = $this->db->query($sql, array($madonhang));
		return $result->result_array();
	}

	public function requestRefund($chitiethoadonID){
		$sql = "UPDATE `chitiethoadon` SET `hoantien` = 2 WHERE `chitiethoadonID` = ?";
		$result = $this->db->query($sql, array($chitiethoadonID));
		return $result;
	}

	public function hideOrder($madonhang, $khachHangId){
		$sql = "UPDATE `vnpay` SET `hidden_by_user` = 1 WHERE `madonhang` = ? AND `khachHangId` = ?";
		$result = $this->db->query($sql, array($madonhang, $khachHangId));
		return $result;
	}
	// public function chitietsanpham($madonhang){
	// 	$sql = "SELECT sanpham.* FROM chitiethoadon, sanpham WHERE sanpham.sanPhamId = chitiethoadon.sanPhamId and madonhang =?";
	// 	$result = $this->db->query($sql, array($madonhang));
	// 	return $result->result_array();
	// }
	// public function giaohang($khachHangId){
	// 	$sql = "SELECT sanpham.*, vnpay.* , vnpay.madonhang as 'madonhangvnpay', chitiethoadon.soLuong as 'soluongban' FROM chitiethoadon, sanpham, vnpay WHERE sanpham.sanPhamId = chitiethoadon.sanPhamId and vnpay.madonhang = chitiethoadon.madonhang AND vnpay.khachHangId = ?";
	// 	$result = $this->db->query($sql, array($khachHangId));
	// 	return $result->result_array();
	// }

}

/* End of file model_product.php */
/* Location: ./application/models/model_product.php */
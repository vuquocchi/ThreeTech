<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatbot_api extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function ask()
	{
		$message = $this->input->post('message');
		if(empty($message)) {
			echo json_encode(['reply' => 'Xin lỗi, tôi không hiểu ý bạn. Bạn có thể nói rõ hơn được không?']);
			return;
		}

		$msg_lower = mb_strtolower($message, 'UTF-8');
		
		// Xử lý các câu hỏi phổ biến
		if (strpos($msg_lower, 'chào') !== false || strpos($msg_lower, 'hello') !== false || strpos($msg_lower, 'hi') !== false) {
			echo json_encode(['reply' => 'Chào bạn! Mình là trợ lý ảo của ThreeTech. Mình có thể tìm sản phẩm giúp bạn, bạn cần mua gì nào? (Ví dụ: laptop, chuột gaming...)']);
			return;
		}
		
		if (strpos($msg_lower, 'đơn hàng') !== false || strpos($msg_lower, 'mua hàng') !== false || strpos($msg_lower, 'lịch sử') !== false) {
			echo json_encode(['reply' => 'Để kiểm tra lịch sử đơn hàng hoặc xem lộ trình giao hàng, bạn hãy truy cập vào mục <a href="'.base_url('khach-hang').'" style="color:#0e8ce4;font-weight:bold;">Quản lý tài khoản > Lịch sử mua hàng</a> nhé!']);
			return;
		}

		// Xử lý tìm kiếm sản phẩm từ khóa
		$keywords = ['laptop', 'máy tính', 'chuột', 'bàn phím', 'tai nghe', 'màn hình', 'dell', 'asus', 'hp', 'macbook', 'apple', 'acer', 'lenovo', 'loa', 'usb', 'ram', 'ssd'];
		$search_query = "";
		
		foreach($keywords as $kw) {
			if(strpos($msg_lower, $kw) !== false) {
				$search_query = $kw;
				break;
			}
		}
		
		// Nếu không có từ khóa cố định, dùng chính tin nhắn làm từ khóa (cắt bớt các từ thừa)
		if(empty($search_query)) {
			$stopwords = ['tìm', 'cho', 'tôi', 'xem', 'muốn', 'có', 'bán', 'không', 'giá', 'rẻ', 'nào', 'cái', 'chiếc', 'loại', 'mình'];
			$words = explode(' ', $msg_lower);
			$filtered = array_diff($words, $stopwords);
			$search_query = trim(implode(' ', $filtered));
		}

		if(strlen($search_query) >= 2) {
			// Query Database
			$sql = "SELECT * FROM sanpham WHERE tenSanPham LIKE '%".$this->db->escape_like_str($search_query)."%' LIMIT 3";
			$result = $this->db->query($sql)->result_array();
			
			if(count($result) > 0) {
				$html = 'Mình tìm thấy các sản phẩm phù hợp với "<b>'.$search_query.'</b>":<br><br>';
				foreach($result as $item) {
					// Nếu có giá KM thì lấy giá KM, ko thì giá gốc
					$price = $item['giaBan'];
					$link = base_url('san-pham/' . $item['duongDan']);
					$html .= '
					<div style="display:flex; align-items:center; gap:10px; margin-bottom:10px; padding:10px; background:rgba(0,0,0,0.05); border-radius:8px;">
						<img src="'.$item['anhChinh'].'" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
						<div style="flex:1;">
							<a href="'.$link.'" style="font-weight:600; color:#333; text-decoration:none; font-size:13px; display:block; line-height:1.2;">'.$item['tenSanPham'].'</a>
							<div style="color:#0e8ce4; font-weight:bold; font-size:13px; margin-top:5px;">'.$price.'</div>
						</div>
					</div>';
				}
				$html .= '<a href="'.base_url('tim-kiem/?product=').urlencode($search_query).'" style="display:block; text-align:center; color:#0e8ce4; font-size:12px; margin-top:10px;">Xem tất cả kết quả</a>';
				echo json_encode(['reply' => $html]);
				return;
			}
		}

		echo json_encode(['reply' => 'Xin lỗi, hiện tại cửa hàng mình không tìm thấy sản phẩm nào khớp với yêu cầu của bạn. Bạn có thể tìm từ khóa khác (ví dụ: laptop dell, chuột không dây...) không?']);
	}
}

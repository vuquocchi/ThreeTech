<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_auth extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function checkLoginDB($taikhoan, $matkhau)
    {
        $this->db->where('taiKhoan', $taikhoan);
        $this->db->where('matKhau', $matkhau);
        $query = $this->db->get('nhanvien');

        if ($query->num_rows() > 0) {
            return 1; // đăng nhập thành công
        } else {
            return 0; // thất bại
        }
    }

}
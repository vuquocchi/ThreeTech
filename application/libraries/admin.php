<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class admin {

	public function checkUserpPass($taikhoan, $matkhau){
		if(empty($taikhoan) || empty($matkhau)) {
            return False;
        }
		return True;
	} 

	public function checkPassNullOrEmpty($matKhau){
		return ($matKhau === null || trim($matKhau) === '');
	}
}







<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct(){
		parent::__construct();
	}


	public function index()	{
		header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Cache-Control: post-check=0, pre-check=0", false);
		header("Pragma: no-cache");
		$this->output->cache(0);
		$this->output->delete_cache();
		if(isset($_SESSION['data_user'])){redirect($_SESSION['data_user']->level,'refresh');}
		$this->load->view('login/login');
	}

	public function inicio()	{
		header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Cache-Control: post-check=0, pre-check=0", false);
		header("Pragma: no-cache");
		$this->output->cache(0);
		$this->output->delete_cache();
		if(isset($_SESSION['data_user'])){redirect($_SESSION['data_user']->level,'refresh');}
		$this->load->view('login/login_');
	}


	public function validate_login(){
		$user = $this->db->escape($_POST['usuario']);
		$password = md5($_POST['contra']);
		$sql =  $this->db->query('SELECT * FROM users WHERE user='.$user.' AND password="'.$password.'" LIMIT 1');
		$array = [];
		if($sql->num_rows() > 0){
			$user = $sql->result()[0];
			$this->session->set_userdata('data_user',$user);
			$array['response'] = 1;
			$array['level'] = $user->level;
		}else {
			$array['response'] = 0;
		}
		echo json_encode($array);
	}

	public function logout(){
		header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Cache-Control: post-check=0, pre-check=0", false);
		header("Pragma: no-cache");
		$this->output->cache(0);
		$this->output->delete_cache();
		session_destroy();
		redirect('login','refresh');
	}



}

/* End of file Index.php */
/* Location: ./application/controllers/Index.php */
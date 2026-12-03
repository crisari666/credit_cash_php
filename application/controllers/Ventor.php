<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ventor extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('Main_model');
		if(!isset($_SESSION['data_user']) OR $_SESSION['data_user']->level!='ventor'){
			redirect('login/logout','refresh');
		}else {
			$id_ventor = $_SESSION['data_user']->id;
			$this->_cuadre_ventor($id_ventor);
		}
	}
	public function index()	{
		redirect('ventor/lista_tarjetas','refresh');
		$data = [];
		$data['vista'] = 'dashboard';
		$data['level'] = 'admin';
		$data['title'] = 'Bienvenido';
		$this->load->view('index',$data);	
	}
	public function add_card(){
		$data['clientes'] = $this->Main_model->list_clientes();
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($_SESSION['data_user']->id) ? 1 : 0;
		$data['vista'] = 'add_tarjeta';
		$data['level'] = 'admin';
		$data['title'] = 'Agregar';
		$this->load->view('index',$data);	
	}
	public function cuadre(){
		$hoy = date('Y-m-d');
		$id_ventor = $_SESSION['data_user']->id;
		$data['ac'] = (int)$this->db->query('SELECT SUM(monto) AS total FROM aporte_capital WHERE id_user="'.$id_ventor.'" AND fecha="'.$hoy.'"')->result()[0]->total;
		$data['recogida'] = $this->Main_model->recogida_ventor_id($id_ventor);
		$name_ventor = $this->Main_model->user_by_id($id_ventor);
		$data['gastos'] = $this->Main_model->gastos_ventor_id_sum($id_ventor);
		$data['total_prestamos'] = $this->Main_model->prestamos_dia_ventor_id($id_ventor);
		$data['caja_inicial'] = $this->Main_model->caja_inicial_ventor_id($id_ventor);
		$data['cobrados'] = $this->Main_model->cobrados_ventor_id($id_ventor);
		$data['caja'] = $data['caja_inicial'] + $data['recogida'] - $data['total_prestamos'] - $data['gastos']+ $data['ac'];
		$this->Main_model->cuadre_ventor($data,$id_ventor);
		$row = $this->Main_model->cuadre_hoy($id_ventor);
		$data['status'] = $row ? $row->status : 0;
		$data['cobrados'] = $row && isset($row->cobrados) && (string)$row->status === '1' ? (int)$row->cobrados : $data['cobrados'];
		$data['vista'] = 'cuadre';
		$data['level'] = 'admin';
		$data['title'] = 'Cuadre '.$name_ventor;
		$this->load->view('index',$data);
	}
	public function gastos(){
		$hoy = date('Y-m-d');
		$data['gastos'] = $this->Main_model->gastos($hoy)->result();
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($_SESSION['data_user']->id) ? 1 : 0;
		$data['vista'] = 'gastos';
		$data['level'] = 'admin';
		$data['title'] = 'Gastos';
		$this->load->view('index',$data);
	}
	public function lista_tarjetas(){
		$data['clientes'] = $this->Main_model->list_cards();
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($_SESSION['data_user']->id) ? 1 : 0;
		$data['vista'] = 'list_tarjetas';
		$data['level'] = 'admin';
		$data['title'] = 'Lista';
		$this->load->view('index',$data);
	}
	public function manage_card(){
		$id_card = $this->uri->segment(3);
		$data['card'] = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'" LIMIT 1')->result()[0];
		$data['cliente'] = $this->Main_model->ensure_cliente_for_card($data['card']);
		if(!empty($data['card']->id_cliente)){
			$data['card'] = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'" LIMIT 1')->result()[0];
		}
		$data['vista'] = 'manage_card';
		$data['casillas'] = $this->db->query('SELECT * FROM casillas WHERE id_card="'.$id_card.'" ORDER BY id ASC');
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($data['card']->id_ventor) ? 1 : 0;
		$data['level'] = 'admin';
		$data['title'] = 'Lista de Tarjetas';
		$this->load->view('index',$data);
	}
	public function prestamos(){
		$data['clientes'] = $this->Main_model->list_prestamos();
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($_SESSION['data_user']->id) ? 1 : 0;
		$data['vista'] = 'prestamos';
		$data['level'] = 'admin';
		$data['title'] = 'Prestamos';
		$this->load->view('index',$data);
	}
	public function metas_progreso(){
		$id = (int)$_SESSION['data_user']->id;
		$user = $this->Main_model->user($id);
		$data['ventors'] = array($user);
		$data['is_ventor_view'] = 1;
		$data['fixed_user_id'] = $id;
		$data['vista'] = 'metas_progreso';
		$data['level'] = 'admin';
		$data['title'] = 'Mis metas';
		$this->load->view('index',$data);
	}
	public function _cuadre_ventor($id_ventor){
		$hoy = date('Y-m-d');
		$data['ac'] = (int)$this->db->query('SELECT SUM(monto) AS total FROM aporte_capital WHERE id_user="'.$id_ventor.'" AND fecha="'.$hoy.'"')->result()[0]->total;
		$data['recogida'] = $this->Main_model->recogida_ventor_id($id_ventor);
		$data['gastos'] = $this->Main_model->gastos_ventor_id_sum($id_ventor);
		$data['total_prestamos'] = $this->Main_model->prestamos_dia_ventor_id($id_ventor);
		$data['caja_inicial'] = $this->Main_model->caja_inicial_ventor_id($id_ventor);
		$data['ac'] = $this->Main_model->aporte_capital_ventor_id($id_ventor);
		$data['cobrados'] = $this->Main_model->cobrados_ventor_id($id_ventor);
		$data['caja'] = $data['caja_inicial'] + $data['recogida'] - $data['total_prestamos'] - $data['gastos']+$data['ac'];
		$this->Main_model->cuadre_ventor($data,$id_ventor);
	}
}

/* End of file controllername.php */
/* Location: ./application/controllers/controllername.php */
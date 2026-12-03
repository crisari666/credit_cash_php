<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Main_model');
		if(!isset($_SESSION['data_user']) OR $_SESSION['data_user']->level!='admin'){
			redirect('login/logout','refresh');
		}
	}
	// RRRRR
	public function index()	{
		redirect('admin/list_ventors','refresh');
		$data['vista'] = 'dashboard';
		$data['level'] = 'admin';
		$data['title'] = 'Bienvenido';
		$this->load->view('index',$data);
	}
	public function add_card(){
		$data['clientes'] = $this->Main_model->list_clientes();
		$id_ventor = $this->uri->segment(3);
		if($id_ventor){
			$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($id_ventor) ? 1 : 0;
		} else {
			$data['cuadre_cerrado'] = 0;
		}
		$data['vista'] = 'add_tarjeta';
		$data['level'] = 'admin';
		$data['title'] = 'Agregar';
		$this->load->view('index',$data);	
	}
	public function add_user(){
		$data['vista'] = 'add_user';
		$data['level'] = 'admin';
		$data['title'] = 'Añadir Funcionario';
		$this->load->view('index',$data);	
	}
	public function add_customer(){
		$data['vista'] = 'add_customer';
		$data['level'] = 'admin';
		$data['title'] = 'Añadir Cliente';
		$this->load->view('index',$data);
	}
	public function capital(){
		$ctx = $this->_admin_ventor_context('capital');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
		$name_ventor = $this->Main_model->user_by_id($id_ventor);
		$hoy = date('Y-m-d');
		$f1 = $hoy.' 00:00:00';
		$f2 = $hoy.' 23:59:59';
		$this->Main_model->cuadre_ventor($data,$id_ventor);
		$data['ac'] = (int)$this->db->query('SELECT SUM(monto) AS total FROM aporte_capital WHERE id_user="'.$id_ventor.'" AND fecha="'.$hoy.'"')->result()[0]->total;
		$data['capitalT'] = (int)$this->db->query('SELECT SUM(saldo_pendiente) AS saldo FROM cards WHERE id_ventor="'.$id_ventor.'" AND status="0"')->result()[0]->saldo;
		$data['aportesC'] = (int)$this->db->query('SELECT SUM(monto) AS total FROM aporte_capital WHERE id_user="'.$id_ventor.'" AND fecha="'.$hoy.'"')->result()[0]->total;
		$data['porcentaje'] = (int)$this->db->query('SELECT SUM(prestamo) AS porcentaje FROM cards WHERE id_ventor="'.$id_ventor.'" AND date>="'.$f1.'" AND date<="'.$f2.'"')->result()[0]->porcentaje*0.2;
		$data['abonoClavo'] = (int)$this->db->query('SELECT SUM(casillas.val) AS abonoClavo FROM casillas INNER JOIN cards AS c ON c.id=casillas.id_card WHERE c.status="1" AND casillas.date>="'.$f1.'" AND c.id_ventor="'.$id_ventor.'"')->result()[0]->abonoClavo;
		$data['gastos'] = (int)$this->db->query('SELECT SUM(monto) AS gastos FROM gastos WHERE id_user="'.$id_ventor.'" AND (fecha BETWEEN "'.$f1.'" AND "'.$f2.'")')->result()[0]->gastos;
		$data['capitales'] = $this->db->query('SELECT * FROM capital_diario WHERE id_ventor="'.$id_ventor.'" ORDER BY id ASC');
		$data['vista'] = 'capital';
		$data['level'] = 'admin';
		$data['title'] = 'Capital '.$name_ventor;
		$this->load->view('index',$data);
	}
	public function cuadre(){
		$hoy = date('Y-m-d');
		$ctx = $this->_admin_ventor_context('cuadre');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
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

	public function periodos(){
		$data['periodos'] = $this->db->query('SELECT * FROM periodos ORDER BY fecha_inicio DESC')->result();
		$data['vista'] = 'periodos';
		$data['level'] = 'admin';
		$data['title'] = 'Cortes mensuales';
		$this->load->view('index',$data);
	}

	public function periodo_detalle(){
		$id = (int)$this->uri->segment(3);
		$periodo = $this->db->query('SELECT * FROM periodos WHERE id='.$id.' LIMIT 1')->row();
		if(!$periodo){
			redirect('admin/periodos','refresh');
			return;
		}
		$data['periodo'] = $periodo;
		$data['aggregates'] = $this->Main_model->periodo_aggregates($periodo->fecha_inicio, $periodo->fecha_fin);
		$data['vista'] = 'periodo_detalle';
		$data['level'] = 'admin';
		$data['title'] = 'Corte: '.$periodo->nombre;
		$this->load->view('index',$data);
	}

	public function metas(){
		$metas = $this->db->query('SELECT * FROM metas ORDER BY id ASC')->result();
		foreach($metas as $m){
			$m->niveles = $this->db->query('SELECT * FROM meta_niveles WHERE id_meta='.(int)$m->id.' ORDER BY umbral ASC')->result();
		}
		$data['metas'] = $metas;
		$data['vista'] = 'metas';
		$data['level'] = 'admin';
		$data['title'] = 'Metas';
		$this->load->view('index',$data);
	}

	public function metas_progreso(){
		$data['ventors'] = $this->_list_ventors_for_selector();
		$data['selected_user_id'] = $this->_resolve_admin_ventor_id();
		$data['is_ventor_view'] = 0;
		$data['fixed_user_id'] = 0;
		$data['vista'] = 'metas_progreso';
		$data['level'] = 'admin';
		$data['title'] = 'Progreso de metas';
		$this->load->view('index',$data);
	}

	public function ubicaciones(){
		$ctx = $this->_admin_ventor_context('ubicaciones');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
		$data['ventor'] = $this->Main_model->user($id_ventor);
		include FCPATH.'env.php';
		$data['mapbox_token'] = isset($ENV_MAPBOX_TOKEN) ? $ENV_MAPBOX_TOKEN : '';
		$data['vista'] = 'ubicaciones';
		$data['level'] = 'admin';
		$data['title'] = 'Seguir ruta '.$data['ventor']->user;
		$this->load->view('index',$data);
	}

	public function list_borrowers(){
		$data['borrowers'] = $this->Main_model->list_borrowers();
		$data['vista'] = 'list_borrowers';
		$data['level'] = 'admin';
		$data['title'] = 'Clientes';
		$this->load->view('index',$data);
	}
	public function edit_ventor(){
		$id = $this->uri->segment(3);
		$data['user'] = $this->Main_model->user($id);
		$data['vista'] = 'user';
		$data['level'] = 'admin';
		$data['title'] = 'Editar Usuario';
		$this->load->view('index',$data);
	}
	public function gastos(){
		$hoy = date('Y-m-d');
		$ctx = $this->_admin_ventor_context('gastos');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
		$this->_cuadre_ventor($id_ventor);
		$name_ventor = $this->Main_model->user_by_id($id_ventor);
		$data['gastos'] = $this->Main_model->gastos_ventor_id($hoy,$id_ventor)->result();
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($id_ventor) ? 1 : 0;
		$data['vista'] = 'gastos';
		$data['level'] = 'admin';
		$data['title'] = 'Gastos '.$name_ventor;
		$this->load->view('index',$data);
	}
	public function list_ventors(){
		$data['clientes'] = $this->Main_model->list_clientes();
		$data['vista'] = 'list_clientes';
		$data['level'] = 'admin';
		$data['title'] = 'Lista de Funcionarios';
		$this->load->view('index',$data);
	}
	public function lista_tarjetas(){
		$ctx = $this->_admin_ventor_context('lista_tarjetas');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
		$this->_cuadre_ventor($id_ventor);
		$data['clientes'] = $this->Main_model->list_cards_ventor($id_ventor);
		$name_ventor = $this->Main_model->user_by_id($id_ventor);
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($id_ventor) ? 1 : 0;
		$data['vista'] = 'list_tarjetas';
		$data['level'] = 'admin';
		$data['title'] = 'Lista de Tarjetas de '.$name_ventor;
		$this->load->view('index',$data);
	}
	public function manage_card(){
		$id_card = $this->uri->segment(3);
		$data['card'] = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'" LIMIT 1')->result()[0];
		$data['cliente'] = $this->Main_model->ensure_cliente_for_card($data['card']);
		if(!empty($data['card']->id_cliente)){
			$data['card'] = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'" LIMIT 1')->result()[0];
		}
		$data['casillas'] = $this->db->query('SELECT * FROM casillas WHERE id_card="'.$id_card.'" ORDER BY id ASC');
		$data['clientes'] = $this->Main_model->list_cards();
		$data['ventors'] = $this->Main_model->list_clientes();
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($data['card']->id_ventor) ? 1 : 0;
		$data['vista'] = 'manage_card';
		$data['level'] = 'admin';
		$data['title'] = 'Lista de Tarjetas';
		$this->load->view('index',$data);
	}
	public function prestamos(){
		$ctx = $this->_admin_ventor_context('prestamos');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
		$this->_cuadre_ventor($id_ventor);
		$name_ventor = $this->Main_model->user_by_id($id_ventor);
		$data['clientes'] = $this->Main_model->list_prestamos_ventor_id($id_ventor);
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($id_ventor) ? 1 : 0;
		$data['vista'] = 'prestamos';
		$data['level'] = 'admin';
		$data['title'] = 'Prestamos '.$name_ventor;
		$this->load->view('index',$data);
	}
	public function tarjetas_terminadas(){
		$ctx = $this->_admin_ventor_context('tarjetas_terminadas');
		$id_ventor = $ctx['id_ventor'];
		$data = $ctx;
		$this->_cuadre_ventor($id_ventor);
		$data['clientes'] = $this->Main_model->list_cards_ventor_finish($id_ventor);
		$name_ventor = $this->Main_model->user_by_id($id_ventor);
		$data['vista'] = 'list_tarjetas';
		$data['level'] = 'admin';
		$data['title'] = 'Lista de Tarjetas terminadas de '.$name_ventor;
		$this->load->view('index',$data);
	}

	/**
	 * Ventors available in admin Funcionario selector.
	 * @return array
	 */
	public function _list_ventors_for_selector(){
		return $this->db->query(
			'SELECT id, user, level FROM users WHERE status!="block" AND level="ventor" ORDER BY user ASC'
		)->result();
	}

	/**
	 * Resolve ventor id: URI → session → first ventor. Persists to SESSION.
	 * @return int
	 */
	public function _resolve_admin_ventor_id(){
		$ventors = $this->_list_ventors_for_selector();
		$valid = array();
		foreach($ventors as $v){
			$valid[(int)$v->id] = true;
		}
		$from_uri = (int)$this->uri->segment(3);
		if($from_uri > 0 && isset($valid[$from_uri])){
			$_SESSION['admin_id_ventor'] = $from_uri;
			return $from_uri;
		}
		$session_id = isset($_SESSION['admin_id_ventor']) ? (int)$_SESSION['admin_id_ventor'] : 0;
		if($session_id > 0 && isset($valid[$session_id])){
			return $session_id;
		}
		$first = !empty($ventors) ? (int)$ventors[0]->id : 0;
		if($first > 0){
			$_SESSION['admin_id_ventor'] = $first;
		}
		return $first;
	}

	/**
	 * Context for ventor-scoped admin views.
	 * @param string $action Admin method name for selector redirects
	 * @return array
	 */
	public function _admin_ventor_context($action){
		$id_ventor = $this->_resolve_admin_ventor_id();
		if($id_ventor <= 0){
			redirect('admin/list_ventors','refresh');
			exit;
		}
		return array(
			'id_ventor' => $id_ventor,
			'ventors' => $this->_list_ventors_for_selector(),
			'admin_action' => $action,
			'show_admin_ventor_selector' => 1
		);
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
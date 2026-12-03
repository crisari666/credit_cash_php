<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Main_model');
		$this->load->library('Goals');
	}

	/**
	 * Block money mutations when today's cuadre is confirmed.
	 * @return bool true if blocked (response already sent)
	 */
	private function _block_if_cuadre_cerrado($id_ventor, $fecha = null){
		if($this->Main_model->is_cuadre_cerrado($id_ventor, $fecha)){
			header('Content-Type: application/json');
			echo json_encode(array('ok' => 0, 'error' => 'cuadre_cerrado', 'msg' => 'Cuadre cerrado: no se permiten movimientos'));
			return true;
		}
		return false;
	}

	public function add_aporte_capital(){
		$fecha = $_POST['fecha'];
		$id_ventor = $_POST['id_user'];
		$monto = $_POST['monto'];
		if($this->_block_if_cuadre_cerrado($id_ventor, $fecha)){ return; }
		$sql = $this->db->query('SELECT * FROM aporte_capital WHERE fecha="'.$fecha.'" AND id_user="'.$id_ventor.'"');
		if($sql->num_rows() == 0){
			$this->db->query('INSERT INTO aporte_capital (fecha,id_user,monto) VALUES ("'.$fecha.'","'.$id_ventor.'","'.$monto.'")');
			$diferencia = $monto;
		}else {
			$monto_anterior = $sql->result()[0]->monto;
			$diferencia = $monto - $monto_anterior;
			$this->db->query('UPDATE aporte_capital SET monto="'.$monto.'" WHERE fecha="'.$fecha.'" AND id_user="'.$id_ventor.'"');
		}
		$fecha2 = $_POST['fecha'].' 00:00:00';
		$sql2 = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_ventor.'" AND date>="'.$fecha2.'" AND status<>"1"');
		foreach ($sql2->result() as $key => $c) {
			$ci = (int)$c->ci+(int)$diferencia;
			$caja = (int)$c->caja+(int)$diferencia;
			$id = $c->id;
			$this->db->query('UPDATE cuadre SET ci="'.$ci.'",caja="'.$caja.'" WHERE id="'.$id.'"');
		}
		echo 1;
	}
	public function add_capital(){
		$level = $_SESSION['data_user']->level;
		if($level == 'admin'){
			$aporte_c = (int)$_POST['a_c'];
			$porcentaje = (int)$_POST['porcentaje'];
			$gastos = (int)$_POST['gastos'];
			$capitalG = (int)$_POST['capitalG'];
			$caja = $_POST['caja'];
			$id_ventor = $_POST['id_ventor'];
			$date =  date('Y-m-d H:i:s');
			$sql = $this->db->query('SELECT id FROM capital_diario WHERE fecha>="'.date('Y-m-d 00:00:00').'" AND id_ventor="'.$id_ventor.'" LIMIT 1');
			if($sql->num_rows() == 1){
				$id = $sql->result()[0]->id;
				 $this->db->query('UPDATE capital_diario SET fecha="'.$date.'",porcentaje="'.$porcentaje.'",caja="'.$caja.'",capital_g="'.$capitalG.'",aporte_c="'.$aporte_c.'",gastos="'.$gastos.'" WHERE id="'.$id.'"');
			} else {
				$this->db->query('INSERT INTO capital_diario (fecha,porcentaje,caja,capital_g,id_ventor,aporte_c,gastos) VALUES ("'.$date.'","'.$porcentaje.'","'.$caja.'","'.$capitalG.'","'.$id_ventor.'","'.$aporte_c.'","'.$gastos.'")');
			}
			echo 1;
		}
	}
	public function add_abono(){
		date_default_timezone_set('America/Bogota');
		$id = $_POST['id_card'];
		$card = $this->db->query('SELECT * FROM cards WHERE id="'.$id.'" LIMIT 1');
		if($card->num_rows() > 0){
			$fecha = date('Y-m-d H:i:s');
			$card = $card->result()[0];
			if($this->_block_if_cuadre_cerrado($card->id_ventor)){ return; }
			$pagos = $card->casillas;
			$n_cuotas = $card->n_cuotas;
			$monto = $_POST['abono'];
			$prestamo = $card->total;
			$info = (object)array('fecha'=>$fecha, 'val'=>$monto);
			$hoy = date('Y-m-d');
			$last_pago = explode(' ', $card->last_pay)[0];
			if ($hoy == $last_pago) {
				$last_pago = $monto + $card->val_last_pay;
			}else {
				$last_pago = $monto;
			}
			if($pagos == ''){
				$array[] = $info;
			}else {
				$array = json_decode($card->casillas);
				$array[] = $info;
			}
			$id_user = $card->id_ventor;
			$this->db->query('INSERT INTO casillas (date,id_user,id_card,val) VALUES ("'.$fecha.'","'.$id_user.'","'.$id.'","'.$monto.'")');
			$total_abonos = $this->db->query('SELECT SUM(val) AS total_abonos FROM casillas WHERE id_card="'.$id.'"')->result()[0]->total_abonos;
			$saldo_pendiente = $prestamo - $total_abonos;
			$cuotas_restantes = $n_cuotas - count($array);
			$casillas = $this->db->escape(json_encode($array));
			$this->db->query('UPDATE cards SET last_pay="'.$fecha.'",casillas='.$casillas.',cuotas_restantes="'.$cuotas_restantes.'",val_last_pay="'.$last_pago.'",saldo_pendiente="'.$saldo_pendiente.'" WHERE id="'.$id.'"');
			if (isset($this->goals)) { $this->goals->evaluate_for_user($id_user); }
			$data['saldo_pendiente'] = $saldo_pendiente;
			$data['last_pay'] = $last_pago;
			$data['ok'] = 1;
			if((float)$saldo_pendiente <= 0){
				$data['renewal_available'] = 1;
				$data['id_cliente'] = isset($card->id_cliente) ? (int)$card->id_cliente : 0;
				$data['id_card'] = (int)$id;
				$fotos_cli = $this->_normalize_fotos(isset($card->fotos) ? $card->fotos : null);
				$documento_id = '';
				if(!empty($card->id_cliente)){
					$cli = $this->db->query('SELECT documento_id, fotos FROM clientes WHERE id='.(int)$card->id_cliente.' LIMIT 1')->row();
					if($cli){
						$documento_id = isset($cli->documento_id) ? $cli->documento_id : '';
						$fotos_cli = $this->_normalize_fotos($cli->fotos);
					}
				}
				$data['documento_id'] = $documento_id;
				$data['fotos'] = $fotos_cli;
				$data['fotos_ok'] = $this->Main_model->cliente_has_required_fotos($fotos_cli) ? 1 : 0;
				$data['card'] = array(
					'nombre' => $card->nombre,
					'direccion' => $card->direccion,
					'tel' => $card->tel,
					'ocupacion' => $card->ocupacion,
					'prestamo' => $card->prestamo,
					'total' => $card->total,
					'pago_diario' => $card->pago_diario,
					'n_cuotas' => $card->n_cuotas,
					'id_ventor' => $card->id_ventor,
					'lat' => $card->lat,
					'lng' => $card->lng,
					'location_link' => isset($card->location_link) ? $card->location_link : ''
				);
			} else {
				$data['renewal_available'] = 0;
			}
			echo json_encode($data);
		}
	}
	public function add_cobrador(){
		$user = $this->db->escape($_POST['user']);
		$pass = md5($_POST['password']);
		$fecha = date('Y-m-d H:i:s');
		$this->db->query('INSERT INTO users (user,password,date,level) VALUES ('.$user.',"'.$pass.'","'.$fecha.'","ventor")');
		echo 1;
	}
	public function add_gasto(){
		ini_set('memory_limit', '8M');
		$fecha = date('Y-m-d H:i:s');
		$title = (string)$_POST['nombre'];
		$valor = $_POST['monto'];
		$descr = (string)$_POST['descripcion'];
		$id_user =  $_POST['id_user']== 0? $_SESSION['data_user']->id: $_POST['id_user'];
		if($this->_block_if_cuadre_cerrado($id_user)){ return; }
		$this->db->query('INSERT INTO gastos(nombre, monto, fecha, descripcion, id_user) VALUES ("'.$title.'","'.$valor.'","'.$fecha.'","'.$descr.'","'.$id_user.'")');
		$sql = $this->db->query('SELECT * FROM gastos ORDER BY id DESC LIMIT 1');
		echo json_encode($sql->result());
	}
	public function autocomplete(){
		$val = isset($_POST['term']) ? $_POST['term'] : '';
		$rows = $this->Main_model->list_borrowers($val);
		$array = [];
		foreach ($rows as $v) {
			$label = $v->nombre;
			if(!empty($v->documento_id)){ $label .= ' ('.$v->documento_id.')'; }
			$fotos = $this->_normalize_fotos(isset($v->fotos) ? $v->fotos : null);
			$fotos_flags = array(
				'documento' => !empty($fotos['documento']) ? 1 : 0,
				'casa' => !empty($fotos['casa']) ? 1 : 0,
				'trabajo' => !empty($fotos['trabajo']) ? 1 : 0
			);
			$array[] = array(
				'label' => $label,
				'value' => $v->id,
				'nombre' => $v->nombre,
				'tel' => $v->tel,
				'direccion' => $v->direccion,
				'ocupacion' => $v->ocupacion,
				'documento_id' => $v->documento_id,
				'fotos' => $fotos_flags,
				'fotos_ok' => $this->Main_model->cliente_has_required_fotos($fotos) ? 1 : 0
			);
		}
		echo json_encode($array);
	}

	public function cliente_fotos(){
		if(!isset($_SESSION['data_user'])){
			echo json_encode(array('ok'=>0)); return;
		}
		$id_cliente = isset($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : (int)$this->uri->segment(3);
		if($id_cliente <= 0){
			echo json_encode(array('ok'=>1, 'fotos'=>array('documento'=>0,'casa'=>0,'trabajo'=>0), 'fotos_ok'=>0));
			return;
		}
		$row = $this->db->query('SELECT fotos, documento_id FROM clientes WHERE id='.$id_cliente.' LIMIT 1')->row();
		$fotos = $this->_normalize_fotos($row ? $row->fotos : null);
		$flags = array(
			'documento' => !empty($fotos['documento']) ? 1 : 0,
			'casa' => !empty($fotos['casa']) ? 1 : 0,
			'trabajo' => !empty($fotos['trabajo']) ? 1 : 0
		);
		echo json_encode(array(
			'ok' => 1,
			'documento_id' => $row && isset($row->documento_id) ? $row->documento_id : '',
			'fotos' => $flags,
			'fotos_files' => $fotos,
			'fotos_ok' => $this->Main_model->cliente_has_required_fotos($fotos) ? 1 : 0
		));
	}

	public function save_cliente(){
		if(!isset($_SESSION['data_user'])){
			echo json_encode(array('ok'=>0)); return;
		}
		$id = $this->Main_model->upsert_cliente(array(
			'id_cliente' => isset($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : 0,
			'nombre' => isset($_POST['nombre']) ? $_POST['nombre'] : '',
			'direccion' => isset($_POST['direccion']) ? $_POST['direccion'] : '',
			'tel' => isset($_POST['tel']) ? $_POST['tel'] : (isset($_POST['telefono']) ? $_POST['telefono'] : ''),
			'ocupacion' => isset($_POST['ocupacion']) ? $_POST['ocupacion'] : '',
			'documento_id' => isset($_POST['documento_id']) ? $_POST['documento_id'] : ''
		));
		echo json_encode(array('ok'=>1, 'id'=>$id));
	}
	public function card_to_mora(){
		$id = $_POST['id_card'];
		$status = $_POST['status'];
		$this->db->query('UPDATE cards SET status="'.$status.'" WHERE id="'.$id.'"');
		echo json_encode(array('response'=>1));
	}
	public function change_date_gasto_ventor(){
		header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Cache-Control: post-check=0, pre-check=0", false);
		header("Pragma: no-cache");
		$this->output->cache(0);
		$this->output->delete_cache();
		$level = $_SESSION['data_user']->level;
		$f1 = $_POST['fecha'];
		$id_user = $this->uri->segment(3);
		$sql =  $this->Main_model->gastos_ventor_id($f1,$id_user);
		echo json_encode($sql->result());
	}
	public function change_day_cuadre(){
		if(isset($_SESSION['data_user'])){
			$f = $_POST['fecha'];
			$f1 = $_POST['fecha'].' 00:00:00';
			$f2 = $_POST['fecha_2'].' 23:59:59';
			$id_ventor = $_POST['id_user'];
			$cobros_dia = $this->db->query('SELECT SUM(val) as cobros FROM casillas WHERE (date BETWEEN "'.$f1.'" AND "'.$f2.'") AND id_user="'.$id_ventor.'"')->result()[0]->cobros;
			$prestamos = $this->db->query('SELECT SUM(cards.prestamo) AS prestamos FROM cards WHERE (date>="'.$f1.'" AND date<="'.$f2.'") AND id_ventor="'.$id_ventor.'"')->result()[0]->prestamos;
			$gastos = $this->db->query('SELECT SUM(monto) AS gastos FROM gastos WHERE (fecha>="'.$f1.'" AND fecha<="'.$f2.'") AND id_user="'.$id_ventor.'"')->result()[0]->gastos;
			$ac = $this->db->query('SELECT SUM(monto) AS ac  FROM aporte_capital WHERE fecha="'.$f.'" AND id_user="'.$id_ventor.'"')->result()[0]->ac;
			$cobrados = $this->Main_model->cobrados_ventor_id($id_ventor, $f);
			$sql2 = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_ventor.'" AND date<"'.$f1.'" ORDER BY date DESC LIMIT 1');
			if($sql2->num_rows()== 1){
				$ci = $sql2->result()[0]->caja;
			}else {
				$ci = 0;
			}
			$cuadre_row = $this->Main_model->cuadre_hoy($id_ventor, $f);
			$array = array(
				'ci' => (int)$ci,
				'cobros' => (int)$cobros_dia,
				'prestamos' => (int)$prestamos,
				'gastos' => (int)$gastos,
				'ac' => (int)$ac,
				'cobrados' => (int)$cobrados,
				'status' => $cuadre_row ? (int)$cuadre_row->status : 0
				);
			echo json_encode($array);
		}
	}
	public function change_date_gasto(){
		$level = $_SESSION['data_user']->level;
		$f1 = $_POST['fecha'];
		$sql =  $this->Main_model->gastos($f1);
		echo json_encode($sql->result());
	}
	public function check_user(){
		$user = $_POST['user'];
		$sql = $this->db->query('SELECT id FROM users WHERE user="'.$user.'" LIMIT 1');
		if($sql->num_rows() > 0){
			echo 1;
		} else {
			echo 0;
		}
	}
	public function confirmar_cuadre(){
		$hoy = date('Y-m-d');
		$id_ = $_POST['id_ventor'];
		$cobrados = $this->Main_model->cobrados_ventor_id($id_, $hoy);
		$this->db->query('UPDATE cuadre SET status="1", cobrados="'.(int)$cobrados.'" WHERE id_user="'.$id_.'" AND date>="'.$hoy.' 00:00:00"');
		echo 1;
	}

	public function reabrir_cuadre(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0, 'msg'=>'Solo admin'));
			return;
		}
		$id_ = (int)$_POST['id_ventor'];
		$hoy = date('Y-m-d 00:00:00');
		$this->db->query('UPDATE cuadre SET status="0" WHERE id_user="'.$id_.'" AND date>="'.$hoy.'"');
		echo json_encode(array('ok'=>1));
	}

	public function crear_tarjeta(){
		if(isset($_SESSION['data_user'])){

			$fecha = $_POST['fecha'].' '.date('H:i:s');
			$name = $_POST['name'];
			$direccion = $_POST['direccion'];
			$tel = $_POST['tel'];
			$ocupacion = $_POST['ocupacion'];
			$prestamo = $_POST['prestamo'];
			$total = $_POST['total'];
			$diario = $_POST['diario'];
			$n_cuotas = $_POST['n_cuotas'];
			$id_ventor = $_POST['id_ventor'];
			if($this->_block_if_cuadre_cerrado($id_ventor)){ return; }
			$documento_id = isset($_POST['documento_id']) ? trim($_POST['documento_id']) : '';
			$id_cliente_in = isset($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : 0;
			$cliente_existente = isset($_POST['cliente_existente']) ? (int)$_POST['cliente_existente'] : 0;
			$id_card_origen = isset($_POST['id_card_origen']) ? (int)$_POST['id_card_origen'] : 0;
			$lat = isset($_POST['lat']) ? $_POST['lat'] : 'null';
			$lng = isset($_POST['lng']) ? $_POST['lng'] : 'null';
			$location_link = isset($_POST['location_link']) ? trim($_POST['location_link']) : '';
			$parsed = $this->_parse_location_link($location_link);
			if($parsed['lat'] !== null && ($lat === 'null' || $lat === '' || $lat === null)){
				$lat = $parsed['lat'];
				$lng = $parsed['lng'];
			}
			if($cliente_existente === 1){
				if($id_cliente_in <= 0){
					echo json_encode(array(
						'ok' => 0,
						'response' => 0,
						'error' => 'cliente_requerido',
						'msg' => 'Selecciona un cliente existente'
					));
					return;
				}
				$existing_cli = $this->db->query('SELECT id FROM clientes WHERE id='.$id_cliente_in.' LIMIT 1')->row();
				if(!$existing_cli){
					echo json_encode(array(
						'ok' => 0,
						'response' => 0,
						'error' => 'cliente_no_encontrado',
						'msg' => 'El cliente seleccionado no existe'
					));
					return;
				}
			}
			$id_cliente = $this->Main_model->upsert_cliente(array(
				'id_cliente' => $id_cliente_in,
				'nombre' => $name,
				'direccion' => $direccion,
				'tel' => $tel,
				'ocupacion' => $ocupacion,
				'documento_id' => $documento_id
			));
			$cli = $this->db->query('SELECT fotos FROM clientes WHERE id='.(int)$id_cliente.' LIMIT 1')->row();
			$existing_fotos = $this->_normalize_fotos($cli ? $cli->fotos : null);
			$effective = $existing_fotos;
			foreach(array('documento','casa','trabajo') as $tipo){
				if($this->_upload_present($tipo)){
					$effective[$tipo] = '__pending__';
				}
			}
			if(!$this->Main_model->cliente_has_required_fotos($effective)){
				echo json_encode(array(
					'ok' => 0,
					'response' => 0,
					'error' => 'docs_requeridos',
					'msg' => 'Se requieren las fotos de Documento, Casa y Trabajo'
				));
				return;
			}
			$fotos_empty = json_encode(array('documento' => null, 'casa' => null, 'trabajo' => null));
			$this->db->query('INSERT INTO cards 
				(date,nombre,direccion,ocupacion,tel,prestamo,total,pago_diario,n_cuotas,saldo_pendiente,cuotas_restantes,id_ventor,id_cliente,id_card_origen,lat,lng,location_link,fotos) VALUES 
				('.$this->db->escape($fecha).','.$this->db->escape($name).','.$this->db->escape($direccion).','.$this->db->escape($ocupacion).','.$this->db->escape($tel).','.$this->db->escape($prestamo).','.$this->db->escape($total).','.$this->db->escape($diario).','.$this->db->escape($n_cuotas).','.$this->db->escape($total).','.$this->db->escape($n_cuotas).','.$this->db->escape($id_ventor).','.(int)$id_cliente.','.($id_card_origen > 0 ? (int)$id_card_origen : 'NULL').','.$this->db->escape($lat).','.$this->db->escape($lng).','.$this->db->escape($location_link).','.$this->db->escape($fotos_empty).')
			');
			$id = $this->db->insert_id();
			$uploaded = $this->_save_typed_card_photos($id);
			$fotos = $this->Main_model->merge_fotos($existing_fotos, $uploaded);
			$this->db->where('id', $id)->update('cards', array('fotos' => json_encode($fotos)));
			$this->db->where('id', $id_cliente)->update('clientes', array('fotos' => json_encode($fotos)));
			if (isset($this->goals)) { $this->goals->evaluate_for_user($id_ventor); }
			$array = array(
				'response' => 1,
				'ok' => 1,
				'id' => $id,
				'id_cliente' => $id_cliente,
				'fotos' => $fotos
			);
			echo json_encode($array);
		}
	}

	public function upload_card_fotos(){
		if(!isset($_SESSION['data_user'])){
			echo json_encode(array('response' => 0, 'msg' => 'No autorizado'));
			return;
		}
		$id_card = isset($_POST['id_card']) ? (int)$_POST['id_card'] : 0;
		if($id_card <= 0){
			echo json_encode(array('response' => 0, 'msg' => 'Tarjeta invalida'));
			return;
		}
		$card = $this->db->query('SELECT * FROM cards WHERE id='.(int)$id_card.' LIMIT 1')->row();
		if(!$card){
			echo json_encode(array('response' => 0, 'msg' => 'Tarjeta no encontrada'));
			return;
		}
		$fotos = $this->_normalize_fotos($card->fotos);
		$uploaded = $this->_save_typed_card_photos($id_card);
		$fotos = $this->Main_model->merge_fotos($fotos, $uploaded);
		$this->db->where('id', $id_card)->update('cards', array('fotos' => json_encode($fotos)));
		$id_cliente = isset($card->id_cliente) ? (int)$card->id_cliente : 0;
		if($id_cliente <= 0){
			$cliente = $this->Main_model->ensure_cliente_for_card($card);
			$id_cliente = $cliente ? (int)$cliente->id : 0;
		}
		if($id_cliente > 0){
			$cli = $this->db->query('SELECT fotos FROM clientes WHERE id='.$id_cliente.' LIMIT 1')->row();
			$cli_fotos = $this->Main_model->merge_fotos($cli ? $cli->fotos : null, $fotos);
			$this->db->where('id', $id_cliente)->update('clientes', array('fotos' => json_encode($cli_fotos)));
		}
		$urls = array();
		foreach($fotos as $tipo => $file){
			$urls[$tipo] = $file ? base_url().'assets/imgClient/'.$file : null;
		}
		echo json_encode(array(
			'response' => 1,
			'fotos' => $fotos,
			'urls' => $urls
		));
	}

	public function update_location_link(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('response' => 0, 'msg' => 'Solo admin puede editar ubicacion'));
			return;
		}
		$id_card = isset($_POST['id_card']) ? (int)$_POST['id_card'] : 0;
		$location_link = isset($_POST['location_link']) ? trim($_POST['location_link']) : '';
		if($id_card <= 0){
			echo json_encode(array('response' => 0, 'msg' => 'Tarjeta invalida'));
			return;
		}
		$data = array('location_link' => $location_link);
		$parsed = $this->_parse_location_link($location_link);
		if($parsed['lat'] !== null){
			$data['lat'] = $parsed['lat'];
			$data['lng'] = $parsed['lng'];
		}
		$this->db->where('id', $id_card)->update('cards', $data);
		echo json_encode(array(
			'response' => 1,
			'location_link' => $location_link,
			'lat' => isset($data['lat']) ? $data['lat'] : null,
			'lng' => isset($data['lng']) ? $data['lng'] : null
		));
	}
	public function delete_card(){
		$id = $_POST['id'];
		$card = $this->db->query('SELECT id_ventor, date FROM cards WHERE id="'.$id.'" LIMIT 1')->row();
		if($card){
			$fecha_card = explode(' ', $card->date)[0];
			if($fecha_card === date('Y-m-d') && $this->_block_if_cuadre_cerrado($card->id_ventor)){ return; }
		}
		$this->db->query('DELETE FROM cards WHERE id="'.$id.'"');
		$this->db->query('DELETE FROM casillas WHERE id_card="'.$id.'"');
		echo 1;
	}
	public function delete_gasto(){
		ini_set('memory_limit', '8M');
		$level = $_SESSION['data_user']->level;
		$id = $_POST['id'];
		$gasto = $this->db->query('SELECT id_user, fecha FROM gastos WHERE id="'.$id.'" LIMIT 1')->row();
		if($gasto){
			$fecha_g = explode(' ', $gasto->fecha)[0];
			if($fecha_g === date('Y-m-d') && $this->_block_if_cuadre_cerrado($gasto->id_user)){ return; }
		}
		if($level=='admin'){
			$this->db->query('DELETE FROM gastos WHERE id="'.$id.'"');
		}else{
			$this->db->query('DELETE FROM gastos WHERE id="'.$id.'" AND fecha>="'.date('Y-m-d 00:00:00').'"');
		}
		echo 1;
	}
	public function edit_date_card(){
		$fecha = $_POST['fecha'].' 00:00:00';
		$id = $_POST['id_card'];
		$this->db->query('UPDATE cards SET date="'.$fecha.'" WHERE id="'.$id.'"');
		echo json_encode(array('response'=>1));
	}
	public function edit_input_card(){
		$val = $_POST['val'];
		$columna = $_POST['column'];
		$id_card = $_POST['id_card'];
		$allowed = array('nombre','direccion','tel','ocupacion','lat','lng','documento_id');
		if(!in_array($columna, $allowed, true)){
			echo json_encode(array('response'=>0, 'msg'=>'Columna no permitida'));
			return;
		}
		if(($columna === 'lat' || $columna === 'lng' || $columna === 'location_link')
			&& (!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin')){
			echo json_encode(array('response'=>0, 'msg'=>'Solo admin puede editar ubicacion'));
			return;
		}
		$card = $this->db->query('SELECT * FROM cards WHERE id='.(int)$id_card.' LIMIT 1')->row();
		if(!$card){
			echo json_encode(array('response'=>0, 'msg'=>'Tarjeta no encontrada'));
			return;
		}
		if($columna === 'documento_id'){
			$id_cliente = isset($card->id_cliente) ? (int)$card->id_cliente : 0;
			if($id_cliente <= 0){
				$cli = $this->Main_model->ensure_cliente_for_card($card);
				$id_cliente = $cli ? (int)$cli->id : 0;
			}
			if($id_cliente > 0){
				$this->db->where('id', $id_cliente)->update('clientes', array(
					'documento_id' => $val,
					'updated_at' => date('Y-m-d H:i:s')
				));
			}
			echo json_encode(array('response'=>1));
			return;
		}
		$this->db->where('id', (int)$id_card)->update('cards', array($columna => $val));
		$cliente_cols = array('nombre','direccion','tel','ocupacion');
		if(in_array($columna, $cliente_cols, true)){
			$id_cliente = isset($card->id_cliente) ? (int)$card->id_cliente : 0;
			if($id_cliente <= 0){
				$cli = $this->Main_model->ensure_cliente_for_card($card);
				$id_cliente = $cli ? (int)$cli->id : 0;
			}
			if($id_cliente > 0){
				$this->db->where('id', $id_cliente)->update('clientes', array(
					$columna => $val,
					'updated_at' => date('Y-m-d H:i:s')
				));
			}
		}
		echo json_encode(array('response'=>1));
	}
	public function load_card(){
		$id_card = $this->uri->segment(3);
		$data['card'] = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'" LIMIT 1')->result()[0];
		$data['cliente'] = $this->Main_model->ensure_cliente_for_card($data['card']);
		if(!empty($data['card']->id_cliente)){
			$data['card'] = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'" LIMIT 1')->result()[0];
		}
		$data['casillas'] = $this->db->query('SELECT * FROM casillas WHERE id_card="'.$id_card.'" ORDER BY id ASC');
		$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($data['card']->id_ventor) ? 1 : 0;
		$this->load->view('admin/manage_card',$data);
	}
	public function load_view(){
		$view = $_POST['view'];
		$data['level'] = $_SESSION['data_user']->level;
		if($view=='prestamos'){
			$data['clientes'] = $this->Main_model->list_prestamos();
		}else if($view=='gastos'){
			$hoy = date('Y-m-d');
			$data['gastos'] = $this->Main_model->gastos($hoy)->result();
		}else if($view=='cuadre'){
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
		}else if($view=='lista'){
			$data['clientes'] = $this->Main_model->list_cards();
			$data['cuadre_cerrado'] = $this->Main_model->is_cuadre_cerrado($_SESSION['data_user']->id) ? 1 : 0;
		}
		$this->load->view('admin/'.$view,$data,false);
	}
	public function order_tr(){
		foreach ($_POST['pos'] as $key => $c) {
			$id = $c['id'];
			$pos = $c['pos'];
			$this->db->query('UPDATE cards SET pos="'.$pos.'" WHERE id="'.$id.'"');
		}
		echo 1;
	}
	public function prestamos_ventor(){
		$f = $_POST['fecha'];
		$f1 = $f.' 00:00:0a0';
		$f2 = $f.' 23:59:59';
		$id_user = $_POST['id_user'];
		$sql  = $this->db->query('SELECT * FROM cards WHERE (date BETWEEN "'.$f1.'" AND "'.$f2.'") AND  id_ventor="'.$id_user.'"');
		echo json_encode($sql->result());
	}
	public function remove_abono(){
		$array = [];
		$id = $_POST['id'];
		$f = $_POST['date'];
		$f1 = $f.' 00:00:00';
		$abono = $this->db->query('SELECT * FROM casillas WHERE id="'.$id.'"')->result()[0];
		$id_user = $abono->id_user;
		if($this->_block_if_cuadre_cerrado($id_user, $f)){ return; }
		$id_card = $abono->id_card;
		$this->db->query('DELETE FROM casillas WHERE id="'.$id.'"');
		$total_pagos = $this->db->query('SELECT SUM(val) AS pagos FROM casillas WHERE id_card="'.$id_card.'"')->result()[0]->pagos;
		$pagos_dia = $this->db->query('SELECT SUM(val) AS pagos FROM casillas WHERE date>="'.$f1.'" AND id_card="'.$id_card.'"')->result()[0]->pagos;
		$sql = $this->db->query('SELECT date FROM casillas WHERE id_card ="'.$id_card.'" ORDER BY date DESC LIMIT 1');
		$last_pago =  $sql->num_rows()>0? $sql->result()[0]->date : '0000-00-00 00:00:00';
		$sql2 = $this->db->query('SELECT date,val FROM casillas WHERE id_card="'.$id_card.'"');
		foreach ($sql2->result() as $key => $p) {
			$fecha = $p->date;
			$monto = $p->val;
			$info = (object)array('fecha'=>$fecha, 'val'=>$monto);
			$array[] = $info;
		}
		$card = $this->db->query('SELECT * FROM cards WHERE id="'.$id_card.'"')->result()[0];
		$pendiente = $card->total - $total_pagos;
		$pagos = $this->db->escape(json_encode($array));
		$this->db->query('UPDATE cards SET val_last_pay="'.$pagos_dia.'",saldo_pendiente="'.$pendiente.'", last_pay="'.$last_pago.'",casillas="'.$pagos.'" WHERE id="'.$id_card.'"');
		$this->_cuadre_ventor($id_user);
		if (isset($this->goals)) { $this->goals->evaluate_for_user($id_user); }
		echo 1;
	}
	public function save_edit_gasto(){
		$level = $_SESSION['data_user']->level;
		if($level=='admin'){
			$title = (string)$_POST['nombre'];
			$valor = $_POST['monto'];
			$descr = (string)$_POST['descripcion'];
			$id = $_POST['id'];
			$gasto = $this->db->query('SELECT id_user, fecha FROM gastos WHERE id="'.$id.'" LIMIT 1')->row();
			if($gasto){
				$fecha_g = explode(' ', $gasto->fecha)[0];
				if($fecha_g === date('Y-m-d') && $this->_block_if_cuadre_cerrado($gasto->id_user)){ return; }
			}
			$this->db->query('UPDATE gastos SET nombre="'.$title.'",monto="'.$valor.'",descripcion="'.$descr.'" WHERE id="'.$id.'"');
			echo 1;
		}
	}
	public function update_cuadre_ventor(){
		$id_ventor = $_POST['id_user'];
		$fecha = $_POST['fecha'].' 23:59:59';
		$f1 = $_POST['fecha'].' 00:00:00';
		$cobros = $_POST['datos']['cobros'];
		$prestamos = $_POST['datos']['prestamos'];
		$gastos = $_POST['datos']['gastos'];
		$ci = $_POST['datos']['ci'];
		$caja = $_POST['datos']['caja'];
		//cuadres siguientes
		$sql = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_ventor.'" AND date >= "'.$f1.'" ORDER BY id ASC LIMIT 2');

		//Cuadre del dia
		$sql_ = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_ventor.'" AND date>="'.$f1.'" AND date <= "'.$fecha.'" LIMIT 1');


		//Cuadre anterior
		$sql_last = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_ventor.'" AND date <="'.$f1.'" ORDER BY id DESC LIMIT 1');

		if($sql_->num_rows() == 0){
			$this->db->query('INSERT INTO cuadre (id_user,recogida,prestamos,gastos,caja,date,ci) VALUES ("'.$id_ventor.'","'.$cobros.'","'.$prestamos.'","'.$gastos.'","'.$caja.'","'.$fecha.'","'.$ci.'")');
		}else {
			$id = $sql_->result()[0]->id;
			$this->db->query('UPDATE cuadre SET ci="'.$ci.'",caja="'.$caja.'" WHERE id_user="'.$id_ventor.'" AND date="'.$fecha.'"');
			
		}
		if ($sql->num_rows() > 0) {

			if($sql_->num_rows() == 1){
				$last = $sql_->result()[0];
				$ci_last = $last->ci;
				$ca_last = $last->caja;
				$ci_dife = $ci - $ci_last;
				$ca_dife = $caja - $ca_last;
			} else {
				$ci_dife = $ci;
				$ca_dife = $caja;
			}


			if($ci_dife != 0 || $ca_dife != 0){
				$sql2 = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_ventor.'" AND date>="'.$fecha.'"');
				foreach ($sql2->result() as $k => $v) {
					$id = $v->id;
					$ci_ = $v->ci+$ci_dife;
					$ca_ =	$v->caja+$ca_dife;
					$this->db->query('UPDATE cuadre SET ci="'.$ci_.'",caja="'.$ca_.'" WHERE id="'.$id.'"');
				}
			} 
		}
		echo 1;
	}
	public function update_user(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0)); return;
		}
		$user = $this->db->escape($_POST['user']);
		$pass = isset($_POST['password']) ? md5($_POST['password']) : '';
		$id = $_POST['id_user'];
		$location_exempt = isset($_POST['location_exempt']) ? (int)$_POST['location_exempt'] : null;
		$set = 'user='.$user;
		if($pass != '' && isset($_POST['password']) && $_POST['password'] !== ''){
			$set .= ', password="'.$pass.'"';
		}
		if($location_exempt !== null){
			$set .= ', location_exempt="'.(int)$location_exempt.'"';
		}
		$this->db->query('UPDATE users SET '.$set.' WHERE id="'.$id.'"');
		echo 1;
	}

	public function movimientos_dia(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0)); return;
		}
		$id_user = (int)$_POST['id_user'];
		$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');
		$items = $this->Main_model->movimientos_dia($id_user, $fecha);
		echo json_encode(array('ok'=>1, 'items'=>$items));
	}

	public function ping_location(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'ventor'){
			echo json_encode(array('ok'=>0)); return;
		}
		$user = $this->Main_model->user($_SESSION['data_user']->id);
		if(!empty($user->location_exempt)){
			echo json_encode(array('ok'=>1, 'exempt'=>1)); return;
		}
		$lat = isset($_POST['lat']) ? (float)$_POST['lat'] : 0;
		$lng = isset($_POST['lng']) ? (float)$_POST['lng'] : 0;
		$accuracy = isset($_POST['accuracy']) ? (float)$_POST['accuracy'] : null;
		if($lat == 0 && $lng == 0){
			echo json_encode(array('ok'=>0, 'msg'=>'coords')); return;
		}
		$now = date('Y-m-d H:i:s');
		$this->db->query(
			'INSERT INTO user_locations (id_user,lat,lng,accuracy,created_at) VALUES ('.
			(int)$_SESSION['data_user']->id.','.$lat.','.$lng.','.($accuracy !== null ? $accuracy : 'NULL').','.$this->db->escape($now).')'
		);
		echo json_encode(array('ok'=>1));
	}

	public function location_status(){
		if(!isset($_SESSION['data_user'])){
			echo json_encode(array('ok'=>0)); return;
		}
		$user = $this->Main_model->user($_SESSION['data_user']->id);
		echo json_encode(array(
			'ok' => 1,
			'level' => $user->level,
			'exempt' => !empty($user->location_exempt) ? 1 : 0,
			'required' => ($user->level === 'ventor' && empty($user->location_exempt)) ? 1 : 0
		));
	}

	public function ubicaciones_historial(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0)); return;
		}
		$id_user = (int)$_POST['id_user'];
		$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');
		$f1 = $fecha.' 00:00:00';
		$f2 = $fecha.' 23:59:59';
		$rows = $this->db->query(
			'SELECT lat, lng, accuracy, created_at FROM user_locations
			 WHERE id_user='.$id_user.' AND created_at>="'.$f1.'" AND created_at<="'.$f2.'"
			 ORDER BY created_at ASC'
		)->result();
		echo json_encode(array('ok'=>1, 'points'=>$rows));
	}

	public function save_periodo(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0)); return;
		}
		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
		$nombre = trim($_POST['nombre']);
		$fecha_inicio = $_POST['fecha_inicio'];
		$fecha_fin = $_POST['fecha_fin'];
		$status = isset($_POST['status']) ? (int)$_POST['status'] : 1;
		$now = date('Y-m-d H:i:s');
		if($id > 0){
			$this->db->query(
				'UPDATE periodos SET nombre='.$this->db->escape($nombre).', fecha_inicio='.$this->db->escape($fecha_inicio).
				', fecha_fin='.$this->db->escape($fecha_fin).', status='.$status.' WHERE id='.$id
			);
		} else {
			$this->db->query(
				'INSERT INTO periodos (nombre,fecha_inicio,fecha_fin,status,created_at) VALUES ('.
				$this->db->escape($nombre).','.$this->db->escape($fecha_inicio).','.$this->db->escape($fecha_fin).','.$status.','.$this->db->escape($now).')'
			);
			$id = $this->db->insert_id();
		}
		echo json_encode(array('ok'=>1, 'id'=>$id));
	}

	public function delete_periodo(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0)); return;
		}
		$id = (int)$_POST['id'];
		$this->db->query('DELETE FROM periodos WHERE id='.$id);
		echo json_encode(array('ok'=>1));
	}

	public function save_metas(){
		if(!isset($_SESSION['data_user']) || $_SESSION['data_user']->level !== 'admin'){
			echo json_encode(array('ok'=>0)); return;
		}
		$tipo = $_POST['tipo'];
		$nombre = isset($_POST['nombre']) ? $_POST['nombre'] : $tipo;
		$niveles = isset($_POST['niveles']) ? $_POST['niveles'] : array();
		if(is_string($niveles)){
			$niveles = json_decode($niveles, true);
		}
		if(!is_array($niveles)){ $niveles = array(); }
		$meta = $this->db->query('SELECT * FROM metas WHERE tipo='.$this->db->escape($tipo).' LIMIT 1')->row();
		$now = date('Y-m-d H:i:s');
		if(!$meta){
			$this->db->query(
				'INSERT INTO metas (tipo,nombre,activo,created_at) VALUES ('.
				$this->db->escape($tipo).','.$this->db->escape($nombre).',1,'.$this->db->escape($now).')'
			);
			$id_meta = $this->db->insert_id();
		} else {
			$id_meta = (int)$meta->id;
			$this->db->query('UPDATE metas SET nombre='.$this->db->escape($nombre).', activo=1 WHERE id='.$id_meta);
			$this->db->query('DELETE FROM meta_niveles WHERE id_meta='.$id_meta);
		}
		$orden = 0;
		foreach($niveles as $n){
			$umbral = isset($n['umbral']) ? (float)$n['umbral'] : 0;
			$puntos = isset($n['puntos']) ? (int)$n['puntos'] : 0;
			$this->db->query(
				'INSERT INTO meta_niveles (id_meta,umbral,puntos,orden) VALUES ('.$id_meta.','.$umbral.','.$puntos.','.$orden.')'
			);
			$orden++;
		}
		echo json_encode(array('ok'=>1, 'id_meta'=>$id_meta));
	}

	public function metas_progreso_data(){
		if(!isset($_SESSION['data_user'])){
			echo json_encode(array('ok'=>0)); return;
		}
		$level = $_SESSION['data_user']->level;
		if($level !== 'admin' && $level !== 'ventor'){
			echo json_encode(array('ok'=>0)); return;
		}
		$id_user = isset($_POST['id_user']) ? (int)$_POST['id_user'] : 0;
		if($level === 'ventor'){
			$id_user = (int)$_SESSION['data_user']->id;
		}
		$tipos = array('clientes_dia', 'prestamos_semana');
		$goals = array();
		foreach($tipos as $tipo){
			$meta = $this->db->query(
				'SELECT * FROM metas WHERE tipo='.$this->db->escape($tipo).' AND activo=1 LIMIT 1'
			)->row();
			if(!$meta){ continue; }
			$id_meta = (int)$meta->id;
			$niveles = $this->db->query(
				'SELECT umbral, puntos, orden FROM meta_niveles WHERE id_meta='.$id_meta.' ORDER BY umbral ASC'
			)->result();
			$niveles_out = array();
			foreach($niveles as $n){
				$niveles_out[] = array(
					'umbral' => (float)$n->umbral,
					'puntos' => (int)$n->puntos,
					'orden' => (int)$n->orden
				);
			}
			$current = null;
			$history = array();
			if($id_user > 0){
				$q = 'SELECT mp.*, u.user FROM meta_puntos mp INNER JOIN users u ON u.id=mp.id_user
					WHERE mp.id_meta='.$id_meta.' AND mp.id_user='.$id_user.'
					ORDER BY mp.periodo_key DESC LIMIT 15';
				$rows = $this->db->query($q)->result();
				if(!empty($rows)){
					$top = $rows[0];
					$current = array(
						'periodo_key' => $top->periodo_key,
						'valor_alcanzado' => (float)$top->valor_alcanzado,
						'puntos' => (int)$top->puntos,
						'user' => $top->user
					);
				}
				foreach($rows as $r){
					$history[] = array(
						'periodo_key' => $r->periodo_key,
						'user' => $r->user,
						'id_user' => (int)$r->id_user,
						'valor_alcanzado' => (float)$r->valor_alcanzado,
						'puntos' => (int)$r->puntos
					);
				}
			} else {
				// Todos: latest row per user
				$rows = $this->db->query(
					'SELECT mp.*, u.user FROM meta_puntos mp
					 INNER JOIN users u ON u.id=mp.id_user
					 INNER JOIN (
						SELECT id_user, MAX(periodo_key) AS pk FROM meta_puntos WHERE id_meta='.$id_meta.' GROUP BY id_user
					 ) latest ON latest.id_user=mp.id_user AND latest.pk=mp.periodo_key
					 WHERE mp.id_meta='.$id_meta.'
					 ORDER BY u.user ASC'
				)->result();
				foreach($rows as $r){
					$history[] = array(
						'periodo_key' => $r->periodo_key,
						'user' => $r->user,
						'id_user' => (int)$r->id_user,
						'valor_alcanzado' => (float)$r->valor_alcanzado,
						'puntos' => (int)$r->puntos
					);
				}
			}
			$goals[] = array(
				'tipo' => $meta->tipo,
				'nombre' => $meta->nombre,
				'niveles' => $niveles_out,
				'current' => $current,
				'history' => $history
			);
		}
		echo json_encode(array('ok'=>1, 'id_user'=>$id_user, 'goals'=>$goals));
	}

	public function check_cuadre_status(){
		$id_ventor = isset($_POST['id_ventor']) ? (int)$_POST['id_ventor'] : (int)$_SESSION['data_user']->id;
		$cerrado = $this->Main_model->is_cuadre_cerrado($id_ventor) ? 1 : 0;
		echo json_encode(array('ok'=>1, 'cerrado'=>$cerrado));
	}

	//Meotodos funcionales de ajax

	public function _cuadre_ventor($id_ventor){
		$hoy = date('Y-m-d');
		$data['ac'] = (int)$this->db->query('SELECT SUM(monto) AS total FROM aporte_capital WHERE id_user="'.$id_ventor.'" AND fecha="'.$hoy.'"')->result()[0]->total;
		$data['recogida'] = $this->Main_model->recogida_ventor_id($id_ventor);
		$data['gastos'] = $this->Main_model->gastos_ventor_id_sum($id_ventor);
		$data['total_prestamos'] = $this->Main_model->prestamos_dia_ventor_id($id_ventor);
		$data['caja_inicial'] = $this->Main_model->caja_inicial_ventor_id($id_ventor);
		$data['cobrados'] = $this->Main_model->cobrados_ventor_id($id_ventor);
		$data['caja'] = $data['caja_inicial'] + $data['recogida'] - $data['total_prestamos'] - $data['gastos'];
		$this->Main_model->cuadre_ventor($data,$id_ventor);
	}

	/**
	 * Best-effort parse of Google Maps / WhatsApp share URLs into lat/lng.
	 */
	private function _parse_location_link($url){
		$result = array('lat' => null, 'lng' => null);
		if($url === '' || $url === null){ return $result; }
		if(preg_match('/@(-?\d+\.?\d*),(-?\d+\.?\d*)/', $url, $m)){
			$result['lat'] = $m[1];
			$result['lng'] = $m[2];
			return $result;
		}
		if(preg_match('/[?&](?:q|query|ll)=(-?\d+\.?\d*)[,+\s](-?\d+\.?\d*)/', $url, $m)){
			$result['lat'] = $m[1];
			$result['lng'] = $m[2];
			return $result;
		}
		if(preg_match('/(-?\d{1,2}\.\d+)[,+\s](-?\d{1,3}\.\d+)/', $url, $m)){
			$result['lat'] = $m[1];
			$result['lng'] = $m[2];
		}
		return $result;
	}

	private function _normalize_fotos($raw){
		return $this->Main_model->normalize_fotos_json($raw);
	}

	private function _upload_present($tipo){
		$field = 'foto_'.$tipo;
		return isset($_FILES[$field]) && isset($_FILES[$field]['error']) && $_FILES[$field]['error'] === UPLOAD_ERR_OK;
	}

	/**
	 * Save typed uploads foto_documento / foto_casa / foto_trabajo (max 1024px).
	 */
	private function _save_typed_card_photos($id_card){
		$fotos = array('documento' => null, 'casa' => null, 'trabajo' => null);
		$dir = FCPATH.'assets/imgClient/';
		if(!is_dir($dir)){
			@mkdir($dir, 0755, true);
		}
		$this->load->library('upload');
		$this->load->library('image_lib');
		foreach(array('documento','casa','trabajo') as $tipo){
			$field = 'foto_'.$tipo;
			if(!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK){
				continue;
			}
			$config = array(
				'upload_path' => $dir,
				'allowed_types' => 'jpg|jpeg|png|webp',
				'file_name' => 'card'.$id_card.'_'.$tipo.'_'.time().'_'.mt_rand(100,999),
				'overwrite' => FALSE,
				'max_size' => 8192,
			);
			$this->upload->initialize($config);
			if(!$this->upload->do_upload($field)){
				continue;
			}
			$fileName = $this->upload->data('file_name');
			$this->_resize_card_photo($dir.$fileName);
			$fotos[$tipo] = $fileName;
		}
		return $fotos;
	}

	private function _resize_card_photo($path){
		if(!is_file($path)){ return; }
		$info = @getimagesize($path);
		if(!$info){ return; }
		$w = (int)$info[0];
		$h = (int)$info[1];
		if($w <= 1024 && $h <= 1024){ return; }
		$config = array(
			'image_library' => 'gd2',
			'source_image' => $path,
			'maintain_ratio' => TRUE,
			'quality' => '80%',
			'width' => 1024,
			'height' => 1024,
			'master_dim' => ($w >= $h) ? 'width' : 'height',
		);
		$this->image_lib->clear();
		$this->image_lib->initialize($config);
		$this->image_lib->resize();
	}
 	
}

/* End of file Ajax */
/* Location: ./application/controllers/Ajax */

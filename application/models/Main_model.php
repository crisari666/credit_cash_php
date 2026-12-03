<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main_model extends CI_Model {

	public function __construct(){
		parent::__construct();
	}
	public function aporte_capital_ventor_id($id_user){
		$hoy = date('Y-m-d');
		$sql = $this->db->query('SELECT SUM(aporte_capital.monto) AS ac FROM aporte_capital WHERE id_user="'.$id_user.'" AND fecha="'.$hoy.'"')->result()[0]->ac;
		return $sql;
	}
	public function capital_tarjetas_ventor($id_user){
		$sql = $this->db->query('SELECT SUM(cards.saldo_pendiente) AS pendientes FROM cards WHERE id_ventor="'.$id_user.'" AND saldo_pendiente<>"0"')->result()[0]->pendientes;
		return $sql;
	}
	public function capital_tarjetas_ventor_porcentaje($id_user){
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(cards.prestamo) AS prestamos FROM cards WHERE id_ventor="'.$id_user.'" AND saldo_pendiente<>"0" AND (date BETWEEN "'.$f1.'" AND "'.$f2.'")')->result()[0]->prestamos;
		return $sql;
	}
	public function cuadre_hoy($id_user, $fecha = null){
		if($fecha === null){
			$fecha = date('Y-m-d');
		}
		$f1 = $fecha.' 00:00:00';
		$sql = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.(int)$id_user.'" AND date>="'.$f1.'" ORDER BY id DESC LIMIT 1');
		if($sql->num_rows() === 1){
			return $sql->row();
		}
		return null;
	}

	public function is_cuadre_cerrado($id_user, $fecha = null){
		$row = $this->cuadre_hoy($id_user, $fecha);
		return $row && (string)$row->status === '1';
	}

	public function cobrados_ventor_id($id_user, $fecha = null){
		if($fecha === null){
			$fecha = date('Y-m-d');
		}
		$f1 = $fecha.' 00:00:00';
		$f2 = $fecha.' 23:59:59';
		$row = $this->db->query(
			'SELECT COUNT(DISTINCT C.id_card) AS cobrados FROM casillas AS C
			 INNER JOIN cards ON cards.id=C.id_card
			 WHERE cards.id_ventor="'.(int)$id_user.'" AND C.date>="'.$f1.'" AND C.date<="'.$f2.'"'
		)->row();
		return (int)($row && $row->cobrados ? $row->cobrados : 0);
	}

	public function cuadre_ventor($data,$id_user){
		$hoy = date('Y-m-d 00:00:00');
		$fecha = date('Y-m-d H:i:s');
		$cobrados = isset($data['cobrados']) ? (int)$data['cobrados'] : $this->cobrados_ventor_id($id_user);
		$sql = $this->db->query('SELECT * FROM cuadre WHERE date>="'.$hoy.'" AND id_user="'.$id_user.'" LIMIT 1');
		if($sql->num_rows() == 1){
			$row = $sql->result()[0];
			// Confirmed cuadre: do not overwrite money totals
			if((string)$row->status === '1'){
				return;
			}
			$id = $row->id;
			$this->db->query('UPDATE cuadre SET recogida="'.$data['recogida'].'",prestamos="'.$data['total_prestamos'].'",gastos="'.$data['gastos'].'",caja="'.$data['caja'].'",ci="'.$data['caja_inicial'].'",ac="'.$data['ac'].'",cobrados="'.$cobrados.'" WHERE id="'.$id.'"');
		} else if ($sql->num_rows() == 0 && $id_user > 0) {
			if(count($data) > 0 ){
				$this->db->query('INSERT INTO cuadre (id_user,recogida,prestamos,gastos,caja,date,ci,ac,cobrados,status) VALUES ("'.$id_user.'","'.$data['recogida'].'","'.$data['total_prestamos'].'","'.$data['gastos'].'","'.$data['caja'].'","'.$fecha.'","'.$data['caja_inicial'].'","'.$data['ac'].'","'.$cobrados.'","0")');
			}

		}
	}

	public function normalize_fotos_json($raw){
		$default = array('documento' => null, 'casa' => null, 'trabajo' => null);
		$decoded = is_string($raw) ? json_decode($raw, true) : $raw;
		if(!is_array($decoded)){ return $default; }
		if(array_keys($decoded) === range(0, count($decoded) - 1)){
			return $default;
		}
		foreach(array('documento','casa','trabajo') as $tipo){
			if(!empty($decoded[$tipo])){
				$default[$tipo] = $decoded[$tipo];
			}
		}
		return $default;
	}

	public function cliente_has_required_fotos($fotos){
		$fotos = $this->normalize_fotos_json($fotos);
		foreach(array('documento','casa','trabajo') as $tipo){
			if(empty($fotos[$tipo])){ return false; }
		}
		return true;
	}

	public function merge_fotos($existing, $incoming){
		$base = $this->normalize_fotos_json($existing);
		$inc = $this->normalize_fotos_json($incoming);
		foreach(array('documento','casa','trabajo') as $tipo){
			if(!empty($inc[$tipo])){
				$base[$tipo] = $inc[$tipo];
			}
		}
		return $base;
	}

	/**
	 * Ensure card has id_cliente; create/upsert cliente from card fields when missing.
	 * @param object $card
	 * @return object|null cliente row
	 */
	public function ensure_cliente_for_card($card){
		if(!$card || empty($card->id)){ return null; }
		$id_cliente = isset($card->id_cliente) ? (int)$card->id_cliente : 0;
		if($id_cliente > 0){
			$row = $this->db->query('SELECT * FROM clientes WHERE id='.$id_cliente.' LIMIT 1')->row();
			if($row){ return $row; }
		}
		$id_cliente = $this->upsert_cliente(array(
			'nombre' => isset($card->nombre) ? $card->nombre : '',
			'direccion' => isset($card->direccion) ? $card->direccion : '',
			'tel' => isset($card->tel) ? $card->tel : '',
			'ocupacion' => isset($card->ocupacion) ? $card->ocupacion : '',
			'documento_id' => '',
			'fotos' => isset($card->fotos) ? $card->fotos : null
		));
		if($id_cliente > 0){
			$this->db->where('id', (int)$card->id)->update('cards', array('id_cliente' => $id_cliente));
			$card->id_cliente = $id_cliente;
			return $this->db->query('SELECT * FROM clientes WHERE id='.$id_cliente.' LIMIT 1')->row();
		}
		return null;
	}

	public function upsert_cliente($payload){
		$now = date('Y-m-d H:i:s');
		$documento_id = isset($payload['documento_id']) ? trim($payload['documento_id']) : '';
		$nombre = isset($payload['nombre']) ? trim($payload['nombre']) : '';
		$tel = isset($payload['tel']) ? trim($payload['tel']) : '';
		$direccion = isset($payload['direccion']) ? $payload['direccion'] : '';
		$ocupacion = isset($payload['ocupacion']) ? $payload['ocupacion'] : '';
		$fotos = isset($payload['fotos']) ? $payload['fotos'] : null;
		$id_cliente = isset($payload['id_cliente']) ? (int)$payload['id_cliente'] : 0;

		$existing = null;
		if($id_cliente > 0){
			$existing = $this->db->query('SELECT * FROM clientes WHERE id='.$id_cliente.' LIMIT 1')->row();
		}
		if(!$existing && $documento_id !== ''){
			$existing = $this->db->query('SELECT * FROM clientes WHERE documento_id='.$this->db->escape($documento_id).' LIMIT 1')->row();
		}
		if(!$existing && $nombre !== '' && $tel !== ''){
			$existing = $this->db->query(
				'SELECT * FROM clientes WHERE nombre='.$this->db->escape($nombre).' AND tel='.$this->db->escape($tel).' LIMIT 1'
			)->row();
		}

		if($existing){
			$set = 'nombre='.$this->db->escape($nombre).
				',direccion='.$this->db->escape($direccion).
				',tel='.$this->db->escape($tel).
				',ocupacion='.$this->db->escape($ocupacion).
				',updated_at='.$this->db->escape($now);
			if($documento_id !== ''){
				$set .= ',documento_id='.$this->db->escape($documento_id);
			}
			if($fotos !== null){
				$set .= ',fotos='.$this->db->escape(is_string($fotos) ? $fotos : json_encode($fotos));
			}
			$this->db->query('UPDATE clientes SET '.$set.' WHERE id='.(int)$existing->id);
			return (int)$existing->id;
		}

		$fotos_json = $fotos !== null ? (is_string($fotos) ? $fotos : json_encode($fotos)) : json_encode(array('documento'=>null,'casa'=>null,'trabajo'=>null));
		$this->db->query(
			'INSERT INTO clientes (nombre,direccion,tel,ocupacion,documento_id,fotos,created_at,updated_at) VALUES ('.
			$this->db->escape($nombre).','.$this->db->escape($direccion).','.$this->db->escape($tel).','.
			$this->db->escape($ocupacion).','.$this->db->escape($documento_id).','.$this->db->escape($fotos_json).','.
			$this->db->escape($now).','.$this->db->escape($now).')'
		);
		return (int)$this->db->insert_id();
	}

	public function list_borrowers($term = ''){
		$term = trim($term);
		if($term !== ''){
			$like = $this->db->escape_like_str($term);
			return $this->db->query(
				'SELECT id, nombre, tel, documento_id, direccion, ocupacion, fotos FROM clientes
				 WHERE nombre LIKE "%'.$like.'%" OR documento_id LIKE "%'.$like.'%" OR tel LIKE "%'.$like.'%"
				 ORDER BY nombre ASC LIMIT 30'
			)->result();
		}
		return $this->db->query('SELECT id, nombre, tel, documento_id, direccion, ocupacion, fotos FROM clientes ORDER BY nombre ASC LIMIT 100')->result();
	}

	public function movimientos_dia($id_user, $fecha){
		$f1 = $fecha.' 00:00:00';
		$f2 = $fecha.' 23:59:59';
		$id_user = (int)$id_user;
		$items = array();

		$cards = $this->db->query(
			'SELECT id, date, nombre, prestamo, total FROM cards
			 WHERE id_ventor='.$id_user.' AND date>="'.$f1.'" AND date<="'.$f2.'" ORDER BY date DESC'
		)->result();
		foreach($cards as $c){
			$items[] = array(
				'tipo' => 'prestamo',
				'fecha' => $c->date,
				'label' => 'Nuevo credito: '.$c->nombre,
				'monto' => (float)$c->prestamo,
				'id_card' => (int)$c->id,
				'detalle' => 'Total '.$c->total
			);
		}

		$pays = $this->db->query(
			'SELECT C.id, C.date, C.val, C.id_card, cards.nombre FROM casillas AS C
			 INNER JOIN cards ON cards.id=C.id_card
			 WHERE C.id_user='.$id_user.' AND C.date>="'.$f1.'" AND C.date<="'.$f2.'"
			 ORDER BY C.date DESC'
		)->result();
		foreach($pays as $p){
			$items[] = array(
				'tipo' => 'abono',
				'fecha' => $p->date,
				'label' => 'Abono: '.$p->nombre,
				'monto' => (float)$p->val,
				'id_card' => (int)$p->id_card,
				'detalle' => 'casilla #'.$p->id
			);
		}

		$gastos = $this->db->query(
			'SELECT id, fecha, nombre, monto, descripcion FROM gastos
			 WHERE id_user='.$id_user.' AND fecha>="'.$f1.'" AND fecha<="'.$f2.'" ORDER BY fecha DESC'
		)->result();
		foreach($gastos as $g){
			$items[] = array(
				'tipo' => 'gasto',
				'fecha' => $g->fecha,
				'label' => 'Gasto: '.$g->nombre,
				'monto' => (float)$g->monto,
				'id_card' => null,
				'detalle' => $g->descripcion
			);
		}

		usort($items, function($a, $b){
			return strcmp($b['fecha'], $a['fecha']);
		});
		return $items;
	}

	public function periodo_aggregates($fecha_inicio, $fecha_fin){
		$f1 = $fecha_inicio.' 00:00:00';
		$f2 = $fecha_fin.' 23:59:59';
		$ventors = $this->list_clientes()->result();
		$out = array();
		foreach($ventors as $v){
			$id = (int)$v->id;
			$recogida = $this->db->query(
				'SELECT SUM(C.val) AS t FROM casillas AS C INNER JOIN cards ON cards.id=C.id_card
				 WHERE cards.id_ventor='.$id.' AND C.date>="'.$f1.'" AND C.date<="'.$f2.'"'
			)->row();
			$prestamos = $this->db->query(
				'SELECT SUM(prestamo) AS t FROM cards WHERE id_ventor='.$id.' AND date>="'.$f1.'" AND date<="'.$f2.'"'
			)->row();
			$gastos = $this->db->query(
				'SELECT SUM(monto) AS t FROM gastos WHERE id_user='.$id.' AND fecha>="'.$f1.'" AND fecha<="'.$f2.'"'
			)->row();
			$cobrados = $this->db->query(
				'SELECT COUNT(DISTINCT C.id_card) AS t FROM casillas AS C INNER JOIN cards ON cards.id=C.id_card
				 WHERE cards.id_ventor='.$id.' AND C.date>="'.$f1.'" AND C.date<="'.$f2.'"'
			)->row();
			$puntos = $this->db->query(
				'SELECT SUM(puntos) AS t FROM meta_puntos WHERE id_user='.$id.' AND updated_at>="'.$f1.'" AND updated_at<="'.$f2.'"'
			)->row();
			$out[] = array(
				'id_user' => $id,
				'user' => $v->user,
				'recogida' => (float)($recogida && $recogida->t ? $recogida->t : 0),
				'prestamos' => (float)($prestamos && $prestamos->t ? $prestamos->t : 0),
				'gastos' => (float)($gastos && $gastos->t ? $gastos->t : 0),
				'cobrados' => (int)($cobrados && $cobrados->t ? $cobrados->t : 0),
				'puntos' => (int)($puntos && $puntos->t ? $puntos->t : 0),
			);
		}
		return $out;
	}
	public function gastos($f){
		$f1 = $f.' 00:00:00';
		$f2 = $f.' 23:59:59';
		$level = $_SESSION['data_user']->level;
		if($level == 'admin'){
			$sql = $this->db->query('SELECT * FROM gastos WHERE (fecha BETWEEN "'.$f1.'" AND "'.$f2.'") ORDER BY fecha ASC');
		}else if ($level == 'ventor'){
			$id_user = $_SESSION['data_user']->id;
			$sql = $this->db->query('SELECT * FROM gastos WHERE (fecha BETWEEN "'.$f1.'" AND "'.$f2.'") AND id_user="'.$id_user.'" ORDER BY fecha ASC');
		}
		return $sql;
	}
	public function gastos_ventor(){
		$id_user = $_SESSION['data_user']->id;
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(monto) AS gastos FROM gastos WHERE (fecha>="'.$f1.'" AND fecha<="'.$f2.'") AND id_user="'.$id_user.'"')->result()[0]->gastos;
		return $sql;
	}
	public function gastos_ventor_id_sum($id_user){
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(monto) AS gastos FROM gastos WHERE (fecha>="'.$f1.'" AND fecha<="'.$f2.'") AND id_user="'.$id_user.'"')->result()[0]->gastos;
		return $sql;
	}
	public function gastos_ventor_id($f,$id_user){
		$f1 = $f.' 00:00:00';
		$f2 = $f.' 23:59:59';
		$sql = $this->db->query('SELECT * FROM gastos WHERE (fecha BETWEEN "'.$f1.'" AND "'.$f2.'") AND id_user="'.$id_user.'" ORDER BY fecha ASC');
		return $sql;
	}
	public function list_cards(){
		$fecha = date('Y-m-d H:i:s',strtotime('-1 day'));
		$level = $_SESSION['data_user']->level;
		$id_user = $_SESSION['data_user']->id;
		$hoy = date('Y-m-d H:i:s');
		$sql = $this->db->query('SELECT cards.*, (SELECT SUM(casillas.val) FROM casillas WHERE casillas.id_card=cards.id AND casillas.date>="'.$hoy.'") AS pago_dia FROM cards 
		WHERE id_ventor="'.$id_user.'" ORDER BY cards.pos ASC');
		return $sql;
	}
	public function list_cards_ventor($id){
		$fecha = date('Y-m-d H:i:s',strtotime('-1 day'));
		$level = $_SESSION['data_user']->level;
		$hoy = date('Y-m-d').' 00:00:00';
		$sql = $this->db->query('SELECT cards.*, (SELECT SUM(casillas.val) FROM casillas WHERE casillas.id_card=cards.id AND casillas.date>="'.$hoy.'") AS pago_dia FROM cards 
		WHERE id_ventor="'.$id.'" 
		ORDER BY cards.pos ASC');
		return $sql;
	}
	public function capital_list_cards_ventor($id){
		$level = $_SESSION['data_user']->level;
		$sql = $this->db->query('SELECT * FROM cards WHERE id_ventor="'.$id.'" AND saldo_pendiente<>"0"');
		return $sql;
	}
	public function list_cards_ventor_finish($id){
		$fecha = date('Y-m-d H:i:s',strtotime('-1 day'));
		$level = $_SESSION['data_user']->level;
		$sql = $this->db->query('SELECT * FROM cards WHERE id_ventor="'.$id.'" AND saldo_pendiente="0" ORDER BY date DESC');
		return $sql;
	}
	public function list_prestamos(){
		$level = $_SESSION['data_user']->level;
		$f1 = date('Y-m-d').' 00:00:00';
		$f2 = date('Y-m-d').' 23:59:59';
		if($level == 'admin'){
			$sql = $this->db->query('SELECT * FROM cards WHERE (date BETWEEN "'.$f1.'" AND "'.$f2.'")');
		}else if ($level == 'ventor') {	
			$id_user = $_SESSION['data_user']->id;
			$sql = $this->db->query('SELECT * FROM cards WHERE (date BETWEEN "'.$f1.'" AND "'.$f2.'") AND id_ventor="'.$id_user.'"');
		}
		return $sql;
	}
	public function list_prestamos_ventor_id($id_user){
		$level = $_SESSION['data_user']->level;
		$f1 = date('Y-m-d').' 00:00:00';
		$f2 = date('Y-m-d').' 23:59:59';
		$sql = $this->db->query('SELECT * FROM cards WHERE (date BETWEEN "'.$f1.'" AND "'.$f2.'") AND id_ventor="'.$id_user.'"');
		return $sql;
	}
	public function list_clientes(){
		$sql = $this->db->query('SELECT * FROM users WHERE status!="block" AND id!="1"');
		return $sql;
	}
	public function prestamos_dia_ventor(){
		$id_user = $_SESSION['data_user']->id;
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(cards.prestamo) AS prestamos FROM cards WHERE (date>="'.$f1.'" AND date<="'.$f2.'") AND id_ventor="'.$id_user.'"')->result()[0]->prestamos;
		return $sql;
	}
	public function prestamos_dia_ventor_id($id_user){
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(cards.prestamo) AS prestamos FROM cards WHERE (date>="'.$f1.'" AND date<="'.$f2.'") AND id_ventor="'.$id_user.'"')->result()[0]->prestamos;
		return $sql;
	}
	public function recogida(){
		$id_user = $_SESSION['data_user']->id;
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(cards.val_last_pay) AS recogida FROM cards WHERE (last_pay>="'.$f1.'" AND last_pay<="'.$f2.'") AND id_ventor="'.$id_user.'"')->result()[0]->recogida;
		return $sql;
	}
	public function recogida_ventor_id($id_user){
		$f1 = date('Y-m-d 00:00:00');
		$f2 = date('Y-m-d 23:59:59');
		$sql = $this->db->query('SELECT SUM(C.val) AS recogida FROM casillas AS C 
			INNER JOIN cards ON cards.id=C.id_card 
			WHERE (C.date>="'.$f1.'" AND C.date<="'.$f2.'") AND cards.id_ventor="'.$id_user.'"')->result()[0]->recogida;
		return $sql;
	}
	public function caja_inicial(){
		$id_user = $_SESSION['data_user']->id;
		$f1 = date('Y-m-d 00:00:00', strtotime('-1 day'));
		$f2 = date('Y-m-d 23:59:59', strtotime('-1 day'));
		$recogida = $this->db->query('SELECT SUM(cards.val_last_pay) AS recogida FROM cards WHERE (last_pay>="'.$f1.'" AND last_pay<="'.$f2.'") AND id_ventor="'.$id_user.'"')->result()[0]->recogida;
		$prestamos = $this->db->query('SELECT SUM(cards.prestamo) AS prestamos FROM cards WHERE (date>="'.$f1.'" AND date<="'.$f2.'") AND id_ventor="'.$id_user.'"')->result()[0]->prestamos;
		$gastos = $this->db->query('SELECT SUM(monto) AS gastos FROM gastos WHERE (fecha>="'.$f1.'" AND fecha<="'.$f2.'") AND id_user="'.$id_user.'"')->result()[0]->gastos;
		$CI = $recogida - $prestamos - $gastos;
		return $CI;
	}
	public function caja_inicial_ventor_id($id_user){
		$hoy = date('Y-m-d 00:00:00');
		$CI = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$id_user.'" AND date<"'.$hoy.'" ORDER BY id DESC LIMIT 1');
		if($CI->num_rows() == 1){
			$CI = $CI->result();
			$CI  = $CI[0]->caja;
		}else {
			$CI = 0;
		}
		return $CI;
	}
	public function user_by_id($id){
		$sql = $this->db->query('SELECT user FROM users WHERE id="'.$id.'"')->result()[0]->user;
		return $sql;
	}
	public function user($id){
		$sql = $this->db->query('SELECT * FROM users WHERE id="'.$id.'"')->result()[0];
		return $sql;	
	}
}

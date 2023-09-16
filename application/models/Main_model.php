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
	public function cuadre_ventor($data,$id_user){
		$hoy = date('Y-m-d 00:00:00');
		$fecha = date('Y-m-d H:i:s');
		$sql = $this->db->query('SELECT * FROM cuadre WHERE date>="'.$hoy.'" AND id_user="'.$id_user.'" LIMIT 1');
		if($sql->num_rows() == 1){
			$id = $sql->result()[0]->id;
			$this->db->query('UPDATE cuadre SET recogida="'.$data['recogida'].'",prestamos="'.$data['total_prestamos'].'",gastos="'.$data['gastos'].'",caja="'.$data['caja'].'",ci="'.$data['caja_inicial'].'",ac="'.$data['ac'].'" WHERE id="'.$id.'"');
		} else if ($sql->num_rows() == 0 && $id_user > 0) {
			if(count($data) > 0 ){
				$this->db->query('INSERT INTO cuadre (id_user,recogida,prestamos,gastos,caja,date,ci,ac) VALUES ("'.$id_user.'","'.$data['recogida'].'","'.$data['total_prestamos'].'","'.$data['gastos'].'","'.$data['caja'].'","'.$fecha.'","'.$data['caja_inicial'].'","'.$data['ac'].'")');
			}

		}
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

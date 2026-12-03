<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Global goal evaluation: highest tier reached for the day/week.
 */
class Goals {

	/** @var CI_Controller */
	protected $CI;

	public function __construct(){
		$this->CI =& get_instance();
		$this->CI->load->database();
	}

	public function evaluate_for_user($id_user){
		$id_user = (int)$id_user;
		if($id_user <= 0){ return; }
		try {
			$this->evaluate_clientes_dia($id_user);
			$this->evaluate_prestamos_semana($id_user);
		} catch (Exception $e) {
			log_message('error', 'Goals evaluate: '.$e->getMessage());
		}
	}

	public function evaluate_clientes_dia($id_user){
		$meta = $this->_meta_by_tipo('clientes_dia');
		if(!$meta){ return; }
		$hoy = date('Y-m-d');
		$f1 = $hoy.' 00:00:00';
		$f2 = $hoy.' 23:59:59';
		$row = $this->CI->db->query(
			'SELECT COUNT(DISTINCT C.id_card) AS n FROM casillas AS C
			 INNER JOIN cards ON cards.id=C.id_card
			 WHERE cards.id_ventor='.(int)$id_user.' AND C.date>="'.$f1.'" AND C.date<="'.$f2.'"'
		)->row();
		$valor = (float)($row && $row->n ? $row->n : 0);
		$puntos = $this->_highest_points($meta->id, $valor);
		$this->_upsert_puntos($id_user, $meta->id, $hoy, $valor, $puntos);
	}

	/** Weekly goal valor = sum of loan principal (cards.prestamo), not credit count. */
	public function evaluate_prestamos_semana($id_user){
		$meta = $this->_meta_by_tipo('prestamos_semana');
		if(!$meta){ return; }
		$monday = date('Y-m-d', strtotime('monday this week'));
		$sunday = date('Y-m-d', strtotime('sunday this week'));
		$f1 = $monday.' 00:00:00';
		$f2 = $sunday.' 23:59:59';
		$row = $this->CI->db->query(
			'SELECT SUM(prestamo) AS total FROM cards
			 WHERE id_ventor='.(int)$id_user.' AND date>="'.$f1.'" AND date<="'.$f2.'"'
		)->row();
		$valor = (float)($row && $row->total ? $row->total : 0);
		$puntos = $this->_highest_points($meta->id, $valor);
		$periodo_key = date('o').'-W'.date('W');
		$this->_upsert_puntos($id_user, $meta->id, $periodo_key, $valor, $puntos);
	}

	protected function _meta_by_tipo($tipo){
		return $this->CI->db->query(
			'SELECT * FROM metas WHERE tipo='.$this->CI->db->escape($tipo).' AND activo=1 LIMIT 1'
		)->row();
	}

	protected function _highest_points($id_meta, $valor){
		$niveles = $this->CI->db->query(
			'SELECT umbral, puntos FROM meta_niveles WHERE id_meta='.(int)$id_meta.' ORDER BY umbral ASC'
		)->result();
		$pts = 0;
		foreach($niveles as $n){
			if($valor >= (float)$n->umbral){
				$pts = (int)$n->puntos;
			}
		}
		return $pts;
	}

	protected function _upsert_puntos($id_user, $id_meta, $periodo_key, $valor, $puntos){
		$now = date('Y-m-d H:i:s');
		$existing = $this->CI->db->query(
			'SELECT id FROM meta_puntos WHERE id_user='.(int)$id_user.' AND id_meta='.(int)$id_meta.' AND periodo_key='.$this->CI->db->escape($periodo_key).' LIMIT 1'
		)->row();
		if($existing){
			$this->CI->db->query(
				'UPDATE meta_puntos SET valor_alcanzado='.(float)$valor.', puntos='.(int)$puntos.', updated_at='.$this->CI->db->escape($now).' WHERE id='.(int)$existing->id
			);
		} else {
			$this->CI->db->query(
				'INSERT INTO meta_puntos (id_user,id_meta,periodo_key,valor_alcanzado,puntos,created_at,updated_at) VALUES ('.
				(int)$id_user.','.(int)$id_meta.','.$this->CI->db->escape($periodo_key).','.(float)$valor.','.(int)$puntos.','.$this->CI->db->escape($now).','.$this->CI->db->escape($now).')'
			);
		}
	}
}

<?php
require APPPATH . 'libraries/REST_Controller.php';

class Cuadre extends REST_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->model('Main_model');
  }

  public function checkAvailableMovements_post(){
    $idVentor =  $this->input->post('id_ventor');
		$hoy = date('Y-m-d 00:00:00');
		$cuadre = $this->db->query('SELECT * FROM cuadre WHERE id_user="'.$idVentor.'" AND date>="'.$hoy.'"')->result();
    // available=1 means movements ARE allowed (cuadre open or missing)
    $response = array('available' => 1);
    if(count($cuadre) > 0 && (string)$cuadre[0]->status === '1'){
      $response['available'] = 0;
    }
    $this->response($response, REST_Controller::HTTP_OK);
  }
  
  public function index_post(){
    $this->response(['Index Post.'], REST_Controller::HTTP_OK);
  }

  public function updateUnpaidCardsp_post(){

    $response = array();
    $nDay = date('N');
    
    $now = date('Y-m-d H:i:s');
    $now_split = explode(' ', $now);
    $today = $now_split[0];

    $limitDate = date('Y-m-d 00:00:00');

    $idVentor = $this->input->post('id_ventor');
    //If not sunday
    if($nDay != 7){

      $pendingCards = $this->db->query("SELECT id, saldo_pendiente, last_pay, pago_diario FROM cards WHERE saldo_pendiente > '0' AND id_ventor='".$idVentor."' AND last_pay<'".$limitDate."' AND status='0'")->result();

      foreach ($pendingCards as $key => $card) {
        //var_dump($card);
        $idCard = $card->id;
        $canCreate = false;
        $paymentValue = $card->pago_diario;
        $this->db->query('UPDATE unpaids SET value="'.$paymentValue.'" WHERE id_card="'.$idCard.'"');
        $lastUnpaid = $this->db->query('SELECT id_card, date FROM unpaids WHERE id_card="'.$idCard.'" ORDER BY created_date DESC LIMIT 1')->result();
        if(count($lastUnpaid) == 0){
          $canCreate = true;
        }

        if(count($lastUnpaid) == 1){
          $created_date = $lastUnpaid[0]->date;
          $dSplitted = explode(' ', $created_date);
          $dateC = $dSplitted[0];

          if($dateC != $today){
            $canCreate = true;
          }
        }
        
        if($canCreate && $idCard > 0){
          $this->db->query("INSERT INTO unpaids (id_card, date) VALUES ('".$idCard."','".date('Y-m-d H:i:s')."')");
        }

        $nDelayedPays = $this->db->query('SELECT count(id) as n FROM unpaids WHERE id_card="'.$idCard.'"')->result()[0]->n;

        $this->db->query('UPDATE cards SET delayed_payments="'.$nDelayedPays.'" WHERE id="'.$idCard.'"');
      }

      $pendingCards = $this->db->query("SELECT id, saldo_pendiente, last_pay, delayed_payments, pago_diario FROM cards WHERE saldo_pendiente > '0' AND id_ventor='".$idVentor."' AND last_pay<'".$limitDate."'")->result();

      $response = array(
        'error' => null,
        'result' => $pendingCards,
      );
      
      $this->response($response, REST_Controller::HTTP_OK);
      return;
    }
    $response = array(
      'error' => null,
      'result' => true,
      'nDay' => $nDay
    );
    $this->response($response, REST_Controller::HTTP_OK);
  }

  public function fixUnpaidsCards_get() {
    // 1. reinciiar todas las cards a 0 pagos atrasados
    
    
    $reset = $this->db->query("UPDATE cards SET delayed_payments='0'");

    $query = $this->db->query("SELECT *, COUNT(id_card) as nUnPaids FROM unpaids WHERE payed='0' GROUP BY id_card");

    foreach ($query->result() as $key => $unpaid) {
      //echo var_dump($unpaid);
      //echo var_dump($unpaid->nUnPaids);
      $nUnpaids = $unpaid->nUnPaids;
      $this->db->query("UPDATE cards SET delayed_payments='".$nUnpaids."' WHERE id='".$unpaid->id_card."'");
    }
    $this->response(
      array(
        // 'cards' => $query->result(),
        'reset' => $reset,
      ),
      REST_Controller::HTTP_OK
    );
  }

  
}
?>
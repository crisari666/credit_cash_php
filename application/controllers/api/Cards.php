<?php
require APPPATH . 'libraries/REST_Controller.php';

class Cards extends REST_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->model('Main_model');
  }

  public function index_post(){
    $this->response(['Index Post.'], REST_Controller::HTTP_OK);
  }

  public function clearUnpaidForCard_post(){
    $idCard = $_POST['idCard'];
    $now = date('Y-m-d H:i:s');
    $card = $this->db->query('SELECT id,pago_diario FROM cards WHERE id="'.$idCard.'"')->result();
    $date = date('Y-m-d 00:00:00');
    $lastPayments = $this->db->query('SELECT * FROM casillas WHERe id_card="'.$idCard.'" AND date > "'.$date.'" ORDER BY id DESC')->result();
    $unpaids = null;
    $dailyPayment = null;
    $reachedValue = null;
    $module = null;
    $valuePayedAtCard = null;
    if(count($lastPayments) > 0 && count($card) == 1){
      $card = $card[0];
      $lastPayment = $lastPayments[0];
      $lastPaymentId = $lastPayment->id;
      $hasPayedSync = $this->db->query("SELECT COUNT(id) hasPayed FROM unpaids WHERE paymentId='".$lastPaymentId."'")->result()[0]-> hasPayed > 0;
      $lastPaymentValue = $lastPayment->val;
      $dailyPayment = $card->pago_diario;

      if(!$hasPayedSync) {
        $reachedValue = count($lastPayments) == 1 ? $lastPaymentValue - $dailyPayment : $lastPaymentValue;
        $unpaids = $this->db->query('SELECT * FROM unpaids WHERE id_card="'.$idCard.'" AND payed="0" ORDER BY id ASC ')->result();

        foreach ($unpaids as $key => $unpaid) {

          $unpaidId = $unpaid->id;
          $maxToPay = $dailyPayment - $unpaid->valuePayed;
          $valuePayed = $maxToPay > $reachedValue ? $reachedValue : $maxToPay;
          $valuePayedAtCard = $valuePayed + $unpaid->valuePayed;
          $payed = $valuePayedAtCard == $dailyPayment ? 1 : 0;

          $this->db->query('UPDATE unpaids SET paymentId="'.$lastPaymentId.'", valuePayed="'.$valuePayedAtCard.'", payed="'.$payed.'", updated_date="'.$now.'" WHERE id="'.$unpaidId.'"');
          $reachedValue = $reachedValue - $valuePayed > 0 ? $reachedValue - $valuePayed : 0;

          if($reachedValue == 0) break;
        }
      }
    }

    $totalUnpaids = $this->db->query('SELECT COUNT(id) as nUnpaids FROM unpaids WHERE id_card="'.$idCard.'" AND payed ="0" ')->result()[0]->nUnpaids;

    $this->db->query('UPDATE cards SET delayed_payments="'.$totalUnpaids.'" WHERE id="'.$idCard.'"');

    $this->response(array(
      'card' => $card,
      'unpaids' => $unpaids,
      '$lastPayment' => $lastPayment,
      '$dailyPayment' => $dailyPayment,
      '$reachedValue' => $reachedValue,
      '$valuePayedAtCard' => $valuePayedAtCard,
      '$module' => $module,
      '$totalUnpaids' => $totalUnpaids,
    ), REST_Controller::HTTP_OK);
    
  }
  
  public function getUnpaidsForClient_post() {
    $idCard = $_POST['id_card'];
    $unpaids = $this->db->query('SELECT * FROM unpaids WHERE id_card="'.$idCard.'" AND payed="0" ORDER BY id ASC ')->result();
    $this->response(array(
      'unpaids' => $unpaids,
    ), REST_Controller::HTTP_OK);

  }
}
?>
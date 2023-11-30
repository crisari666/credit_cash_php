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

  public function clearUnpaidForCard(){
    $idCard = $_POST['idCard'];
    $value = $_POST['value'];
    $card = $this->db->query('SELECT id,pago_diario FROM cards ')->result();

    

  }
}
?>
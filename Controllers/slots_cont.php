<?php
// require_once __DIR__.'/../Models/slots_mod.php';
// session_start();
require_once __DIR__ .'/../Config/FilePath.php';
load('Models/slots_mod.php');

class SlotsController{
  private $model;

  public function __construct(){
    $this->model=new SlotsModel();
  }

  //List page
  public function list(){
    $slots = $this->model->listSlots();
    require_once __DIR__.'/../Views/slots/listSlots.php';
    // load('Views/slots/listSlots.php');
  }

  //viiew Page
  public function create(){
    // require_once __DIR__.'/../Views/slots/createSlots.php';
    load('Views/slots/createSlots.php');
  }

  //store the slot
  public function store($data){
    $this->model->createSlot(
      $data['building'],
      $data['slot'],
      $data['vehicle'],
      $data['price'],
      $data['status'],
      $data['slot_size'],
      $data['location'],
      $data['security_level']
    );
    header('Location:index.php?controller=slots&action=list');
  }
  
  //update the slot
  public function update($slot_id, $data = '') {
    if ($data) {
      $this->model->updateSlot(
        $data['building'],
        $data['slot'],
        $data['vehicle'],
        $data['price'],
        $data['status'],
        $data['slot_size'],
        $data['location'],
        $data['security_level'],
        $slot_id
      );
      header('Location:index.php?controller=slots&action=list');
    } else {
      $slot = $this->model->listBy($slot_id);
      require_once __DIR__.'/../Views/slots/updateSlots.php';
    }
  }

  //delete a slot
  public function delete($slot_id){
    $this->model->deleteSlot($slot_id);
    header('Location:index.php?controller=slots&action=list');
  }
}
?>
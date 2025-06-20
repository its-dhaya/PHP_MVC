<?php
// require_once __DIR__ .'/../Config/DBConnect.php';
// require_once __DIR__ .'/../Models/BaseModel.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Models/BaseModel.php');

class SlotsModel extends BaseModel{

  //list slots
  public function listSlots(){
    // $query=$this->conn->prepare('select * from slots');
    // $query->execute();
    // return $query->fetchAll(PDO::FETCH_ASSOC);
    return $this->select([
      'columns' => '*',
      'table' => 'slots'
    ]);
  }

  //list by ID
  public function listBy($slot_id){
    // $query=$this->conn->prepare('select slot_id, build_id, slot_name, vehicle_type, price, status, slot_size, location, security_level from slots where slot_id = :slot_id');
    // $query->bindParam(':slot_id',$slot_id);
    // $query->execute();
    // return $query->fetch(PDO::FETCH_ASSOC);
    $result = $this->select([
      'columns' => ['slot_id','build_id', 'slot_name', 'vehicle_type', 'price', 'status', 'slot_size', 'location', 'security_level'],
      'table' => 'slots',
      'where' => [
        'slot_id' => $slot_id
      ]
    ]);
    return $result[0] ?? null;
  }

  //create a slot
  public function createSlot($build, $slot, $vehicle, $price, $status, $slot_size, $location, $security_level){
    // $query=$this->conn->prepare('insert into slots(build_id, slot_name, vehicle_type, price, status, slot_size, location, security_level) values (:build_id, :slot_name, :vehicle_type, :price, :status, :slot_size, :location, :security_level)');
    // $query->bindParam(':build_id',$build);
    // $query->bindParam(':slot_name',$slot);
    // $query->bindParam(':vehicle_type',$vehicle);
    // $query->bindParam(':price',$price);
    // $query->bindParam(':status',$status);
    // $query->bindParam(':slot_size',$slot_size);
    // $query->bindParam(':location',$location);
    // $query->bindParam(':security_level',$security_level);
    // return $query->execute();
    return $this->insert([
      'table' => 'slots',
      'columns' => ['build_id', 'slot_name', 'vehicle_type', 'price', 'status', 'slot_size', 'location', 'security_level'],
      'data' => [
        'build_id' => $build,
        'slot_name' => $slot,
        'vehicle_type' => $vehicle,
        'price' => $price,
        'status' => $status,
        'slot_size' => $slot_size,
        'location' => $location,
        'security_level' => $security_level
      ]
    ]);
  }

  //update a slot
  public function updateSlot($build, $slot, $vehicle, $price, $status, $slot_size, $location, $security_level,$slot_id){
    // $query=$this->conn->prepare('update slots set build_id = :build_id, slot_name = :slot_name, vehicle_type = :vehicle_type, price = :price, status = :status, slot_size = :slot_size, location = :location, security_level = :security_level where slot_id = :slot_id' );
    // $query->bindParam(':build_id',$build);
    // $query->bindParam(':slot_name',$slot);
    // $query->bindParam(':vehicle_type',$vehicle);
    // $query->bindParam(':price',$price);
    // $query->bindParam(':status',$status);
    // $query->bindParam(':slot_size',$slot_size);
    // $query->bindParam(':location',$location);
    // $query->bindParam(':security_level',$security_level);
    // $query->bindParam(':slot_id',$slot_id);
    // return $query->execute();
    return $this->update([
      'table' => 'slots',
      'data' => [
        'build_id' => $build,
        'slot_name' => $slot,
        'vehicle_type' => $vehicle,
        'price' => $price,
        'status' => $status,
        'slot_size' => $slot_size,
        'location' => $location,
        'security_level' => $security_level
      ],
      'where' => [
        'slot_id' => $slot_id
      ]
    ]);
  }

  //delete a slot
  public function deleteSlot($slot_id){
    // $query=$this->conn->prepare('delete from slots where slot_id = :slot_id');
    // $query->bindParam(':slot_id',$slot_id);
    // return $query->execute();
    return $this->delete([
      'table' => 'slots',
      'where' => [
        'slot_id' => $slot_id,
      ]
    ]);
  }
}
?>

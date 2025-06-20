<?php
// require_once __DIR__.'/../Config/Database.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Config/Database.php');

class DBConnect extends Database{
  public function connect() {
    $this->conn = new PDO('mysql:host='.$this->host.';dbname='.$this->dbname, $this->user, $this->pass);
    return $this->conn;
  }
}
?>
<?php
class Appointment extends CI_Model{
    public function select_appointment(){
        $sql = "SELECT * from appointment";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>
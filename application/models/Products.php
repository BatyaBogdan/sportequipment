<?php
class Products extends CI_Model{
    public function add_product($name_product, $price, $manufacturer, $material, $id_appointment){
        $sql = "INSERT INTO products (name_product, price, manufacturer, material, id_appointment) VALUES (?, ?, ?, ?, ?)";
        $result = $this->db->query($sql, array($name_product, $price, $manufacturer, $material, $id_appointment));
        return $result;
    }
    public function update_product($name_product, $price, $manufacturer, $material, $id_appointment, $id_product){
        $sql = "update products set name_product = ?, price = ?, manufacturer = ?, material = ?, id_appointment = ? where id_product = ?";
        $result = $this->db->query($sql, array($name_product, $price, $manufacturer, $material, $id_appointment, $id_product));
        return $result;
    }
    public function select_products(){
        $sql = "select *, appointment.name_appointment from products, appointment where appointment.id_appointment = products.id_appointment";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>
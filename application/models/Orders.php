<?php
class Orders extends CI_Model{
    public function add_order($id_user, $date_order, $id_product, $price){
        $sql = "INSERT INTO orders (id_user, date_order, id_product, sum) VALUES (?, ?, ?, ?)";
        $result = $this->db->query($sql, array($id_user, $date_order, $id_product, $price));
        return $result;
    }
    public function select_orders(){
        $sql = "select orders.id_order, users.first_name, orders.date_order, products.name_product, orders.sum, orders.status from orders, users, products where users.id_user = orders.id_user and products.id_product = orders.id_product";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    public function select_orders_client($id_user){
        $sql = "select orders.id_order, orders.date_order, products.name_product, orders.sum, orders.status from orders, users, products where users.id_user = orders.id_user and products.id_product = orders.id_product and orders.id_user = ?";
        $result = $this->db->query($sql, array($id_user));
        return $result->result_array();
    }
    public function accept_order($id_order){
        $sql = "update orders set status = 'Заявка завершена' where id_order = ?";
        $result = $this->db->query($sql, array($id_order));
        return $result;
    }
}
?>
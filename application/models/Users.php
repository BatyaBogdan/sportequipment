<?php
class Users extends CI_Model{
    public function add_user($first_name, $email, $login, $password){
        $sql = "INSERT INTO users (first_name, email, login, password) VALUES (?, ?, ?, ?)";
        $result = $this->db->query($sql, array($first_name, $email, $login, $password));
        return $result;
    }
    public function check_login($login, $password){
        $sql = "SELECT * from users where login = ? and password = ?";
        $result = $this->db->query($sql, array($login, $password));
        return $result->row_array();
    }
    public function new_password($password, $id_user){
        $sql = "update users set password = ? where id_user = ?";
        $result = $this->db->query($sql, array($password, $id_user));
        return $result;
    }
    public function new_email($email, $id_user){
        $sql = "update users set email = ? where id_user = ?";
        $result = $this->db->query($sql, array($email, $id_user));
        return $result;
    }
}
?>
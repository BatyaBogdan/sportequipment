<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client extends CI_Controller {
	public function lk()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			$this->load->view('temp/navbar_client.php');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$id_user = $this->session->userdata('id_user');
		$this->load->model('orders');
		$data['orders'] = $this->orders->select_orders_client($id_user);
		$this->load->view('lk.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function add_order(){
		if($this->session->userdata('role') == 'Клиент'){
			if(!empty($_POST)){
				$id_user = $this->session->userdata('id_user');
				$id_product = $_POST['id_product'];
				$price = $_POST['price'];
				$date_order = date('Y-m-d');
				$this->load->model('orders');
				$this->orders->add_order($id_user, $date_order, $id_product, $price);
				redirect('client/lk');
			}
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			if(!empty($_POST)){
				$id_user = $this->session->userdata('id_user');
				$id_product = $_POST['id_product'];
				$price = $_POST['price'];
				$date_order = date('Y-m-d');
				$this->load->model('orders');
				$this->orders->add_order($id_user, $date_order, $id_product, $price);
				redirect('client/lk');
			}
		}
		else {
			redirect('main/login');
		}

	}
	public function password()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			$this->load->view('temp/navbar_client.php');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$this->load->view('password.php');
		$this->load->view('temp/footer.php');
	}
	public function email()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			$this->load->view('temp/navbar_client.php');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$this->load->view('email.php');
		$this->load->view('temp/footer.php');
	}
    public function new_password(){
        if(!empty($_POST)){
			$id_user = $this->session->userdata('id_user');
            $password = $_POST['password'];
            $this->load->model('users');
            $this->users->new_password($password, $id_user);
            redirect('client/lk');
        }
    }
    public function new_email(){
        if(!empty($_POST)){
			$id_user = $this->session->userdata('id_user');
            $email = $_POST['email'];
            $this->load->model('users');
            $this->users->new_email($email, $id_user);
            redirect('client/lk');
        }
    }
}

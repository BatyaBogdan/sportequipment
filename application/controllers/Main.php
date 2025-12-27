<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {
	public function index()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			$this->load->view('temp/navbar_client.php');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->model('products');
		$data['products'] = $this->products->select_products();
		$this->load->view('index.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function login(){
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			redirect('main/index');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			redirect('main/index');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('login.php');
		$this->load->view('temp/footer.php');
	}
	public function reg(){
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			redirect('main/index');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			redirect('main/index');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('reg.php');
		$this->load->view('temp/footer.php');
	}
	public function auth(){
		if(!empty($_POST)){
			$login = $_POST['login'];
			$password = $_POST['password'];
            $this->load->model('users');
            $user = $this->users->check_login($login, $password);
            if($user){
                $user = array(
                    'id_user' => $user['id_user'],
                    'first_name' => $user['first_name'],
                    'role' => $user['role']
                );
                $this->session->set_userdata($user);
                redirect('client/lk');
            }
            else{
                $this->session->set_flashdata('error', 'Ошибка! Неверный логин или пароль');
                redirect('main/login');
            }
		}
	}
	public function new_acc(){
		if(!empty($_POST)){
			$first_name = $_POST['first_name'];
			$email = $_POST['email'];
			$login = $_POST['login'];
			$password = $_POST['password'];
			$this->load->model('users');
			$this->users->add_user($first_name, $email, $login, $password);
			redirect('main/login');
		}
	}
	public function logout(){
		session_destroy();
		redirect('main/index');
	}
}

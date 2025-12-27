<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manager extends CI_Controller {
	public function orders()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			redirect('main/index');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$this->load->model('orders');
		$data['orders'] = $this->orders->select_orders();
		$this->load->view('orders.php', $data);
		$this->load->view('temp/footer.php');
	}
    public function accept_order(){
        if(!empty($_POST)){
            $id_order = $_POST['id_order'];
            $this->load->model('orders');
            $this->orders->accept_order($id_order);
            redirect('manager/orders');
        }
    }
	public function edit()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			redirect('main/index');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$this->load->model('products');
		$data['products'] = $this->products->select_products();
		$this->load->view('edit.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function new_product()
	{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			redirect('main/index');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$this->load->model('appointment');
		$data['category'] = $this->appointment->select_appointment();
		$this->load->view('new_product.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function add_product(){
		if(!empty($_POST)){
			$name_product = $_POST['name_product'];
			$price = $_POST['price'];
			$manufacturer = $_POST['manufacturer'];
			$material = $_POST['material'];
			$id_appointment = $_POST['id_appointment'];
			$this->load->model('products');
			$this->products->add_product($name_product, $price, $manufacturer, $material, $id_appointment);
			redirect('manager/edit');
		}
	}
	public function edit_product()
		{
		$this->load->view('temp/head.php');
		if($this->session->userdata('role') == 'Клиент'){
			redirect('main/index');
		}
		else if($this->session->userdata('role') == 'Менеджер'){
			$this->load->view('temp/navbar_manager.php');
		}
		else {
			redirect('main/login');
		}
		$this->load->model('appointment');
		if(!empty($_GET)){
			$id_product = $_GET['id_product'];
		}
		$data = [
			'id_product' => $id_product,
			'category' => $this->appointment->select_appointment()
		];
		$this->load->view('edit_product.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function update_product(){
		if(!empty($_POST)){
			$id_product = $_POST['id_product'];
			$name_product = $_POST['name_product'];
			$price = $_POST['price'];
			$manufacturer = $_POST['manufacturer'];
			$material = $_POST['material'];
			$id_appointment = $_POST['id_appointment'];
			$this->load->model('products');
			$this->products->update_product($name_product, $price, $manufacturer, $material, $id_appointment, $id_product);
			redirect('manager/edit');
		}
	}
}

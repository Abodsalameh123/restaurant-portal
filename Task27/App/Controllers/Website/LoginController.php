<?php

class LoginController
{
    private $conn;
    private $request;
    public function __construct()
    {
        $this->conn = new Users();
        $this->request = new Request();
    }
    public function index()
    {
        View::load('feane/feane_login_sign_up_page');
    }
    public function useradd()
    {

        if (!$this->request->isPost()) {
            return;
        }

        $name = trim((string) $this->request->post('name'));
        $phone_number = trim((string) $this->request->post('phone_number'));
        $email = trim((string) $this->request->post('email'));
        $address = trim((string) $this->request->post('address'));
        $password = (string) $this->request->post('password');

        if (
            empty($name) ||
            empty($phone_number) ||
            empty($email) ||
            empty($password)
        ) {
            $data['error'] = 'Please fill in all required fields.';
            $data['Users'] = $this->conn->getAll();

            View::load('feane/feane_login_sign_up_page', $data);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $data['error'] = 'Invalid email address.';
            $data['Users'] = $this->conn->getAll();

            View::load('feane/index', $data);
            return;
        }

        $dataInsert = [
            'name' => $name,
            'phone_number' => $phone_number,
            'email' => $email,
            'address' => $address,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];

        $this->conn->insert($dataInsert);
        $data['Users'] = $this->conn->getAll();
        redirect("Home");

    }
}



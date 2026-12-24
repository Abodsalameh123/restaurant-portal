<?php

class ContactController
{
    private $conn;
    private $request;

    public function __construct()
    {
        $this->conn = new Contact();
        $this->request = new Request();
    }

    public function index()
    {
        $data['contacts'] = $this->conn->getAllContacts();
        View::load('admin/Contact', $data);
    }

    public function create()
    {
        View::load('admin/ContactAdd');
    }

    public function edit($id)
    {
        $row = $this->conn->getContact($id);
        $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
        if (empty($row)) {
            $data['error'] = 'Contact ID not found';
        } else {
            $data['row'] = $row;
        }
        View::load('admin/ContactEdit', $data);
    }

    public function store()
    {
        $data = [];
        if (!$this->request->isPost()) {
            $data['error'] = 'Invalid request';
            View::load('admin/ContactAdd', $data);
            return;
        }

        $email = trim((string) $this->request->post('email'));
        $address = trim((string) $this->request->post('address'));
        $phone = trim((string) $this->request->post('phone'));
        if ($email === '' || $address === '' || $phone === '') {
            $data['error'] = 'Email, address, and phone are required';
            $data['email'] = $email;
            $data['address'] = $address;
            $data['phone'] = $phone;
            View::load('admin/ContactAdd', $data);
            return;
        }

        $dataInsert = ['email' => $email, 'address' => $address, 'phone' => $phone];
        if ($this->conn->insertContact($dataInsert)) {
            $data['success'] = 'Contact added successfully';
        } else {
            $data['error'] = 'Error adding contact';
        }
        View::load('admin/ContactAdd', $data);
    }

    public function get($id)
    {
        $row = $this->conn->getContact($id);

        if (empty($row)) {
            $data['error'] = 'Contact ID not found';
        } else {
            $data['row'] = $row;
        }

        $updatedRow = $this->conn->getContact($id);
        $data['row'] = is_array($updatedRow) && isset($updatedRow[0]) && is_array($updatedRow[0])
            ? $updatedRow[0]
            : $updatedRow;
        View::load('admin/ContactEdit', $data);
    }


    public function update()
    {
        $data = [];

        if (!$this->request->isPost()) {
            redirect('admin/contact');
            return;
        }

        $id = $this->request->post('id');

        if (empty($this->conn->getContact($id))) {
            $data['error'] = 'Contact ID not found';
            View::load('admin/ContactEdit', $data);
            return;
        }

        $email = trim((string) $this->request->post('email'));
        $address = trim((string) $this->request->post('address'));
        $phone = trim((string) $this->request->post('phone'));
        if ($email === '' || $address === '' || $phone === '') {
            $row = $this->conn->getContact($id);
            $row = is_array($row) && isset($row[0]) && is_array($row[0]) ? $row[0] : $row;
            $data['error'] = 'Email, address, and phone are required';
            $data['row'] = $row;
            View::load('admin/ContactEdit', $data);
            return;
        }
        $dataUpdate = [
            'email' => $email,
            'address' => $address,
            'phone' => $phone
        ];

        if ($this->conn->updateContact($id, $dataUpdate)) {
            $data['success'] = 'Contact updated successfully';
        } else {
            $data['error'] = 'Error updating contact';
        }

        $updatedRow = $this->conn->getContact($id);
        $data['row'] = is_array($updatedRow) && isset($updatedRow[0]) && is_array($updatedRow[0])
            ? $updatedRow[0]
            : $updatedRow;
        View::load('admin/ContactEdit', $data);
    }

    public function delete($id)
    {
        if (empty($this->conn->getContact($id))) {
            $data['error'] = 'Contact ID not found';
            $data['contacts'] = $this->conn->getAllContacts();
            View::load('admin/Contact', $data);
            return;
        }

        if ($this->conn->deleteContact($id)) {
            $data['success'] = 'Contact deleted successfully';
        } else {
            $data['error'] = 'Error deleting contact';
        }

        $data['contacts'] = $this->conn->getAllContacts();
        View::load('admin/Contact', $data);
    }
}

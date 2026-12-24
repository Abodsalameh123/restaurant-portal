<?php

class UsersController
{
    private $conn;
    private $request;

    public function __construct()
    {
        $this->conn = new Users();
        $this->request = new Request();
    }

    // عرض جميع المستخدمين
    public function index()
    {
        $data['Users'] = $this->conn->getAll();

        View::load('admin/user', $data);
    }

    // إضافة مستخدم
    public function store()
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

            View::load('admin/user', $data);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $data['error'] = 'Invalid email address.';
            $data['Users'] = $this->conn->getAll();

            View::load('admin/user', $data);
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
        View::load('admin/user', $data);
    }

    // تعديل مستخدم
    public function update()
    {
        if (!$this->request->isPost()) {
            return;
        }

        $id = (int) $this->request->post('id');

        $name = trim((string) $this->request->post('name'));
        $phone_number = trim((string) $this->request->post('phone_number'));
        $email = trim((string) $this->request->post('email'));
        $address = trim((string) $this->request->post('address'));
        $password = (string) $this->request->post('password');

        if ($id <= 0) {
            return;
        }

        if (
            empty($name) ||
            empty($phone_number) ||
            empty($email)
        ) {
            $data['error'] = 'Please fill in all required fields.';
            $data['Users'] = $this->conn->getAll();

            View::load('admin/Users', $data);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $data['error'] = 'Invalid email address.';
            $data['Users'] = $this->conn->getAll();

            View::load('admin/Users', $data);
            return;
        }

        $dataUpdate = [
            'name' => $name,
            'phone_number' => $phone_number,
            'email' => $email,
            'address' => $address
        ];

        // تحديث كلمة المرور فقط إذا أدخل المستخدم كلمة مرور جديدة
        if (!empty($password)) {
            $dataUpdate['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        $this->conn->update($id, $dataUpdate);

        redirect(url('Users/index'));
    }

    // حذف مستخدم
    public function delete()
    {
        if (!$this->request->isPost()) {
            return;
        }

        $id = (int) $this->request->post('id');

        if ($id <= 0) {
            return;
        }

        $this->conn->delete($id);

        redirect(url('Users/index'));
    }
}

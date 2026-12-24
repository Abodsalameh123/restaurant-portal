<?php

class BookingsController
{
    private $bookings;

    public function __construct()
    {
        $this->bookings = new Bookings();
    }

    // Display all bookings
    public function index()
    {
        $data['Bookings'] = $this->bookings->getAll();

        View::load('admin/bookings', $data);
    }

    // Update booking
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            die('Invalid booking ID');
        }

        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone_number' => trim($_POST['phone_number'] ?? ''),
            'number_of_persons' => (int) ($_POST['number_of_persons'] ?? 1),
            'booking_datetime' => $_POST['booking_datetime'] ?? ''
        ];

        if (
            empty($data['full_name']) ||
            empty($data['email']) ||
            empty($data['phone_number']) ||
            empty($data['booking_datetime']) ||
            $data['number_of_persons'] < 1
        ) {
            die('Please fill in all fields correctly.');
        }

        $this->bookings->update($id, $data);

        header('Location: ' . BURL . 'Bookings/index');
        exit;
    }

    // Delete booking
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->bookings->delete($id);
        }

        header('Location: ' . BURL . 'Bookings/index');
        exit;
    }
}
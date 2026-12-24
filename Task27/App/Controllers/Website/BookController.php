<?php

class BookController
{
    private $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new Bookings();
    }

    // Display booking page
    public function index()
    {
        View::load('feane/book');
    }

    // Insert new booking
    public function insert()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BURL . 'Book');
            exit;
        }

        $userId = $_SESSION['user_id'] ?? null;
        $email = trim($_POST['email'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $phoneNumber = trim($_POST['phone_number'] ?? '');
        $numberOfPersons = (int) ($_POST['number_of_persons'] ?? 0);
        $bookingDatetime = trim($_POST['booking_datetime'] ?? '');

        // Validation
        if (
            empty($email) ||
            empty($fullName) ||
            empty($phoneNumber) ||
            $numberOfPersons <= 0 ||
            empty($bookingDatetime)
        ) {
            $_SESSION['booking_error'] = 'Please fill in all fields.';
            header('Location: ' . BURL . 'Book');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['booking_error'] = 'Please enter a valid email address.';
            header('Location: ' . BURL . 'Book');
            exit;
        }

        $data = [
            'user_id' => $userId,
            'email' => $email,
            'full_name' => $fullName,
            'phone_number' => $phoneNumber,
            'number_of_persons' => $numberOfPersons,
            'booking_datetime' => $bookingDatetime
        ];

        $result = $this->bookingModel->insert($data);

        if ($result) {
            $_SESSION['booking_success'] = 'Your booking has been submitted successfully.';
        } else {
            $_SESSION['booking_error'] = 'Something went wrong. Please try again.';
        }

        header('Location: ' . BURL . 'Book');
        exit;
    }
}

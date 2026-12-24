<?php

class CartController
{
    private $cart;
    private $connection;

    public function __construct()
    {
        $this->cart = new Cart();
        $this->connection = (new Model())->connect();
    }

    // Display Cart
    public function index()
    {
        if (empty($_SESSION['user_id'])) {
            redirect('Login');
            return;
        }

        $userId = (int) $_SESSION['user_id'];

        $sql = "
            SELECT
                cart_items.id AS cart_id,
                cart_items.quantity,
                menu_items.id AS menu_id,
                menu_items.name,
                menu_items.image,
                menu_items.price,
                (cart_items.quantity * menu_items.price) AS subtotal

            FROM cart_items

            INNER JOIN menu_items
                ON cart_items.menu_id = menu_items.id

            WHERE cart_items.user_id = ?
        ";

        $data['CartItems'] = $this->connection->rawQuery(
            $sql,
            [$userId]
        );

        $data['Total'] = 0;

        foreach ($data['CartItems'] as $item) {
            $data['Total'] += (float) $item['subtotal'];
        }

        View::load('feane/feane_shopping_cart_page', $data);
    }


    // Add Item To Cart
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BURL . 'Cart');
            return;
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BURL . 'Cart');
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $menuId = (int) ($_POST['menu_id'] ?? 0);

        if ($menuId <= 0) {
            header('Location: ' . BURL . 'Cart');
            return;
        }

        $item = $this->cart->getCartItem($userId, $menuId);

        if ($item) {

            $this->cart->updateQuantity(
                $item['id'],
                $userId,
                (int) $item['quantity'] + 1
            );

        } else {

            $this->cart->insert([
                'user_id' => $userId,
                'menu_id' => $menuId,
                'quantity' => 1
            ]);

        }

        header('Location: ' . BURL . 'Cart');
        exit;
    }


    // Increase Quantity
    public function increase()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['user_id'])) {
            redirect('Login');
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $id = (int) ($_POST['cart_id'] ?? 0);

        $item = $this->cart->get($id);

        if ($item && (int) $item['user_id'] === $userId) {

            $this->cart->updateQuantity(
                $id,
                $userId,
                (int) $item['quantity'] + 1
            );

        }

        header('Location: ' . BURL . 'Cart');
    }


    // Decrease Quantity
    public function decrease()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['user_id'])) {
            redirect('Login');
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $id = (int) ($_POST['cart_id'] ?? 0);

        $item = $this->cart->get($id);

        if ($item && (int) $item['user_id'] === $userId) {

            $quantity = (int) $item['quantity'] - 1;

            if ($quantity < 1) {

                $this->cart->delete($id, $userId);

            } else {

                $this->cart->updateQuantity(
                    $id,
                    $userId,
                    $quantity
                );

            }

        }

        header('Location: ' . BURL . 'Cart');
    }


    // Remove Item
    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['user_id'])) {
            redirect('Login');
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $id = (int) ($_POST['cart_id'] ?? 0);

        $this->cart->delete($id, $userId);

        redirect('Cart');
    }

}

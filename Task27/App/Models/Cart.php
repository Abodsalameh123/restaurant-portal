<?php

class Cart extends Model
{
    private $table = "cart_items";
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    // Get all cart items for a user
    public function getUserCart($userId)
    {
        return $this->connection
            ->where('user_id', $userId)
            ->get($this->table);
    }

    // Get one cart item
    public function getCartItem($userId, $menuId)
    {
        return $this->connection
            ->where('user_id', $userId)
            ->where('menu_id', $menuId)
            ->getOne($this->table);
    }

    // Add item to cart
    public function insert($data)
    {
        return $this->connection->insert($this->table, $data);
    }

    // Update quantity
    public function updateQuantity($id, $userId, $quantity)
    {
        return $this->connection
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update($this->table, [
                'quantity' => $quantity
            ]);
    }

    // Delete item
    public function delete($id, $userId)
    {
        return $this->connection
            ->where('id', $id)
            ->where('user_id', $userId)
            ->delete($this->table);
    }
    public function get($id)
    {
        return $this->connection->where('id', $id)->getOne($this->table);
    }
}

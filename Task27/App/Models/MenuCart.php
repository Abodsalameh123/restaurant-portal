<?php

class MenuCart extends Model
{
    private $table = "menu_items";
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    public function getAllMenuCart()
    {
        $this->connection->join(
            'menu_categories c',
            'm.category_id = c.id',
            'LEFT'
        );

        return $this->connection->get(
            'menu_items m',
            null,
            'm.*, c.name AS category_name'
        );
    }

    public function getMenuCartByCategory($categoryId)
    {
        return $this->connection
            ->where('category_id', $categoryId)
            ->get($this->table);
    }

    public function getAllCategories()
    {
        return $this->connection->get('categories');
    }
    public function getAll()
    {
        return $this->connection->get($this->table);
    }
    public function categoryExists($categoryId)
    {
        $row = $this->connection
            ->where('id', $categoryId)
            ->getOne('categories');
        return !empty($row);
    }

    public function insertMenuCart($data)
    {
        return $this->connection->insert($this->table, $data);
    }

    public function deleteMenuCart($id)
    {
        return $this->connection->where('id', $id)->delete($this->table);
    }

    public function getMenuCart($id)
    {
        return $this->connection->where('id', $id)->getOne($this->table);
    }

    public function updateMenuCart($id, $data)
    {
        return $this->connection->where('id', $id)->update($this->table, $data);
    }

}

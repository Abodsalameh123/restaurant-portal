<?php

class Special extends Model
{
    private $table = "offers";
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    public function getAllSpecial()
    {
        return $this->connection->get($this->table);
    }

    public function insertSpecial($data)
    {
        return $this->connection->insert($this->table, $data);
    }

    public function deleteSpecial($id)
    {
        return $this->connection->where('id', $id)->delete($this->table);
    }

    public function getSpecial($id)
    {
        return $this->connection->where('id', $id)->getOne($this->table);
    }

    public function updateSpecial($id, $data)
    {
        return $this->connection->where('id', $id)->update($this->table, $data);
    }
}

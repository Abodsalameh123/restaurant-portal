<?php

class Users extends Model
{
    private $table = "users";
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    public function getAll()
    {
        return $this->connection->get($this->table);
    }

    public function insert($data)
    {
        return $this->connection->insert($this->table, $data);
    }

    public function delete($id)
    {
        return $this->connection->where('id', $id)->delete($this->table);
    }

    public function get($id)
    {
        return $this->connection->where('id', $id)->getOne($this->table);
    }

    public function update($id, $data)
    {
        return $this->connection->where('id', $id)->update($this->table, $data);
    }
    public function findByEmailOrUsername($Email)
    {

        return $this->connection->where('email', $Email)->getOne($this->table);
    }
}

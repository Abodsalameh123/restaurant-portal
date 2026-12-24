<?php

class Sliders extends Model
{
    private $table = "sliders";
    private $connection;
    public function __construct()
    {
        $this->connection = $this->connect();
    }
    public function getAllsliders()
    {
        return $this->connection->get($this->table);
    }
    public function insertsliders($data)
    {
        return $this->connection->insert($this->table, $data);
    }
    public function deleteSliders($id)
    {
        return $this->connection->where('id', $id)->delete($this->table);
    }
    public function getSliders($id)
    {
        return $this->connection->where('id', $id)->getOne($this->table);
    }
    public function updateSliders($id, $data)
    {
        return $this->connection->where('id', $id)->update($this->table, $data);
    }
}
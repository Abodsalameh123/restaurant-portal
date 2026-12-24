<?php

class Contact extends Model
{
    private $table = 'contact';
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    public function getAllContacts()
    {
        return $this->connection->get($this->table);
    }

    public function getContact($id)
    {
        return $this->connection
            ->where('id', $id)
            ->getOne($this->table);
    }

    public function insertContact($data)
    {
        return $this->connection->insert($this->table, $data);
    }

    public function updateContact($id, $data)
    {
        return $this->connection
            ->where('id', $id)
            ->update($this->table, $data);
    }

    public function deleteContact($id)
    {
        return $this->connection
            ->where('id', $id)
            ->delete($this->table);
    }


}
